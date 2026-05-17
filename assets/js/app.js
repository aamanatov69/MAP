document.addEventListener("DOMContentLoaded", () => {
  setupVillageMap();
  setupPdfExport();
});

function setupVillageMap() {
  const mapElement = document.getElementById("map");
  if (!mapElement || typeof L === "undefined") {
    return;
  }

  const villagesUrl = mapElement.dataset.villagesUrl;
  const labelPopulation = mapElement.dataset.labelPopulation;
  const labelDistrict = mapElement.dataset.labelDistrict;
  const labelAiyl = mapElement.dataset.labelAiyl;
  const labelDescription = mapElement.dataset.labelDescription;
  const labelOpen = mapElement.dataset.labelOpen;
  const bishkek = {
    lat: 42.8746,
    lng: 74.5698,
    label: mapElement.dataset.labelBishkek,
  };
  const karakol = {
    lat: 42.4907,
    lng: 78.3936,
    label: mapElement.dataset.labelKarakol,
  };
  let routeOrigin = bishkek;
  let activeRoute = null;
  let villages = [];

  const map = L.map(mapElement).setView([42.55, 77.5], 8);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "&copy; OpenStreetMap contributors",
  }).addTo(map);

  const villageModalElement = document.getElementById("villageModal");
  const villageModal = villageModalElement
    ? new bootstrap.Modal(villageModalElement)
    : null;

  fetch(villagesUrl)
    .then((response) => response.json())
    .then((data) => {
      villages = data;
      data.forEach((village) => {
        const marker = L.marker([village.latitude, village.longitude]).addTo(
          map,
        );
        marker.bindPopup(`
                    <div style="min-width:220px">
                        <strong>${escapeHtml(village.name)}</strong><br>
                        ${labelDistrict}: ${escapeHtml(village.district)}<br>
                        ${labelPopulation}: ${escapeHtml(String(village.population))}<br>
                        <button class="btn btn-sm btn-dark rounded-pill mt-2 js-open-village" data-village-id="${village.id}">${escapeHtml(labelOpen)}</button>
                    </div>
                `);

        marker.on("click", async () => {
          await drawRoute(map, routeOrigin, village, activeRoute, (route) => {
            activeRoute = route;
          });
          openVillageModal(village, routeOrigin, villageModal);
        });
      });

      document.addEventListener("click", async (event) => {
        const trigger = event.target.closest(".js-open-village");
        if (!trigger) {
          return;
        }
        const village = villages.find(
          (item) => String(item.id) === trigger.dataset.villageId,
        );
        if (!village) {
          return;
        }
        await drawRoute(map, routeOrigin, village, activeRoute, (route) => {
          activeRoute = route;
        });
        openVillageModal(village, routeOrigin, villageModal);
      });
    })
    .catch((error) => {
      console.error("Failed to load village map data", error);
    });

  document.querySelectorAll("[data-route-origin]").forEach((button) => {
    button.addEventListener("click", () => {
      document
        .querySelectorAll("[data-route-origin]")
        .forEach((element) => element.classList.remove("active"));
      button.classList.add("active");
      routeOrigin =
        button.dataset.routeOrigin === "karakol" ? karakol : bishkek;
      if (activeRoute) {
        map.removeLayer(activeRoute);
        activeRoute = null;
      }
    });
  });

  function openVillageModal(village, origin, villageModalInstance) {
    if (!villageModalInstance) {
      return;
    }
    const distance = calculateDistance(
      origin.lat,
      origin.lng,
      village.latitude,
      village.longitude,
    );
    document.getElementById("modalVillageName").textContent = village.name;
    document.getElementById("modalVillageDistrict").textContent =
      village.district;
    document.getElementById("modalVillagePopulation").textContent =
      `${village.population}`;
    document.getElementById("modalVillageAiyl").textContent =
      village.aiyl_okmotu || "—";
    document.getElementById("modalRouteLabel").textContent = origin.label;
    document.getElementById("modalVillageDistance").textContent =
      `${Math.round(distance)} км`;
    document.getElementById("modalVillageDescription").textContent =
      village.description || labelDescription;
    document.getElementById("modalVillageImage").src = village.image;
    document.getElementById("modalVillageImage").alt = village.name;
    villageModalInstance.show();
  }
}

async function drawRoute(map, origin, village, activeRoute, onRouteChange) {
  if (activeRoute) {
    map.removeLayer(activeRoute);
  }

  try {
    const response = await fetch(
      `https://router.project-osrm.org/route/v1/driving/${origin.lng},${origin.lat};${village.longitude},${village.latitude}?overview=full&geometries=geojson`,
    );
    const data = await response.json();
    if (!data.routes || !data.routes[0]) {
      return;
    }
    const coordinates = data.routes[0].geometry.coordinates.map((item) => [
      item[1],
      item[0],
    ]);
    const route = L.polyline(coordinates, {
      color: "#c2410c",
      weight: 4,
      opacity: 0.9,
      dashArray: "12, 10",
    }).addTo(map);
    map.fitBounds(route.getBounds(), { padding: [32, 32] });
    onRouteChange(route);
  } catch (error) {
    console.error("Failed to draw route", error);
  }
}

function setupPdfExport() {
  const button = document.getElementById("exportPdfButton");
  if (!button) {
    return;
  }

  button.addEventListener("click", () => {
    window.open(button.dataset.exportUrl, "_blank", "noopener");
  });
}

function calculateDistance(lat1, lon1, lat2, lon2) {
  const radius = 6371;
  const dLat = toRadians(lat2 - lat1);
  const dLon = toRadians(lon2 - lon1);
  const a =
    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos(toRadians(lat1)) *
      Math.cos(toRadians(lat2)) *
      Math.sin(dLon / 2) *
      Math.sin(dLon / 2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  return radius * c;
}

function toRadians(value) {
  return (value * Math.PI) / 180;
}

function escapeHtml(value) {
  const div = document.createElement("div");
  div.textContent = value;
  return div.innerHTML;
}

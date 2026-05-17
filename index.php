<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$filters = village_filters_from_request();
$villages = all_villages($filters);
$districts = all_districts();
$instructions = all_instructions();

render_header(t('Главная', 'Башкы бет'), 'home');
?>

<section class="hero-panel mb-4">
    <div class="row g-4 align-items-center">
        <div class="col-lg-7">
            <span class="eyebrow"><?= e(t('Интерактивная база данных', 'Интерактивдүү маалымат базасы')) ?></span>
            <h1 class="display-5 fw-bold mb-3"><?= e(t('Сёла Иссык-Кульской области на карте, в каталоге и в админке.', 'Ысык-Көл облусунун айылдары картада, каталогдо жана админкада.')) ?></h1>
            <p class="lead text-secondary mb-4"><?= e(t('Ищите населённые пункты по району, населению и инфраструктуре, открывайте карточки с координатами и формируйте выгрузки для отчётности.', 'Калктуу пункттарды район, калк саны жана инфраструктурасы боюнча издеңиз, координаталары бар карточкаларды ачып, отчет үчүн жүктөмдөрдү түзүңүз.')) ?></p>
            <div class="d-flex flex-wrap gap-3">
                <a class="btn btn-aurora" href="#catalog"><?= e(t('Открыть каталог', 'Каталогду ачуу')) ?></a>
                <button class="btn btn-outline-dark rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#instructionsModal"><?= e(t('Инструкция', 'Нускама')) ?></button>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="stat-slab">
                <div>
                    <div class="stat-value"><?= e((string) count($villages)) ?></div>
                    <div class="stat-label"><?= e(t('сёл в текущей выборке', 'азыркы тандоодогу айылдар')) ?></div>
                </div>
                <div>
                    <div class="stat-value"><?= e((string) count($districts)) ?></div>
                    <div class="stat-label"><?= e(t('районов в справочнике', 'маалыматтагы райондор')) ?></div>
                </div>
                <div>
                    <div class="stat-value">OSM</div>
                    <div class="stat-label"><?= e(t('интерактивная карта и маршруты', 'интерактивдүү карта жана маршруттар')) ?></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="card shell-card mb-4" id="catalog">
    <div class="card-body p-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
            <div>
                <h2 class="section-title mb-1"><?= e(t('Каталог населённых пунктов', 'Калктуу пункттар каталогу')) ?></h2>
                <p class="text-secondary mb-0"><?= e(t('Фильтруйте данные и сразу смотрите результат на карте.', 'Маалыматтарды чыпкалап, жыйынтыкты картадан дароо көрүңүз.')) ?></p>
            </div>
            <div class="d-flex flex-wrap gap-2 export-actions">
                <a class="btn btn-sm btn-outline-dark rounded-pill" href="<?= e(build_export_url('csv')) ?>"><?= e(t('CSV', 'CSV')) ?></a>
                <a class="btn btn-sm btn-outline-dark rounded-pill" href="<?= e(build_export_url('excel')) ?>"><?= e(t('Excel', 'Excel')) ?></a>
                <button class="btn btn-sm btn-outline-dark rounded-pill" type="button" id="exportPdfButton" data-export-url="<?= e(build_export_url('pdf')) ?>"><?= e(t('PDF', 'PDF')) ?></button>
            </div>
        </div>

        <form class="row g-3 filter-grid mb-4" method="get" action="<?= e(base_url('index.php')) ?>">
            <div class="col-lg-3">
                <label class="form-label"><?= e(t('Поиск', 'Издөө')) ?></label>
                <input class="form-control" type="text" name="search" value="<?= e($filters['search']) ?>" placeholder="<?= e(t('Название села или район', 'Айылдын аталышы же район')) ?>">
            </div>
            <div class="col-lg-2">
                <label class="form-label"><?= e(t('Район', 'Район')) ?></label>
                <select class="form-select" name="district_id">
                    <option value="0"><?= e(t('Все районы', 'Бардык райондор')) ?></option>
                    <?php foreach ($districts as $district): ?>
                        <option value="<?= e((string) $district['id']) ?>" <?= (int) $filters['district_id'] === (int) $district['id'] ? 'selected' : '' ?>><?= e(district_name($district)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-2">
                <label class="form-label"><?= e(t('Мин. население', 'Мин. калк саны')) ?></label>
                <input class="form-control" type="number" name="min_population" min="0" value="<?= e($filters['min_population'] > 0 ? (string) $filters['min_population'] : '') ?>">
            </div>
            <div class="col-lg-2">
                <label class="form-label"><?= e(t('Макс. население', 'Макс. калк саны')) ?></label>
                <input class="form-control" type="number" name="max_population" min="0" value="<?= e($filters['max_population'] > 0 ? (string) $filters['max_population'] : '') ?>">
            </div>
            <div class="col-lg-2">
                <label class="form-label"><?= e(t('Инфраструктура', 'Инфраструктура')) ?></label>
                <select class="form-select" name="infrastructure">
                    <option value=""><?= e(t('Любая', 'Баары')) ?></option>
                    <?php foreach (['has_school', 'has_clinic', 'has_road', 'has_mobile'] as $infra): ?>
                        <option value="<?= e($infra) ?>" <?= $filters['infrastructure'] === $infra ? 'selected' : '' ?>><?= e(village_infra_label($infra)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-1 d-grid align-items-end">
                <button class="btn btn-aurora" type="submit"><?= e(t('Найти', 'Тап')) ?></button>
            </div>
        </form>

        <div class="route-switch mb-3">
            <button class="btn btn-route active" type="button" data-route-origin="bishkek"><?= e(t('Маршрут от Бишкека', 'Бишкектен маршрут')) ?></button>
            <button class="btn btn-route" type="button" data-route-origin="karakol"><?= e(t('Маршрут от Каракола', 'Караколдон маршрут')) ?></button>
        </div>

        <div id="map"
             class="village-map mb-4"
             data-villages-url="<?= e(build_export_url('map')) ?>"
             data-base-url="<?= e(base_url()) ?>"
             data-lang="<?= e(current_lang()) ?>"
             data-label-bishkek="<?= e(t('От Бишкека', 'Бишкектен')) ?>"
             data-label-karakol="<?= e(t('От Каракола', 'Караколдон')) ?>"
             data-label-population="<?= e(t('Население', 'Калк саны')) ?>"
             data-label-district="<?= e(t('Район', 'Район')) ?>"
             data-label-aiyl="<?= e(t('Айыл окмоту', 'Айыл өкмөтү')) ?>"
             data-label-description="<?= e(t('Описание', 'Сыпаттама')) ?>"
             data-label-open="<?= e(t('Открыть карточку', 'Карточканы ачуу')) ?>"></div>

        <div class="row g-4 village-grid">
            <?php if ($villages === []): ?>
                <div class="col-12">
                    <div class="empty-card">
                        <i class="bi bi-search-heart"></i>
                        <h3><?= e(t('Ничего не найдено', 'Эч нерсе табылган жок')) ?></h3>
                        <p><?= e(t('Смягчите фильтры или добавьте новые записи через админ-панель.', 'Чыпкаларды жумшартыңыз же админ-панель аркылуу жаңы жазууларды кошуңуз.')) ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php foreach ($villages as $village): ?>
                <div class="col-md-6 col-xl-4">
                    <article class="village-card h-100" data-village-id="<?= e((string) $village['id']) ?>">
                        <div class="card-image" style="background-image: url('<?= e($village['image_path'] ?: 'https://images.unsplash.com/photo-1517022812141-23620dba5c23?auto=format&fit=crop&w=800&q=80') ?>')"></div>
                        <div class="card-content">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <span class="chip"><?= e(district_name(['name_ru' => $village['district_name_ru'], 'name_ky' => $village['district_name_ky']])) ?></span>
                                    <h3><?= e(village_name($village)) ?></h3>
                                </div>
                                <span class="population-pill"><?= e((string) $village['population']) ?></span>
                            </div>
                            <p class="text-secondary mb-3"><?= e(village_description($village)) ?></p>
                            <div class="infra-row mb-3">
                                <?php foreach (['has_school', 'has_clinic', 'has_road', 'has_mobile'] as $infra): ?>
                                    <?php if ((int) $village[$infra] === 1): ?>
                                        <span><?= e(village_infra_label($infra)) ?></span>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                            <div class="meta-grid">
                                <div><strong><?= e(t('Айыл окмоту', 'Айыл өкмөтү')) ?>:</strong> <?= e((string) $village['aiyl_okmotu']) ?></div>
                                <div><strong>Lat/Lng:</strong> <?= e((string) $village['latitude']) ?> / <?= e((string) $village['longitude']) ?></div>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="card shell-card mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="section-title mb-1"><?= e(t('Как пользоваться системой', 'Системаны кантип колдонуу керек')) ?></h2>
                <p class="text-secondary mb-0"><?= e(t('Основные шаги для обычного пользователя и администратора.', 'Кадимки колдонуучу жана администратор үчүн негизги кадамдар.')) ?></p>
            </div>
            <button class="btn btn-outline-dark rounded-pill" type="button" data-bs-toggle="modal" data-bs-target="#instructionsModal"><?= e(t('Открыть модально', 'Модалдуу ачуу')) ?></button>
        </div>
        <div class="row g-3">
            <?php foreach ($instructions as $instruction): ?>
                <div class="col-lg-4">
                    <div class="instruction-card h-100">
                        <div class="step-number"><?= e((string) $instruction['sort_order']) ?></div>
                        <h3><?= e(instruction_title($instruction)) ?></h3>
                        <p class="mb-0"><?= nl2br(e(instruction_content($instruction))) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="modal fade" id="instructionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?= e(t('Инструкция по использованию', 'Колдонуу боюнча нускама')) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?php foreach ($instructions as $instruction): ?>
                    <div class="instruction-block">
                        <div class="step-number"><?= e((string) $instruction['sort_order']) ?></div>
                        <h6><?= e(instruction_title($instruction)) ?></h6>
                        <p class="mb-0"><?= nl2br(e(instruction_content($instruction))) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="villageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content village-modal">
            <div class="modal-header">
                <div>
                    <p class="text-uppercase small mb-1 modal-subtitle" id="modalVillageDistrict"></p>
                    <h5 class="modal-title" id="modalVillageName"></h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-4"><div class="modal-stat"><span><?= e(t('Население', 'Калк саны')) ?></span><strong id="modalVillagePopulation"></strong></div></div>
                    <div class="col-md-4"><div class="modal-stat"><span><?= e(t('Айыл окмоту', 'Айыл өкмөтү')) ?></span><strong id="modalVillageAiyl"></strong></div></div>
                    <div class="col-md-4"><div class="modal-stat"><span id="modalRouteLabel"><?= e(t('От Бишкека', 'Бишкектен')) ?></span><strong id="modalVillageDistance"></strong></div></div>
                </div>
                <div class="modal-photo mb-3"><img id="modalVillageImage" src="" alt=""></div>
                <p id="modalVillageDescription" class="mb-0"></p>
            </div>
        </div>
    </div>
</div>

<?php
render_footer();

function build_export_url(string $format): string
{
    $query = array_filter([
        'search' => $_GET['search'] ?? null,
        'district_id' => $_GET['district_id'] ?? null,
        'infrastructure' => $_GET['infrastructure'] ?? null,
        'min_population' => $_GET['min_population'] ?? null,
        'max_population' => $_GET['max_population'] ?? null,
        'lang' => current_lang(),
        'format' => $format,
    ], static fn ($value) => $value !== null && $value !== '');

    $target = $format === 'map' ? 'get_villages_geo.php' : 'export.php';

    return base_url($target) . '?' . http_build_query($query);
}

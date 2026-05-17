<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/app.php';

header('Content-Type: application/json; charset=UTF-8');

$villages = array_values(array_filter(all_villages(), static function (array $village): bool {
    return $village['latitude'] !== null && $village['longitude'] !== null;
}));

echo json_encode(array_map(static function (array $village): array {
    return [
        'id' => (int) $village['id'],
        'name' => village_name($village),
        'district' => district_name(['name_ru' => $village['district_name_ru'], 'name_ky' => $village['district_name_ky']]),
        'aiyl_okmotu' => (string) $village['aiyl_okmotu'],
        'population' => (int) $village['population'],
        'latitude' => (float) $village['latitude'],
        'longitude' => (float) $village['longitude'],
        'description' => village_description($village),
        'image' => (string) ($village['image_path'] ?: 'https://images.unsplash.com/photo-1517022812141-23620dba5c23?auto=format&fit=crop&w=800&q=80'),
    ];
}, $villages), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

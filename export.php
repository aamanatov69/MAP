<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/app.php';

$format = (string) ($_GET['format'] ?? 'csv');
$villages = all_villages();

$rows = array_map(static function (array $village): array {
    return [
        'name' => village_name($village),
        'district' => district_name(['name_ru' => $village['district_name_ru'], 'name_ky' => $village['district_name_ky']]),
        'aiyl_okmotu' => (string) $village['aiyl_okmotu'],
        'population' => (int) $village['population'],
        'latitude' => (string) $village['latitude'],
        'longitude' => (string) $village['longitude'],
    ];
}, $villages);

if ($format === 'pdf') {
    header('Content-Type: text/html; charset=UTF-8');
    ?>
    <!DOCTYPE html>
    <html lang="<?= e(current_lang()) ?>">
    <head>
        <meta charset="UTF-8">
        <title><?= e(t('Экспорт списка сёл', 'Айылдар тизмесинин экспорту')) ?></title>
        <style>
            body { font-family: DejaVu Sans, Arial, sans-serif; margin: 32px; color: #19323c; }
            h1 { margin-bottom: 16px; }
            table { width: 100%; border-collapse: collapse; }
            th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
            th { background: #e2e8f0; }
            .toolbar { margin-bottom: 16px; }
            @media print { .toolbar { display: none; } body { margin: 12px; } }
        </style>
    </head>
    <body>
        <div class="toolbar">
            <button type="button" onclick="window.print()">Print / Save PDF</button>
        </div>
        <h1><?= e(t('Экспорт списка сёл', 'Айылдар тизмесинин экспорту')) ?></h1>
        <table>
            <thead>
                <tr>
                    <th><?= e(t('Название', 'Аталышы')) ?></th>
                    <th><?= e(t('Район', 'Район')) ?></th>
                    <th><?= e(t('Айыл окмоту', 'Айыл өкмөтү')) ?></th>
                    <th><?= e(t('Население', 'Калк саны')) ?></th>
                    <th><?= e(t('Широта', 'Кеңдик')) ?></th>
                    <th><?= e(t('Долгота', 'Узундук')) ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e((string) $row['name']) ?></td>
                        <td><?= e((string) $row['district']) ?></td>
                        <td><?= e((string) $row['aiyl_okmotu']) ?></td>
                        <td><?= e((string) $row['population']) ?></td>
                        <td><?= e((string) $row['latitude']) ?></td>
                        <td><?= e((string) $row['longitude']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <script>window.print();</script>
    </body>
    </html>
    <?php
    exit;
}

if ($format === 'json') {
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$filename = 'villages_' . date('Ymd_His');

if ($format === 'excel') {
    header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '.xls"');
    echo "<table border='1'><tr><th>" . implode('</th><th>', array_map('e', ['Название', 'Район', 'Айыл окмоту', 'Население', 'Широта', 'Долгота'])) . '</th></tr>';
    foreach ($rows as $row) {
        echo '<tr><td>' . implode('</td><td>', array_map('e', $row)) . '</td></tr>';
    }
    echo '</table>';
    exit;
}

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '.csv"');

$output = fopen('php://output', 'wb');
fwrite($output, "\xEF\xBB\xBF");
fputcsv($output, ['Название', 'Район', 'Айыл окмоту', 'Население', 'Широта', 'Долгота'], ';');
foreach ($rows as $row) {
    fputcsv($output, array_values($row), ';');
}
fclose($output);

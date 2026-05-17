<?php

declare(strict_types=1);

require_once __DIR__ . '/app.php';

function render_header(string $title, string $active = 'home'): void
{
    $flashes = pull_flashes();
    $lang = current_lang();
    ?>
    <!DOCTYPE html>
    <html lang="<?= e($lang) ?>">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= e($title) ?> | <?= e(APP_NAME) ?></title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">
        <link href="<?= e(base_url('assets/css/app.css')) ?>" rel="stylesheet">
    </head>
    <body>
    <nav class="navbar navbar-expand-lg sticky-top app-navbar">
        <div class="container">
            <a class="navbar-brand" href="<?= e(base_url('index.php')) ?>">
                <i class="bi bi-geo-alt-fill"></i>
                <?= e(APP_NAME) ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#appNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="appNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link <?= $active === 'home' ? 'active' : '' ?>" href="<?= e(base_url('index.php')) ?>"><?= e(t('Главная', 'Башкы бет')) ?></a></li>
                    <li class="nav-item"><a class="nav-link <?= $active === 'admin' ? 'active' : '' ?>" href="<?= e(base_url('admin/dashboard.php')) ?>"><?= e(t('Админ-панель', 'Админ панель')) ?></a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-translate"></i>
                            <?= e(t('Язык', 'Тил')) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= e(current_page_url_with_lang('ru')) ?>">Русский</a></li>
                            <li><a class="dropdown-item" href="<?= e(current_page_url_with_lang('ky')) ?>">Кыргызча</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="page-shell">
        <div class="container py-4">
            <?php foreach ($flashes as $flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> shadow-sm"><?= e($flash['message']) ?></div>
            <?php endforeach; ?>
    <?php
}

function render_footer(): void
{
    ?>
        </div>
    </main>
    <footer class="site-footer">
        <div class="container py-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2">
            <div>
                <strong><?= e(APP_NAME) ?></strong>
                <div class="text-secondary"><?= e(t('Веб-система для хранения и визуализации данных о селах региона.', 'Аймактагы айылдар боюнча маалыматтарды сактоо жана көрсөтүүчү веб-система.')) ?></div>
            </div>
            <div class="text-secondary small">OpenStreetMap, Leaflet, PHP, MySQL</div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="<?= e(base_url('assets/js/app.js')) ?>"></script>
    </body>
    </html>
    <?php
}

function current_page_url_with_lang(string $lang): string
{
    $query = $_GET;
    $query['lang'] = $lang;

    $path = strtok($_SERVER['REQUEST_URI'] ?? base_url('index.php'), '?');

    return $path . '?' . http_build_query($query);
}

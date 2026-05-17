<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const APP_NAME = 'Села Иссык-Кульской области';
const DEFAULT_LANG = 'ru';
const SUPPORTED_LANGS = ['ru', 'ky'];
const UPLOAD_DIR = __DIR__ . '/../uploads/villages';
const UPLOAD_URL = 'uploads/villages';

$dbConfig = [
    'host' => '127.0.0.1',
    'port' => '3306',
    'dbname' => 'issyk_kul_villages',
    'charset' => 'utf8mb4',
    'username' => 'root',
    'password' => '',
];

$localConfig = __DIR__ . '/config.local.php';
if (is_file($localConfig)) {
    require $localConfig;
}

function app_db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    global $dbConfig;

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $dbConfig['host'],
        $dbConfig['port'],
        $dbConfig['dbname'],
        $dbConfig['charset']
    );

    $pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}

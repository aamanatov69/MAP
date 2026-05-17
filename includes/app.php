<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function current_lang(): string
{
    if (isset($_GET['lang']) && in_array($_GET['lang'], SUPPORTED_LANGS, true)) {
        $_SESSION['lang'] = $_GET['lang'];
    }

    $lang = $_SESSION['lang'] ?? DEFAULT_LANG;

    return in_array($lang, SUPPORTED_LANGS, true) ? $lang : DEFAULT_LANG;
}

function t(string $ru, string $ky): string
{
    return current_lang() === 'ky' ? $ky : $ru;
}

function base_url(string $path = ''): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $baseDir = str_replace('\\', '/', dirname($scriptName));
    $baseDir = str_replace('/admin', '', $baseDir);
    $baseDir = $baseDir === '/' || $baseDir === '.' ? '' : rtrim($baseDir, '/');
    $normalizedPath = ltrim($path, '/');

    if ($normalizedPath === '') {
        return $baseDir !== '' ? $baseDir : '/';
    }

    return ($baseDir !== '' ? $baseDir : '') . '/' . $normalizedPath;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = [
        'type' => $type,
        'message' => $message,
    ];
}

function pull_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);

    return $messages;
}

function is_admin(): bool
{
    return isset($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!is_admin()) {
        flash('warning', t('Войдите в админ-панель.', 'Админ панелге кириңиз.'));
        redirect(base_url('admin/login.php'));
    }
}

function village_name(array $village, ?string $lang = null): string
{
    $lang = $lang ?? current_lang();

    if ($lang === 'ky' && !empty($village['name_ky'])) {
        return (string) $village['name_ky'];
    }

    return (string) ($village['name_ru'] ?? '');
}

function village_description(array $village, ?string $lang = null): string
{
    $lang = $lang ?? current_lang();

    if ($lang === 'ky' && !empty($village['description_ky'])) {
        return (string) $village['description_ky'];
    }

    return (string) ($village['description_ru'] ?? '');
}

function instruction_title(array $instruction, ?string $lang = null): string
{
    $lang = $lang ?? current_lang();

    if ($lang === 'ky' && !empty($instruction['title_ky'])) {
        return (string) $instruction['title_ky'];
    }

    return (string) ($instruction['title_ru'] ?? '');
}

function instruction_content(array $instruction, ?string $lang = null): string
{
    $lang = $lang ?? current_lang();

    if ($lang === 'ky' && !empty($instruction['content_ky'])) {
        return (string) $instruction['content_ky'];
    }

    return (string) ($instruction['content_ru'] ?? '');
}

function all_districts(): array
{
    $stmt = app_db()->query('SELECT id, name_ru, name_ky FROM districts ORDER BY name_ru');

    return $stmt->fetchAll();
}

function district_name(array $district, ?string $lang = null): string
{
    $lang = $lang ?? current_lang();

    if ($lang === 'ky' && !empty($district['name_ky'])) {
        return (string) $district['name_ky'];
    }

    return (string) ($district['name_ru'] ?? '');
}

function village_filters_from_request(): array
{
    return [
        'search' => trim((string) ($_GET['search'] ?? '')),
        'district_id' => (int) ($_GET['district_id'] ?? 0),
        'infrastructure' => (string) ($_GET['infrastructure'] ?? ''),
        'min_population' => (int) ($_GET['min_population'] ?? 0),
        'max_population' => (int) ($_GET['max_population'] ?? 0),
    ];
}

function villages_where_clause(array $filters, array &$params): string
{
    $conditions = [];

    if ($filters['search'] !== '') {
        $conditions[] = '(v.name_ru LIKE :search OR v.name_ky LIKE :search OR d.name_ru LIKE :search OR d.name_ky LIKE :search)';
        $params['search'] = '%' . $filters['search'] . '%';
    }

    if ($filters['district_id'] > 0) {
        $conditions[] = 'v.district_id = :district_id';
        $params['district_id'] = $filters['district_id'];
    }

    if ($filters['min_population'] > 0) {
        $conditions[] = 'v.population >= :min_population';
        $params['min_population'] = $filters['min_population'];
    }

    if ($filters['max_population'] > 0) {
        $conditions[] = 'v.population <= :max_population';
        $params['max_population'] = $filters['max_population'];
    }

    if (in_array($filters['infrastructure'], ['has_school', 'has_clinic', 'has_road', 'has_mobile'], true)) {
        $conditions[] = 'v.' . $filters['infrastructure'] . ' = 1';
    }

    return $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);
}

function all_villages(array $filters = []): array
{
    $filters = array_merge(village_filters_from_request(), $filters);
    $params = [];

    $sql = 'SELECT v.*, d.name_ru AS district_name_ru, d.name_ky AS district_name_ky
            FROM villages v
            INNER JOIN districts d ON d.id = v.district_id';
    $sql .= villages_where_clause($filters, $params);
    $sql .= ' ORDER BY v.name_ru';

    $stmt = app_db()->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

function find_village(int $id): ?array
{
    $stmt = app_db()->prepare(
        'SELECT v.*, d.name_ru AS district_name_ru, d.name_ky AS district_name_ky
         FROM villages v
         INNER JOIN districts d ON d.id = v.district_id
         WHERE v.id = :id'
    );
    $stmt->execute(['id' => $id]);
    $village = $stmt->fetch();

    return $village ?: null;
}

function all_instructions(): array
{
    $stmt = app_db()->query('SELECT * FROM instructions ORDER BY sort_order, id');

    return $stmt->fetchAll();
}

function find_instruction(int $id): ?array
{
    $stmt = app_db()->prepare('SELECT * FROM instructions WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $instruction = $stmt->fetch();

    return $instruction ?: null;
}

function save_instruction(array $data, ?int $id = null): void
{
    $payload = [
        'title_ru' => trim((string) ($data['title_ru'] ?? '')),
        'title_ky' => trim((string) ($data['title_ky'] ?? '')),
        'content_ru' => trim((string) ($data['content_ru'] ?? '')),
        'content_ky' => trim((string) ($data['content_ky'] ?? '')),
        'sort_order' => (int) ($data['sort_order'] ?? 1),
    ];

    if ($id === null) {
        $stmt = app_db()->prepare(
            'INSERT INTO instructions (title_ru, title_ky, content_ru, content_ky, sort_order)
             VALUES (:title_ru, :title_ky, :content_ru, :content_ky, :sort_order)'
        );
        $stmt->execute($payload);

        return;
    }

    $payload['id'] = $id;
    $stmt = app_db()->prepare(
        'UPDATE instructions
         SET title_ru = :title_ru,
             title_ky = :title_ky,
             content_ru = :content_ru,
             content_ky = :content_ky,
             sort_order = :sort_order
         WHERE id = :id'
    );
    $stmt->execute($payload);
}

function delete_instruction(int $id): void
{
    $stmt = app_db()->prepare('DELETE FROM instructions WHERE id = :id');
    $stmt->execute(['id' => $id]);
}

function save_village(array $data, array $files, ?int $id = null): void
{
    $existing = $id !== null ? find_village($id) : null;
    $imagePath = $existing['image_path'] ?? null;

    if (isset($files['image'])) {
        $uploadedPath = upload_village_image($files['image']);
        if ($uploadedPath !== null) {
            $imagePath = $uploadedPath;
        }
    }

    $payload = [
        'name_ru' => trim((string) ($data['name_ru'] ?? '')),
        'name_ky' => trim((string) ($data['name_ky'] ?? '')),
        'district_id' => (int) ($data['district_id'] ?? 0),
        'aiyl_okmotu' => trim((string) ($data['aiyl_okmotu'] ?? '')),
        'population' => (int) ($data['population'] ?? 0),
        'latitude' => $data['latitude'] !== '' ? (float) $data['latitude'] : null,
        'longitude' => $data['longitude'] !== '' ? (float) $data['longitude'] : null,
        'description_ru' => trim((string) ($data['description_ru'] ?? '')),
        'description_ky' => trim((string) ($data['description_ky'] ?? '')),
        'has_school' => isset($data['has_school']) ? 1 : 0,
        'has_clinic' => isset($data['has_clinic']) ? 1 : 0,
        'has_road' => isset($data['has_road']) ? 1 : 0,
        'has_mobile' => isset($data['has_mobile']) ? 1 : 0,
        'image_path' => $imagePath,
    ];

    if ($payload['name_ru'] === '' || $payload['district_id'] <= 0) {
        throw new RuntimeException(t('Заполните название и район.', 'Атын жана районду толтуруңуз.'));
    }

    if ($id === null) {
        $stmt = app_db()->prepare(
            'INSERT INTO villages (
                name_ru, name_ky, district_id, aiyl_okmotu, population, latitude, longitude,
                description_ru, description_ky, has_school, has_clinic, has_road, has_mobile, image_path
            ) VALUES (
                :name_ru, :name_ky, :district_id, :aiyl_okmotu, :population, :latitude, :longitude,
                :description_ru, :description_ky, :has_school, :has_clinic, :has_road, :has_mobile, :image_path
            )'
        );
        $stmt->execute($payload);

        return;
    }

    $payload['id'] = $id;
    $stmt = app_db()->prepare(
        'UPDATE villages
         SET name_ru = :name_ru,
             name_ky = :name_ky,
             district_id = :district_id,
             aiyl_okmotu = :aiyl_okmotu,
             population = :population,
             latitude = :latitude,
             longitude = :longitude,
             description_ru = :description_ru,
             description_ky = :description_ky,
             has_school = :has_school,
             has_clinic = :has_clinic,
             has_road = :has_road,
             has_mobile = :has_mobile,
             image_path = :image_path
         WHERE id = :id'
    );
    $stmt->execute($payload);
}

function delete_village(int $id): void
{
    $village = find_village($id);
    if ($village && !empty($village['image_path'])) {
        $absolutePath = __DIR__ . '/../' . $village['image_path'];
        if (is_file($absolutePath)) {
            unlink($absolutePath);
        }
    }

    $stmt = app_db()->prepare('DELETE FROM villages WHERE id = :id');
    $stmt->execute(['id' => $id]);
}

function admin_by_username(string $username): ?array
{
    $stmt = app_db()->prepare('SELECT * FROM admins WHERE username = :username');
    $stmt->execute(['username' => $username]);
    $admin = $stmt->fetch();

    return $admin ?: null;
}

function register_admin(string $username, string $password): void
{
    if ($username === '' || mb_strlen($password) < 6) {
        throw new RuntimeException(t('Введите логин и пароль не короче 6 символов.', 'Логин жана кеминде 6 белгиден турган сырсөз киргизиңиз.'));
    }

    if (admin_by_username($username) !== null) {
        throw new RuntimeException(t('Такой администратор уже существует.', 'Мындай администратор мурунтан бар.'));
    }

    $stmt = app_db()->prepare('INSERT INTO admins (username, password_hash) VALUES (:username, :password_hash)');
    $stmt->execute([
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);
}

function login_admin(string $username, string $password): bool
{
    $admin = admin_by_username($username);
    if ($admin === null || !password_verify($password, $admin['password_hash'])) {
        return false;
    }

    $_SESSION['admin_id'] = (int) $admin['id'];
    $_SESSION['admin_name'] = (string) $admin['username'];

    return true;
}

function logout_admin(): void
{
    unset($_SESSION['admin_id'], $_SESSION['admin_name']);
}

function upload_village_image(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException(t('Не удалось загрузить изображение.', 'Сүрөттү жүктөө мүмкүн болгон жок.'));
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $mime = mime_content_type($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        throw new RuntimeException(t('Поддерживаются только JPG, PNG и WEBP.', 'JPG, PNG жана WEBP гана колдоого алынат.'));
    }

    if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0777, true) && !is_dir(UPLOAD_DIR)) {
        throw new RuntimeException(t('Не удалось создать каталог загрузок.', 'Жүктөө каталогу түзүлгөн жок.'));
    }

    $filename = uniqid('village_', true) . '.' . $allowed[$mime];
    $target = UPLOAD_DIR . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException(t('Не удалось сохранить файл.', 'Файлды сактоо мүмкүн болгон жок.'));
    }

    return UPLOAD_URL . '/' . $filename;
}

function village_infra_label(string $column): string
{
    return match ($column) {
        'has_school' => t('Школа', 'Мектеп'),
        'has_clinic' => t('Медпункт', 'Медпункт'),
        'has_road' => t('Дорога', 'Жол'),
        'has_mobile' => t('Связь', 'Байланыш'),
        default => $column,
    };
}

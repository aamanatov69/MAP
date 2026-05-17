<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';

require_admin();

$districts = all_districts();
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$village = $id ? find_village($id) : null;

if ($id !== null && $village === null) {
    flash('danger', t('Село не найдено.', 'Айыл табылган жок.'));
    redirect(base_url('admin/dashboard.php'));
}

if (is_post()) {
    try {
        save_village($_POST, $_FILES, $id);
        flash('success', $id ? t('Запись обновлена.', 'Жазуу жаңыртылды.') : t('Село добавлено.', 'Айыл кошулду.'));
        redirect(base_url('admin/dashboard.php'));
    } catch (RuntimeException $exception) {
        flash('danger', $exception->getMessage());
        $village = array_merge($village ?? [], $_POST);
    }
}

$values = $village ?? [
    'name_ru' => '',
    'name_ky' => '',
    'district_id' => 0,
    'aiyl_okmotu' => '',
    'population' => '',
    'latitude' => '',
    'longitude' => '',
    'description_ru' => '',
    'description_ky' => '',
    'has_school' => 0,
    'has_clinic' => 0,
    'has_road' => 0,
    'has_mobile' => 0,
    'image_path' => '',
];

render_header($id ? t('Редактирование села', 'Айылды оңдоо') : t('Новое село', 'Жаңы айыл'), 'admin');
?>

<section class="card shell-card">
    <div class="card-body p-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
            <div>
                <span class="eyebrow"><?= e($id ? t('Редактирование', 'Оңдоо') : t('Добавление', 'Кошуу')) ?></span>
                <h1 class="section-title mb-0"><?= e($id ? t('Карточка села', 'Айыл карточкасы') : t('Добавление нового села', 'Жаңы айыл кошуу')) ?></h1>
            </div>
            <a class="btn btn-outline-secondary rounded-pill" href="<?= e(base_url('admin/dashboard.php')) ?>"><?= e(t('Назад', 'Артка')) ?></a>
        </div>

        <form method="post" enctype="multipart/form-data" action="<?= e(base_url('admin/village_form.php' . ($id ? '?id=' . $id : ''))) ?>" class="row g-3">
            <div class="col-md-6">
                <label class="form-label"><?= e(t('Название (RU)', 'Аталышы (RU)')) ?></label>
                <input class="form-control" type="text" name="name_ru" value="<?= e((string) $values['name_ru']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label"><?= e(t('Название (KY)', 'Аталышы (KY)')) ?></label>
                <input class="form-control" type="text" name="name_ky" value="<?= e((string) $values['name_ky']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label"><?= e(t('Район', 'Район')) ?></label>
                <select class="form-select" name="district_id" required>
                    <option value="0"><?= e(t('Выберите район', 'Районду тандаңыз')) ?></option>
                    <?php foreach ($districts as $district): ?>
                        <option value="<?= e((string) $district['id']) ?>" <?= (int) $values['district_id'] === (int) $district['id'] ? 'selected' : '' ?>><?= e(district_name($district)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label"><?= e(t('Айыл окмоту', 'Айыл өкмөтү')) ?></label>
                <input class="form-control" type="text" name="aiyl_okmotu" value="<?= e((string) $values['aiyl_okmotu']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label"><?= e(t('Население', 'Калк саны')) ?></label>
                <input class="form-control" type="number" min="0" name="population" value="<?= e((string) $values['population']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Latitude</label>
                <input class="form-control" type="number" step="0.0000001" name="latitude" value="<?= e((string) $values['latitude']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Longitude</label>
                <input class="form-control" type="number" step="0.0000001" name="longitude" value="<?= e((string) $values['longitude']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label"><?= e(t('Описание (RU)', 'Сыпаттама (RU)')) ?></label>
                <textarea class="form-control" name="description_ru" rows="5"><?= e((string) $values['description_ru']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label"><?= e(t('Описание (KY)', 'Сыпаттама (KY)')) ?></label>
                <textarea class="form-control" name="description_ky" rows="5"><?= e((string) $values['description_ky']) ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label d-block"><?= e(t('Инфраструктура', 'Инфраструктура')) ?></label>
                <div class="d-flex flex-wrap gap-3">
                    <?php foreach (['has_school', 'has_clinic', 'has_road', 'has_mobile'] as $infra): ?>
                        <label class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="<?= e($infra) ?>" value="1" <?= !empty($values[$infra]) ? 'checked' : '' ?>>
                            <span class="form-check-label"><?= e(village_infra_label($infra)) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label"><?= e(t('Изображение', 'Сүрөт')) ?></label>
                <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                <?php if (!empty($values['image_path'])): ?>
                    <div class="mt-2"><img src="<?= e(base_url((string) $values['image_path'])) ?>" alt="preview" style="max-width: 240px; border-radius: 16px;"></div>
                <?php endif; ?>
            </div>
            <div class="col-12 d-flex gap-2 pt-3">
                <button class="btn btn-aurora" type="submit"><?= e($id ? t('Сохранить', 'Сактоо') : t('Добавить', 'Кошуу')) ?></button>
                <a class="btn btn-outline-secondary rounded-pill" href="<?= e(base_url('admin/dashboard.php')) ?>"><?= e(t('Отмена', 'Жокко чыгаруу')) ?></a>
            </div>
        </form>
    </div>
</section>

<?php render_footer(); ?>

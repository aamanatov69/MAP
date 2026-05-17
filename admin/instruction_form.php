<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';

require_admin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$instruction = $id ? find_instruction($id) : null;

if ($id !== null && $instruction === null) {
    flash('danger', t('Инструкция не найдена.', 'Нускама табылган жок.'));
    redirect(base_url('admin/dashboard.php'));
}

if (is_post()) {
    save_instruction($_POST, $id);
    flash('success', $id ? t('Инструкция обновлена.', 'Нускама жаңыртылды.') : t('Инструкция добавлена.', 'Нускама кошулду.'));
    redirect(base_url('admin/dashboard.php'));
}

$values = $instruction ?? [
    'title_ru' => '',
    'title_ky' => '',
    'content_ru' => '',
    'content_ky' => '',
    'sort_order' => 1,
];

render_header($id ? t('Редактирование инструкции', 'Нускаманы оңдоо') : t('Новая инструкция', 'Жаңы нускама'), 'admin');
?>

<section class="card shell-card">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <span class="eyebrow"><?= e($id ? t('Редактирование', 'Оңдоо') : t('Добавление', 'Кошуу')) ?></span>
                <h1 class="section-title mb-0"><?= e(t('Инструкция', 'Нускама')) ?></h1>
            </div>
            <a class="btn btn-outline-secondary rounded-pill" href="<?= e(base_url('admin/dashboard.php')) ?>"><?= e(t('Назад', 'Артка')) ?></a>
        </div>
        <form method="post" action="<?= e(base_url('admin/instruction_form.php' . ($id ? '?id=' . $id : ''))) ?>" class="row g-3">
            <div class="col-md-6">
                <label class="form-label"><?= e(t('Заголовок (RU)', 'Аталыш (RU)')) ?></label>
                <input class="form-control" type="text" name="title_ru" value="<?= e((string) $values['title_ru']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label"><?= e(t('Заголовок (KY)', 'Аталыш (KY)')) ?></label>
                <input class="form-control" type="text" name="title_ky" value="<?= e((string) $values['title_ky']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label"><?= e(t('Текст (RU)', 'Текст (RU)')) ?></label>
                <textarea class="form-control" rows="6" name="content_ru" required><?= e((string) $values['content_ru']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label"><?= e(t('Текст (KY)', 'Текст (KY)')) ?></label>
                <textarea class="form-control" rows="6" name="content_ky" required><?= e((string) $values['content_ky']) ?></textarea>
            </div>
            <div class="col-md-3">
                <label class="form-label"><?= e(t('Порядок', 'Тартип')) ?></label>
                <input class="form-control" type="number" min="1" name="sort_order" value="<?= e((string) $values['sort_order']) ?>">
            </div>
            <div class="col-12 d-flex gap-2 pt-3">
                <button class="btn btn-aurora" type="submit"><?= e(t('Сохранить', 'Сактоо')) ?></button>
                <a class="btn btn-outline-secondary rounded-pill" href="<?= e(base_url('admin/dashboard.php')) ?>"><?= e(t('Отмена', 'Жокко чыгаруу')) ?></a>
            </div>
        </form>
    </div>
</section>

<?php render_footer(); ?>

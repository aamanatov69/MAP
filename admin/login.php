<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';

if (is_admin()) {
    redirect(base_url('admin/dashboard.php'));
}

if (is_post()) {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (login_admin($username, $password)) {
        flash('success', t('Вход выполнен.', 'Кирүү ийгиликтүү болду.'));
        redirect(base_url('admin/dashboard.php'));
    }

    flash('danger', t('Неверный логин или пароль.', 'Логин же сырсөз туура эмес.'));
}

render_header(t('Вход в админ-панель', 'Админ панелге кирүү'), 'admin');
?>

<section class="card shell-card mx-auto" style="max-width: 560px;">
    <div class="card-body p-4 p-lg-5">
        <span class="eyebrow mb-3"><?= e(t('Защищённый вход', 'Корголгон кирүү')) ?></span>
        <h1 class="section-title mb-2"><?= e(t('Админ-панель', 'Админ панель')) ?></h1>
        <p class="text-secondary mb-4"><?= e(t('После входа доступны добавление, редактирование, удаление записей и управление инструкциями.', 'Киргенден кийин жазууларды кошуу, оңдоо, өчүрүү жана нускамаларды башкаруу жеткиликтүү болот.')) ?></p>

        <form method="post" action="<?= e(base_url('admin/login.php')) ?>" class="row g-3">
            <div class="col-12">
                <label class="form-label"><?= e(t('Логин', 'Логин')) ?></label>
                <input class="form-control" type="text" name="username" required>
            </div>
            <div class="col-12">
                <label class="form-label"><?= e(t('Пароль', 'Сырсөз')) ?></label>
                <input class="form-control" type="password" name="password" required>
            </div>
            <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                <button class="btn btn-aurora" type="submit"><?= e(t('Войти', 'Кирүү')) ?></button>
                <a class="btn btn-outline-dark rounded-pill" href="<?= e(base_url('admin/register.php')) ?>"><?= e(t('Регистрация', 'Катталуу')) ?></a>
                <a class="btn btn-outline-secondary rounded-pill" href="<?= e(base_url('index.php')) ?>"><?= e(t('Вернуться на сайт', 'Сайтка кайтуу')) ?></a>
            </div>
        </form>
    </div>
</section>

<?php render_footer(); ?>

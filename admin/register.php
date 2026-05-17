<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';

if (is_post()) {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    try {
        if ($password !== $confirmPassword) {
            throw new RuntimeException(t('Пароли не совпадают.', 'Сырсөздөр дал келген жок.'));
        }

        register_admin($username, $password);
        flash('success', t('Администратор зарегистрирован. Теперь войдите.', 'Администратор катталды. Эми кириңиз.'));
        redirect(base_url('admin/login.php'));
    } catch (RuntimeException $exception) {
        flash('danger', $exception->getMessage());
    }
}

render_header(t('Регистрация администратора', 'Администраторду каттоо'), 'admin');
?>

<section class="card shell-card mx-auto" style="max-width: 640px;">
    <div class="card-body p-4 p-lg-5">
        <span class="eyebrow mb-3"><?= e(t('Новый администратор', 'Жаңы администратор')) ?></span>
        <h1 class="section-title mb-2"><?= e(t('Создание учётной записи', 'Каттоо эсебин түзүү')) ?></h1>
        <p class="text-secondary mb-4"><?= e(t('Пароли хранятся в базе в виде хэша через password_hash().', 'Сырсөздөр базага password_hash() аркылуу хэш түрүндө сакталат.')) ?></p>

        <form method="post" action="<?= e(base_url('admin/register.php')) ?>" class="row g-3">
            <div class="col-12">
                <label class="form-label"><?= e(t('Логин', 'Логин')) ?></label>
                <input class="form-control" type="text" name="username" required>
            </div>
            <div class="col-md-6">
                <label class="form-label"><?= e(t('Пароль', 'Сырсөз')) ?></label>
                <input class="form-control" type="password" name="password" minlength="6" required>
            </div>
            <div class="col-md-6">
                <label class="form-label"><?= e(t('Повторите пароль', 'Сырсөздү кайталаңыз')) ?></label>
                <input class="form-control" type="password" name="confirm_password" minlength="6" required>
            </div>
            <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                <button class="btn btn-aurora" type="submit"><?= e(t('Зарегистрировать', 'Каттоо')) ?></button>
                <a class="btn btn-outline-dark rounded-pill" href="<?= e(base_url('admin/login.php')) ?>"><?= e(t('Уже есть аккаунт', 'Аккаунт бар')) ?></a>
            </div>
        </form>
    </div>
</section>

<?php render_footer(); ?>

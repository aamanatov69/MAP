<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/app.php';

require_admin();

if (!is_post()) {
    redirect(base_url('admin/dashboard.php'));
}

$id = (int) ($_POST['id'] ?? 0);
if ($id > 0) {
    delete_instruction($id);
    flash('success', t('Инструкция удалена.', 'Нускама өчүрүлдү.'));
}

redirect(base_url('admin/dashboard.php'));

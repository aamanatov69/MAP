<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/app.php';

logout_admin();
flash('success', t('Вы вышли из админ-панели.', 'Админ панелден чыктыңыз.'));
redirect(base_url('index.php'));

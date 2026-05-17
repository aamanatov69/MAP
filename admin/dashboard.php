<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';

require_admin();

$villages = all_villages(['search' => '', 'district_id' => 0, 'infrastructure' => '', 'min_population' => 0, 'max_population' => 0]);
$instructions = all_instructions();

render_header(t('Панель управления', 'Башкаруу панели'), 'admin');
?>

<section class="hero-panel mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-center">
        <div>
            <span class="eyebrow"><?= e(t('Управление системой', 'Системаны башкаруу')) ?></span>
            <h1 class="display-6 fw-bold mb-2"><?= e(t('Здравствуйте, администратор.', 'Саламатсызбы, администратор.')) ?></h1>
            <p class="text-secondary mb-0"><?= e(t('Здесь можно наполнять базу данных, поддерживать инструкции и контролировать содержимое публичного каталога.', 'Бул жерден маалымат базасын толтуруп, нускамаларды жаңыртып жана коомдук каталогдун мазмунун көзөмөлдөсөңүз болот.')) ?></p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-aurora" href="<?= e(base_url('admin/village_form.php')) ?>"><?= e(t('Добавить село', 'Айылды кошуу')) ?></a>
            <a class="btn btn-outline-dark rounded-pill" href="<?= e(base_url('admin/instruction_form.php')) ?>"><?= e(t('Добавить инструкцию', 'Нускаманы кошуу')) ?></a>
            <a class="btn btn-outline-secondary rounded-pill" href="<?= e(base_url('admin/logout.php')) ?>"><?= e(t('Выйти', 'Чыгуу')) ?></a>
        </div>
    </div>
</section>

<section class="card shell-card mb-4">
    <div class="card-body p-4">
        <h2 class="section-title mb-3"><?= e(t('Сёла', 'Айылдар')) ?></h2>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th><?= e(t('Название', 'Аталышы')) ?></th>
                        <th><?= e(t('Район', 'Район')) ?></th>
                        <th><?= e(t('Население', 'Калк саны')) ?></th>
                        <th><?= e(t('Действия', 'Аракеттер')) ?></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($villages as $village): ?>
                    <tr>
                        <td><?= e((string) $village['id']) ?></td>
                        <td><?= e(village_name($village)) ?></td>
                        <td><?= e(district_name(['name_ru' => $village['district_name_ru'], 'name_ky' => $village['district_name_ky']])) ?></td>
                        <td><?= e((string) $village['population']) ?></td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                <a class="btn btn-sm btn-outline-dark rounded-pill" href="<?= e(base_url('admin/village_form.php?id=' . (int) $village['id'])) ?>"><?= e(t('Редактировать', 'Оңдоо')) ?></a>
                                <form method="post" action="<?= e(base_url('admin/village_delete.php')) ?>" onsubmit="return confirm('Delete village?');">
                                    <input type="hidden" name="id" value="<?= e((string) $village['id']) ?>">
                                    <button class="btn btn-sm btn-outline-danger rounded-pill" type="submit"><?= e(t('Удалить', 'Өчүрүү')) ?></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="card shell-card">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="section-title mb-0"><?= e(t('Инструкции', 'Нускамалар')) ?></h2>
            <a class="btn btn-outline-dark rounded-pill" href="<?= e(base_url('admin/instruction_form.php')) ?>"><?= e(t('Новая инструкция', 'Жаңы нускама')) ?></a>
        </div>
        <div class="row g-3">
            <?php foreach ($instructions as $instruction): ?>
                <div class="col-lg-6">
                    <div class="instruction-card h-100">
                        <div class="d-flex justify-content-between gap-2 align-items-start">
                            <div>
                                <div class="step-number"><?= e((string) $instruction['sort_order']) ?></div>
                                <h3><?= e(instruction_title($instruction)) ?></h3>
                            </div>
                            <div class="d-flex flex-wrap gap-2 justify-content-end">
                                <a class="btn btn-sm btn-outline-dark rounded-pill" href="<?= e(base_url('admin/instruction_form.php?id=' . (int) $instruction['id'])) ?>"><?= e(t('Редактировать', 'Оңдоо')) ?></a>
                                <form method="post" action="<?= e(base_url('admin/instruction_delete.php')) ?>" onsubmit="return confirm('Delete instruction?');">
                                    <input type="hidden" name="id" value="<?= e((string) $instruction['id']) ?>">
                                    <button class="btn btn-sm btn-outline-danger rounded-pill" type="submit"><?= e(t('Удалить', 'Өчүрүү')) ?></button>
                                </form>
                            </div>
                        </div>
                        <p class="mb-0"><?= nl2br(e(instruction_content($instruction))) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php render_footer(); ?>

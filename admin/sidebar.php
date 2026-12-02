
<?php

$currentPage = basename($_SERVER['SCRIPT_NAME']);

$adminMenu = [
    'index.php' => 'Обзор',
    'users.php' => 'Пользователи',
    'schedule.php' => 'Расписание',
    'subjects.php' => 'Дисциплины',
    'materials.php' => 'Материалы',
    'feedback.php' => 'Сообщения'
];

?>

<aside class="admin-sidebar">

    <a href="index.php" class="admin-brand">

        <img src="../assets/logo.png"
             alt="ВОЕНМЕХ">

        <div>
            <strong>И354Б</strong>
            <small>Администрирование</small>
        </div>

    </a>

    <nav class="admin-nav">

        <?php foreach ($adminMenu as $file => $label): ?>

            <?php if (is_file(__DIR__ . '/' . $file)): ?>

                <a href="<?= h($file) ?>"
                   class="<?= $currentPage === $file
                       ? 'active' : '' ?>">

                    <?= h($label) ?>

                </a>

            <?php else: ?>

                <span class="admin-nav-disabled">

                    <?= h($label) ?>

                </span>

            <?php endif; ?>

        <?php endforeach; ?>

        <hr>

        <a href="../index.html">
            ← На сайт
        </a>

        <a href="../cabinet.php">
            Личный кабинет
        </a>

    </nav>

</aside>

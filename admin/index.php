
<?php

require_once __DIR__ . '/../config/admin.php';

function h($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Получаем статистику из SQL

$stats = [
    'users' => 0,
    'subjects' => 0,
    'schedule' => 0,
    'materials' => 0,
    'deadlines' => 0,
    'feedback' => 0
];

foreach (array_keys($stats) as $table) {

    $stats[$table] = (int) $pdo->query(
        "SELECT COUNT(*) FROM `$table`"
    )->fetchColumn();

}

$newFeedback = (int) $pdo->query(
    "SELECT COUNT(*) FROM feedback
     WHERE status = 'new'"
)->fetchColumn();

?>
<!DOCTYPE html>
<html lang="ru">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>И354Б — Панель администратора</title>

    <link rel="stylesheet"
          href="../css/bootstrap.min.css">

    <link rel="stylesheet"
          href="../css/style.css">

    <link rel="stylesheet"
          href="../css/admin.css">

</head>

<body class="admin-page">

    <?php require __DIR__ . '/sidebar.php'; ?>

    <main class="admin-main">

        <header class="admin-header">

            <div>

                <div class="eyebrow">
                    Администрирование
                </div>

                <h1>Панель управления</h1>

                <p class="text-secondary mb-0">
                    Управление учебным порталом И354Б
                </p>

            </div>

            <div class="admin-user">

                <strong>
                    <?= h($currentUser['name']) ?>
                </strong>

                <small>Администратор</small>

            </div>

        </header>

        <section class="admin-welcome mb-4">

            <h2>Добро пожаловать!</h2>

            <p class="mb-0">
                Здесь вы можете управлять содержимым
                учебного портала.
            </p>

        </section>

        <section class="admin-stats">

            <article class="admin-stat">
                <span>Пользователи</span>
                <strong><?= $stats['users'] ?></strong>
                <small>Зарегистрированные аккаунты</small>
            </article>

            <article class="admin-stat">
                <span>Расписание</span>
                <strong><?= $stats['schedule'] ?></strong>
                <small>Записей в расписании</small>
            </article>

            <article class="admin-stat">
                <span>Дисциплины</span>
                <strong><?= $stats['subjects'] ?></strong>
                <small>Учебные предметы</small>
            </article>

            <article class="admin-stat">
                <span>Материалы</span>
                <strong><?= $stats['materials'] ?></strong>
                <small>Документы и ссылки</small>
            </article>

            <article class="admin-stat">
                <span>Дедлайны</span>
                <strong><?= $stats['deadlines'] ?></strong>
                <small>Всего учебных заданий</small>
            </article>

            <article class="admin-stat">
                <span>Обратная связь</span>
                <strong><?= $stats['feedback'] ?></strong>
                <small>Новых сообщений: <?= $newFeedback ?></small>
            </article>

        </section>

        <section class="dashboard-panel mt-4">

            <h2 class="dashboard-heading">
                Состояние системы
            </h2>

            <div class="admin-status-row">
                <span>Подключение к базе данных</span>
                <strong class="text-success">
                    ● Работает
                </strong>
            </div>

            <div class="admin-status-row">
                <span>Версия PHP</span>
                <strong><?= h(PHP_VERSION) ?></strong>
            </div>

            <div class="admin-status-row">
                <span>Система авторизации</span>
                <strong class="text-success">
                    ● Активна
                </strong>
            </div>

            <div class="admin-status-row">
                <span>Роль текущего пользователя</span>
                <strong>Администратор</strong>
            </div>

        </section>

    </main>

</body>
</html>

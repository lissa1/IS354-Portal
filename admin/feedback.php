
<?php

require_once __DIR__ . '/../config/admin.php';

function h($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Фильтрация сообщений

$filter = $_GET['status'] ?? 'all';

if (!in_array($filter, ['all', 'new', 'read'], true)) {
    $filter = 'all';
}

// Обработка действий администратора

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_token'], $token)) {

        http_response_code(403);
        exit('Ошибка безопасности.');

    }

    $id = (int) ($_POST['id'] ?? 0);

    $action = $_POST['action'] ?? '';

    if ($id > 0) {

        if ($action === 'read') {

            $stmt = $pdo->prepare(
                "UPDATE feedback
                 SET status = 'read'
                 WHERE id = ?"
            );

            $stmt->execute([$id]);

        } elseif ($action === 'unread') {

            $stmt = $pdo->prepare(
                "UPDATE feedback
                 SET status = 'new'
                 WHERE id = ?"
            );

            $stmt->execute([$id]);

        } elseif ($action === 'delete') {

            $stmt = $pdo->prepare(
                'DELETE FROM feedback WHERE id = ?'
            );

            $stmt->execute([$id]);

        }

    }

    header(
        'Location: feedback.php?status=' .
        urlencode($filter)
    );

    exit;
}

// Статистика

$total = (int) $pdo->query(
    'SELECT COUNT(*) FROM feedback'
)->fetchColumn();

$new = (int) $pdo->query(
    "SELECT COUNT(*) FROM feedback
     WHERE status = 'new'"
)->fetchColumn();

$read = $total - $new;

// Получение сообщений

$sql = 'SELECT * FROM feedback';

$params = [];

if ($filter !== 'all') {

    $sql .= ' WHERE status = ?';

    $params[] = $filter;

}

$sql .= "
    ORDER BY
        CASE WHEN status = 'new' THEN 0 ELSE 1 END,
        created_at DESC,
        id DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$messages = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="ru">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>И354Б — Сообщения</title>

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

                <h1>Сообщения</h1>

                <p class="text-secondary mb-0">
                    Обратная связь от пользователей портала
                </p>

            </div>

        </header>

        <!-- Статистика -->

        <section class="admin-stats mb-4">

            <article class="admin-stat">
                <span>Всего сообщений</span>
                <strong><?= $total ?></strong>
            </article>

            <article class="admin-stat">
                <span>Новые сообщения</span>
                <strong class="text-warning">
                    <?= $new ?>
                </strong>
            </article>

            <article class="admin-stat">
                <span>Прочитанные</span>
                <strong class="text-success">
                    <?= $read ?>
                </strong>
            </article>

        </section>

        <!-- Фильтры -->

        <div class="d-flex flex-wrap gap-2 mb-4">

            <?php

            $filters = [
                'all' => 'Все сообщения',
                'new' => 'Новые',
                'read' => 'Прочитанные'
            ];

            ?>

            <?php foreach ($filters as $key => $label): ?>

                <a href="?status=<?= h($key) ?>"
                   class="btn <?= $filter === $key
                       ? 'btn-primary'
                       : 'btn-outline-secondary' ?>">

                    <?= h($label) ?>

                </a>

            <?php endforeach; ?>

        </div>

        <!-- Список сообщений -->

        <section class="admin-message-list">

            <?php foreach ($messages as $message): ?>

                <article class="admin-message
                    <?= $message['status'] === 'new'
                        ? 'message-new' : '' ?>">

                    <div class="admin-message-header">

                        <div class="admin-message-icon">
                            ✉
                        </div>

                        <div class="admin-message-user">

                            <strong>
                                <?= h($message['name']) ?>
                            </strong>

                            <small>
                                <?= h($message['email']) ?>
                            </small>

                        </div>

                        <?php if ($message['status'] === 'new'): ?>

                            <span class="admin-role message-status-new">
                                Новое
                            </span>

                        <?php else: ?>

                            <span class="admin-role message-status-read">
                                Прочитано
                            </span>

                        <?php endif; ?>

                    </div>

                    <div class="admin-message-text">
                        <?= h($message['message']) ?>
                    </div>

                    <div class="admin-message-date">

                        <?= h(date(
                            'd.m.Y H:i',
                            strtotime($message['created_at'])
                        )) ?>

                    </div>

                    <div class="admin-message-actions">

                        <form method="POST">

                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?= h($_SESSION['csrf_token']) ?>">

                            <input type="hidden"
                                   name="id"
                                   value="<?= (int) $message['id'] ?>">

                            <?php if ($message['status'] === 'new'): ?>

                                <button name="action"
                                        value="read"
                                        class="btn btn-primary btn-sm">

                                    ✓ Отметить прочитанным

                                </button>

                            <?php else: ?>

                                <button name="action"
                                        value="unread"
                                        class="btn btn-outline-primary btn-sm">

                                    Отметить непрочитанным

                                </button>

                            <?php endif; ?>

                            <button name="action"
                                    value="delete"
                                    class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Удалить это сообщение?')">

                                Удалить

                            </button>

                        </form>

                    </div>

                </article>

            <?php endforeach; ?>

            <?php if (!$messages): ?>

                <div class="dashboard-panel text-center py-5">

                    <div class="fs-1 mb-3">✉</div>

                    <h2 class="h5">Сообщений нет</h2>

                    <p class="text-secondary mb-0">
                        Здесь будут отображаться сообщения
                        пользователей.
                    </p>

                </div>

            <?php endif; ?>

        </section>

    </main>

</body>
</html>

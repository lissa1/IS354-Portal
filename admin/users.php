
<?php

require_once __DIR__ . '/../config/admin.php';

function h($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$q = trim((string) ($_GET['q'] ?? ''));

$sql = "
    SELECT
        u.id,
        u.name,
        u.email,
        u.group_name,
        u.role,
        u.created_at,
        (
            SELECT COUNT(*)
            FROM deadlines d
            WHERE d.user_id = u.id
        ) AS deadline_count

    FROM users u
";

$params = [];

if ($q !== '') {

    $sql .= "
        WHERE u.name LIKE ?
        OR u.email LIKE ?
        OR u.group_name LIKE ?
    ";

    $params = [
        '%' . $q . '%',
        '%' . $q . '%',
        '%' . $q . '%'
    ];

}

$sql .= ' ORDER BY u.id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$users = $stmt->fetchAll();

$total = (int) $pdo->query(
    'SELECT COUNT(*) FROM users'
)->fetchColumn();

$students = (int) $pdo->query(
    "SELECT COUNT(*) FROM users
     WHERE role = 'student'"
)->fetchColumn();

$admins = (int) $pdo->query(
    "SELECT COUNT(*) FROM users
     WHERE role = 'admin'"
)->fetchColumn();

?>
<!DOCTYPE html>
<html lang="ru">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>И354Б — Пользователи</title>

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

                <h1>Пользователи</h1>

                <p class="text-secondary">
                    Зарегистрированные аккаунты портала
                </p>

            </div>

        </header>

        <section class="admin-stats mb-4">

            <article class="admin-stat">
                <span>Всего пользователей</span>
                <strong><?= $total ?></strong>
            </article>

            <article class="admin-stat">
                <span>Студенты</span>
                <strong><?= $students ?></strong>
            </article>

            <article class="admin-stat">
                <span>Администраторы</span>
                <strong><?= $admins ?></strong>
            </article>

        </section>

        <section class="dashboard-panel">

            <h2 class="dashboard-heading">
                Список пользователей
            </h2>

            <form method="GET"
                  class="d-flex flex-wrap gap-2 mb-4">

                <input type="search"
                       class="form-control flex-grow-1"
                       name="q"
                       value="<?= h($q) ?>"
                       placeholder="Поиск по имени, email или группе">

                <button class="btn btn-primary"
                        type="submit">
                    Найти
                </button>

                <a href="users.php"
                   class="btn btn-outline-secondary">
                    Сбросить
                </a>

            </form>

            <p class="text-secondary small">
                Найдено: <?= count($users) ?>
            </p>

            <div class="table-responsive">

                <table class="table admin-table align-middle">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Пользователь</th>
                            <th>Группа</th>
                            <th>Роль</th>
                            <th>Дедлайны</th>
                            <th>Регистрация</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($users as $user): ?>

                        <tr>

                            <td>
                                <?= (int) $user['id'] ?>
                            </td>

                            <td>

                                <strong>
                                    <?= h($user['name']) ?>
                                </strong>

                                <?php if (
                                    (int) $user['id'] ===
                                    (int) $currentUser['id']
                                ): ?>

                                    <span class="badge bg-primary">
                                        Вы
                                    </span>

                                <?php endif; ?>

                                <small class="d-block text-secondary">

                                    <?= h($user['email']) ?>

                                </small>

                            </td>

                            <td>
                                <?= h($user['group_name']) ?>
                            </td>

                            <td>

                                <?php if ($user['role'] === 'admin'): ?>

                                    <span class="admin-role role-admin">
                                        Администратор
                                    </span>

                                <?php else: ?>

                                    <span class="admin-role role-student">
                                        Студент
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>
                                <?= (int) $user['deadline_count'] ?>
                            </td>

                            <td>

                                <?= h(date(
                                    'd.m.Y',
                                    strtotime($user['created_at'])
                                )) ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (!$users): ?>

                        <tr>
                            <td colspan="6"
                                class="text-center text-secondary py-4">
                                Пользователи не найдены
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</body>
</html>

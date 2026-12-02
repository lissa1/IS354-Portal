
<?php

require_once __DIR__ . '/../config/admin.php';

function h($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$error = '';
$editId = 0;
$name = '';
$description = '';

// Добавление и редактирование

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_token'], $token)) {

        http_response_code(403);
        exit('Ошибка безопасности.');

    }

    $editId = (int) ($_POST['id'] ?? 0);

    $name = trim((string) ($_POST['name'] ?? ''));

    $description = trim(
        (string) ($_POST['description'] ?? '')
    );

    if (
        mb_strlen($name) < 2 ||
        mb_strlen($name) > 255 ||
        mb_strlen($description) > 2000
    ) {

        $error = 'Проверьте название и описание дисциплины.';

    } else {

        try {

            if ($editId > 0) {

                $stmt = $pdo->prepare(
                    'UPDATE subjects
                     SET name = ?, description = ?
                     WHERE id = ?'
                );

                $stmt->execute([
                    $name,
                    $description,
                    $editId
                ]);

            } else {

                $stmt = $pdo->prepare(
                    'INSERT INTO subjects
                     (name, description)
                     VALUES (?, ?)'
                );

                $stmt->execute([
                    $name,
                    $description
                ]);

            }

            header('Location: subjects.php?saved=1');
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {

                $error = 'Такая дисциплина уже существует.';

            } else {

                error_log($e->getMessage());

                $error = 'Не удалось сохранить данные.';

            }

        }

    }

}

// Загрузка редактируемого предмета

if (
    $_SERVER['REQUEST_METHOD'] === 'GET' &&
    isset($_GET['edit'])
) {

    $editId = (int) $_GET['edit'];

    $stmt = $pdo->prepare(
        'SELECT * FROM subjects WHERE id = ?'
    );

    $stmt->execute([$editId]);

    $subject = $stmt->fetch();

    if ($subject) {

        $name = $subject['name'];

        $description = $subject['description'] ?? '';

    } else {

        $editId = 0;

        $error = 'Дисциплина не найдена.';

    }

}

// Получаем все дисциплины и статистику

$subjects = $pdo->query(
    'SELECT
        s.id,
        s.name,
        s.description,

        (
            SELECT COUNT(*)
            FROM schedule sc
            WHERE sc.subject_id = s.id
        ) AS lessons_count,

        (
            SELECT COUNT(*)
            FROM materials m
            WHERE m.subject_id = s.id
        ) AS materials_count

     FROM subjects s

     ORDER BY s.id'
)->fetchAll();

$totalLessons = (int) $pdo->query(
    'SELECT COUNT(*) FROM schedule'
)->fetchColumn();

$totalMaterials = (int) $pdo->query(
    'SELECT COUNT(*) FROM materials'
)->fetchColumn();

?>
<!DOCTYPE html>
<html lang="ru">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>И354Б — Управление дисциплинами</title>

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

                <h1>Учебные дисциплины</h1>

                <p class="text-secondary mb-0">
                    Управление предметами учебной группы
                </p>

            </div>

        </header>

        <section class="admin-stats mb-4">

            <article class="admin-stat">
                <span>Дисциплины</span>
                <strong><?= count($subjects) ?></strong>
            </article>

            <article class="admin-stat">
                <span>Занятия</span>
                <strong><?= $totalLessons ?></strong>
            </article>

            <article class="admin-stat">
                <span>Материалы</span>
                <strong><?= $totalMaterials ?></strong>
            </article>

        </section>

        <?php if (($_GET['saved'] ?? '') === '1'): ?>

            <div class="alert alert-success">
                Изменения успешно сохранены.
            </div>

        <?php endif; ?>

        <div class="row g-4">

            <div class="col-xl-4">

                <article class="dashboard-panel">

                    <h2 class="dashboard-heading">

                        <?= $editId > 0
                            ? 'Редактировать дисциплину'
                            : 'Добавить дисциплину' ?>

                    </h2>

                    <?php if ($error): ?>

                        <div class="alert alert-danger">
                            <?= h($error) ?>
                        </div>

                    <?php endif; ?>

                    <form method="POST" action="subjects.php">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= h($_SESSION['csrf_token']) ?>">

                        <input type="hidden"
                               name="id"
                               value="<?= $editId ?>">

                        <div class="mb-3">

                            <label for="subjectName"
                                   class="form-label">
                                Название дисциплины
                            </label>

                            <input type="text"
                                   name="name"
                                   id="subjectName"
                                   class="form-control"
                                   value="<?= h($name) ?>"
                                   maxlength="255"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label for="subjectDescription"
                                   class="form-label">
                                Описание
                            </label>

                            <textarea name="description"
                                      id="subjectDescription"
                                      class="form-control"
                                      rows="5"
                                      maxlength="2000"><?= h($description) ?></textarea>

                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">

                            <?= $editId > 0
                                ? 'Сохранить изменения'
                                : '+ Добавить дисциплину' ?>

                        </button>

                        <?php if ($editId > 0): ?>

                            <a href="subjects.php"
                               class="btn btn-outline-secondary w-100 mt-2">
                                Отмена
                            </a>

                        <?php endif; ?>

                    </form>

                </article>

            </div>

            <div class="col-xl-8">

                <article class="dashboard-panel">

                    <h2 class="dashboard-heading">
                        Список дисциплин
                    </h2>

                    <div class="admin-subject-list">

                        <?php foreach ($subjects as $subject): ?>

                            <div class="admin-subject">

                                <div class="admin-subject-heading">

                                    <div class="admin-subject-number">
                                        <?= (int) $subject['id'] ?>
                                    </div>

                                    <div class="flex-grow-1">

                                        <h3>
                                            <?= h($subject['name']) ?>
                                        </h3>

                                        <div class="text-secondary small">

                                            Занятий:
                                            <?= (int) $subject['lessons_count'] ?>

                                            · Материалов:
                                            <?= (int) $subject['materials_count'] ?>

                                        </div>

                                    </div>

                                </div>

                                <?php if (!empty($subject['description'])): ?>

                                    <p class="admin-subject-description">

                                        <?= h($subject['description']) ?>

                                    </p>

                                <?php endif; ?>

                                <a href="?edit=<?= (int) $subject['id'] ?>"
                                   class="btn btn-outline-primary btn-sm mt-3">

                                    ✎ Редактировать

                                </a>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </article>

            </div>

        </div>

    </main>

</body>
</html>


<?php

require_once __DIR__ . '/../config/admin.php';

function h($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$days = [
    1 => 'Понедельник',
    2 => 'Вторник',
    3 => 'Среда',
    4 => 'Четверг',
    5 => 'Пятница',
    6 => 'Суббота',
    7 => 'Воскресенье'
];

$weeks = [
    'odd' => 'Нечётная',
    'even' => 'Чётная',
    'both' => 'Обе недели'
];

$types = [
    'лек' => 'Лекция',
    'пр' => 'Практика',
    'лаб' => 'Лабораторная'
];

$error = '';

$editId = 0;

$lesson = [
    'subject_id' => '',
    'day_of_week' => 1,
    'week_type' => 'both',
    'start_time' => '',
    'end_time' => '',
    'lesson_type' => 'пр',
    'teacher' => '',
    'room' => ''
];

// Добавление, редактирование и удаление

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_token'], $token)) {

        http_response_code(403);
        exit('Ошибка безопасности.');

    }

    $action = $_POST['action'] ?? '';

    $editId = (int) ($_POST['id'] ?? 0);

    if ($action === 'delete' && $editId > 0) {

        $stmt = $pdo->prepare(
            'DELETE FROM schedule WHERE id = ?'
        );

        $stmt->execute([$editId]);

        header('Location: schedule.php?deleted=1');
        exit;

    }

    if ($action !== 'save') {
        http_response_code(400);
        exit('Неизвестное действие.');
    }

    $lesson = [
        'subject_id' => (int) ($_POST['subject_id'] ?? 0),

        'day_of_week' => (int) ($_POST['day_of_week'] ?? 0),

        'week_type' => (string) ($_POST['week_type'] ?? ''),

        'start_time' => (string) ($_POST['start_time'] ?? ''),

        'end_time' => (string) ($_POST['end_time'] ?? ''),

        'lesson_type' => (string) ($_POST['lesson_type'] ?? ''),

        'teacher' => trim((string) ($_POST['teacher'] ?? '')),

        'room' => trim((string) ($_POST['room'] ?? ''))
    ];

    $timePattern = '/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D';

    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM subjects WHERE id = ?'
    );

    $stmt->execute([$lesson['subject_id']]);

    $subjectExists = (bool) $stmt->fetchColumn();

    if (
        !$subjectExists ||
        !isset($days[$lesson['day_of_week']]) ||
        !isset($weeks[$lesson['week_type']]) ||
        !isset($types[$lesson['lesson_type']]) ||
        !preg_match($timePattern, $lesson['start_time']) ||
        !preg_match($timePattern, $lesson['end_time']) ||
        $lesson['start_time'] >= $lesson['end_time'] ||
        mb_strlen($lesson['teacher']) > 255 ||
        mb_strlen($lesson['room']) > 50
    ) {

        $error = 'Проверьте дисциплину, время и остальные поля.';

    } else {

        $params = [
            $lesson['subject_id'],
            $lesson['day_of_week'],
            $lesson['week_type'],
            $lesson['start_time'],
            $lesson['end_time'],
            $lesson['lesson_type'],
            $lesson['teacher'],
            $lesson['room']
        ];

        try {

            if ($editId > 0) {

                $stmt = $pdo->prepare(
                    'UPDATE schedule SET
                        subject_id = ?,
                        day_of_week = ?,
                        week_type = ?,
                        start_time = ?,
                        end_time = ?,
                        lesson_type = ?,
                        teacher = ?,
                        room = ?
                     WHERE id = ?'
                );

                $params[] = $editId;

            } else {

                $stmt = $pdo->prepare(
                    'INSERT INTO schedule (
                        subject_id,
                        day_of_week,
                        week_type,
                        start_time,
                        end_time,
                        lesson_type,
                        teacher,
                        room
                     ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                );

            }

            $stmt->execute($params);

            header('Location: schedule.php?saved=1');
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = 'Не удалось сохранить занятие.';

        }

    }

}

// Загрузка занятия для редактирования

if (
    $_SERVER['REQUEST_METHOD'] === 'GET' &&
    isset($_GET['edit'])
) {

    $editId = (int) $_GET['edit'];

    $stmt = $pdo->prepare(
        'SELECT * FROM schedule WHERE id = ?'
    );

    $stmt->execute([$editId]);

    $found = $stmt->fetch();

    if ($found) {

        $lesson = $found;

    } else {

        $editId = 0;

        $error = 'Занятие не найдено.';

    }

}

// Список дисциплин

$subjects = $pdo->query(
    'SELECT id, name FROM subjects ORDER BY name'
)->fetchAll();

// Фильтрация расписания

$dayFilter = (int) ($_GET['day'] ?? 0);

$sql = '
    SELECT sc.*, s.name AS subject
    FROM schedule sc
    INNER JOIN subjects s
        ON sc.subject_id = s.id
';

$params = [];

if (isset($days[$dayFilter])) {

    $sql .= ' WHERE sc.day_of_week = ?';

    $params[] = $dayFilter;

}

$sql .= ' ORDER BY sc.day_of_week, sc.start_time, sc.id';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$lessons = $stmt->fetchAll();

// Статистика

$total = (int) $pdo->query(
    'SELECT COUNT(*) FROM schedule'
)->fetchColumn();

$odd = (int) $pdo->query(
    "SELECT COUNT(*) FROM schedule
     WHERE week_type IN ('odd', 'both')"
)->fetchColumn();

$even = (int) $pdo->query(
    "SELECT COUNT(*) FROM schedule
     WHERE week_type IN ('even', 'both')"
)->fetchColumn();

?>
<!DOCTYPE html>
<html lang="ru">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>И354Б — Управление расписанием</title>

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

                <h1>Управление расписанием</h1>

                <p class="text-secondary mb-0">
                    Редактирование учебных занятий группы
                </p>

            </div>

        </header>

        <section class="admin-stats mb-4">

            <article class="admin-stat">
                <span>Всего записей</span>
                <strong><?= $total ?></strong>
            </article>

            <article class="admin-stat">
                <span>Нечётная неделя</span>
                <strong><?= $odd ?></strong>
            </article>

            <article class="admin-stat">
                <span>Чётная неделя</span>
                <strong><?= $even ?></strong>
            </article>

        </section>

        <?php if (($_GET['saved'] ?? '') === '1'): ?>

            <div class="alert alert-success">
                Занятие успешно сохранено.
            </div>

        <?php endif; ?>

        <?php if (($_GET['deleted'] ?? '') === '1'): ?>

            <div class="alert alert-success">
                Занятие удалено.
            </div>

        <?php endif; ?>

        <div class="row g-4">

            <!-- Форма -->

            <div class="col-xl-4">

                <article class="dashboard-panel">

                    <h2 class="dashboard-heading">

                        <?= $editId > 0
                            ? 'Редактировать занятие'
                            : 'Добавить занятие' ?>

                    </h2>

                    <?php if ($error): ?>

                        <div class="alert alert-danger">
                            <?= h($error) ?>
                        </div>

                    <?php endif; ?>

                    <form method="POST" action="schedule.php">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= h($_SESSION['csrf_token']) ?>">

                        <input type="hidden"
                               name="action"
                               value="save">

                        <input type="hidden"
                               name="id"
                               value="<?= $editId ?>">

                        <div class="mb-3">

                            <label class="form-label"
                                   for="subject_id">
                                Дисциплина
                            </label>

                            <select class="form-select"
                                    id="subject_id"
                                    name="subject_id"
                                    required>

                                <option value="">
                                    Выберите дисциплину
                                </option>

                                <?php foreach ($subjects as $subject): ?>

                                    <option
                                        value="<?= (int) $subject['id'] ?>"
                                        <?= (int) $lesson['subject_id'] ===
                                            (int) $subject['id']
                                            ? 'selected' : '' ?>>

                                        <?= h($subject['name']) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label"
                                   for="day_of_week">
                                День недели
                            </label>

                            <select class="form-select"
                                    id="day_of_week"
                                    name="day_of_week">

                                <?php foreach ($days as $key => $label): ?>

                                    <option value="<?= $key ?>"
                                        <?= (int) $lesson['day_of_week'] === $key
                                            ? 'selected' : '' ?>>

                                        <?= h($label) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label"
                                   for="week_type">
                                Учебная неделя
                            </label>

                            <select class="form-select"
                                    id="week_type"
                                    name="week_type">

                                <?php foreach ($weeks as $key => $label): ?>

                                    <option value="<?= h($key) ?>"
                                        <?= $lesson['week_type'] === $key
                                            ? 'selected' : '' ?>>

                                        <?= h($label) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label"
                                   for="lesson_type">
                                Тип занятия
                            </label>

                            <select class="form-select"
                                    id="lesson_type"
                                    name="lesson_type">

                                <?php foreach ($types as $key => $label): ?>

                                    <option value="<?= h($key) ?>"
                                        <?= $lesson['lesson_type'] === $key
                                            ? 'selected' : '' ?>>

                                        <?= h($label) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="row g-2 mb-3">

                            <div class="col-6">

                                <label class="form-label"
                                       for="start_time">
                                    Начало
                                </label>

                                <input type="time"
                                       class="form-control"
                                       id="start_time"
                                       name="start_time"
                                       value="<?= h(substr($lesson['start_time'], 0, 5)) ?>"
                                       required>

                            </div>

                            <div class="col-6">

                                <label class="form-label"
                                       for="end_time">
                                    Окончание
                                </label>

                                <input type="time"
                                       class="form-control"
                                       id="end_time"
                                       name="end_time"
                                       value="<?= h(substr($lesson['end_time'], 0, 5)) ?>"
                                       required>

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label"
                                   for="teacher">
                                Преподаватель
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="teacher"
                                   name="teacher"
                                   maxlength="255"
                                   value="<?= h($lesson['teacher']) ?>">

                        </div>

                        <div class="mb-3">

                            <label class="form-label"
                                   for="room">
                                Аудитория
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="room"
                                   name="room"
                                   maxlength="50"
                                   value="<?= h($lesson['room']) ?>">

                        </div>

                        <button class="btn btn-primary w-100"
                                type="submit">

                            <?= $editId > 0
                                ? 'Сохранить изменения'
                                : '+ Добавить занятие' ?>

                        </button>

                        <?php if ($editId > 0): ?>

                            <a href="schedule.php"
                               class="btn btn-outline-secondary w-100 mt-2">
                                Отмена
                            </a>

                        <?php endif; ?>

                    </form>

                </article>

            </div>

            <!-- Расписание -->

            <div class="col-xl-8">

                <article class="dashboard-panel">

                    <h2 class="dashboard-heading">
                        Список занятий
                    </h2>

                    <form method="GET"
                          class="d-flex flex-wrap gap-2 mb-4">

                        <select name="day"
                                class="form-select">

                            <option value="0">
                                Все дни
                            </option>

                            <?php foreach ($days as $key => $label): ?>

                                <option value="<?= $key ?>"
                                    <?= $dayFilter === $key
                                        ? 'selected' : '' ?>>

                                    <?= h($label) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <button class="btn btn-primary">
                            Показать
                        </button>

                        <a href="schedule.php"
                           class="btn btn-outline-secondary">
                            Сбросить
                        </a>

                    </form>

                    <p class="text-secondary small">
                        Найдено занятий: <?= count($lessons) ?>
                    </p>

                    <?php $previousDay = 0; ?>

                    <?php foreach ($lessons as $item): ?>

                        <?php if (
                            $previousDay !== (int) $item['day_of_week']
                        ): ?>

                            <h3 class="admin-day-heading">

                                <?= h($days[$item['day_of_week']]) ?>

                            </h3>

                            <?php $previousDay = (int) $item['day_of_week']; ?>

                        <?php endif; ?>

                        <article class="admin-lesson mb-3">

                            <div class="admin-lesson-top">

                                <span class="admin-lesson-time">

                                    <?= h(substr($item['start_time'], 0, 5)) ?>

                                    —

                                    <?= h(substr($item['end_time'], 0, 5)) ?>

                                </span>

                                <span class="admin-role role-student">

                                    <?= h($types[$item['lesson_type']]) ?>

                                </span>

                                <span class="admin-role role-student">

                                    <?= h($weeks[$item['week_type']]) ?>

                                </span>

                            </div>

                            <h3>

                                <?= h($item['subject']) ?>

                            </h3>

                            <p class="text-secondary small mb-2">

                                Преподаватель:

                                <?= h($item['teacher'] ?: 'Не указан') ?>

                            </p>

                            <p class="text-secondary small">

                                Аудитория:

                                <strong>

                                    <?= h($item['room'] ?: 'Не указана') ?>

                                </strong>

                            </p>

                            <div class="d-flex flex-wrap gap-2">

                                <a href="?edit=<?= (int) $item['id'] ?>"
                                   class="btn btn-outline-primary btn-sm">

                                    ✎ Редактировать

                                </a>

                                <form method="POST"
                                      action="schedule.php"
                                      onsubmit="return confirm('Удалить занятие из расписания?')">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= h($_SESSION['csrf_token']) ?>">

                                    <input type="hidden"
                                           name="action"
                                           value="delete">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int) $item['id'] ?>">

                                    <button class="btn btn-outline-danger btn-sm"
                                            type="submit">

                                        Удалить

                                    </button>

                                </form>

                            </div>

                        </article>

                    <?php endforeach; ?>

                    <?php if (!$lessons): ?>

                        <p class="text-center text-secondary py-4">
                            Занятий не найдено.
                        </p>

                    <?php endif; ?>

                </article>

            </div>

        </div>

    </main>

</body>
</html>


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
$subjectId = 0;
$externalUrl = '';

$uploadDir = __DIR__ . '/../materials/uploads/';

$allowedTypes = [
    'pdf' => [
        'application/pdf'
    ],
    'docx' => [
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/zip'
    ],
    'xlsx' => [
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/zip'
    ],
    'pptx' => [
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'application/zip'
    ],
    'txt' => [
        'text/plain'
    ]
];

// Проверка внешней ссылки

function validUrl($url) {

    return filter_var(
        $url,
        FILTER_VALIDATE_URL
    ) && in_array(
        strtolower((string) parse_url(
            $url,
            PHP_URL_SCHEME
        )),
        ['http', 'https'],
        true
    );

}

// Обработка действий

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $token
    )) {

        http_response_code(403);
        exit('Ошибка безопасности.');

    }

    $action = $_POST['action'] ?? '';

    $editId = (int) ($_POST['id'] ?? 0);

    // Удаление записи из каталога

    if ($action === 'delete' && $editId > 0) {

        $stmt = $pdo->prepare(
            'DELETE FROM materials WHERE id = ?'
        );

        $stmt->execute([$editId]);

        header('Location: materials.php?deleted=1');
        exit;

    }

    if ($action !== 'save') {

        http_response_code(400);
        exit('Неизвестное действие.');

    }

    $name = trim(
        (string) ($_POST['name'] ?? '')
    );

    $subjectId = (int) (
        $_POST['subject_id'] ?? 0
    );

    $externalUrl = trim(
        (string) ($_POST['external_url'] ?? '')
    );

    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM subjects
         WHERE id = ?'
    );

    $stmt->execute([$subjectId]);

    $subjectExists = (bool) $stmt->fetchColumn();

    $oldMaterial = null;

    if ($editId > 0) {

        $stmt = $pdo->prepare(
            'SELECT * FROM materials WHERE id = ?'
        );

        $stmt->execute([$editId]);

        $oldMaterial = $stmt->fetch();

    }

    $file = $_FILES['material_file'] ?? null;

    $hasUpload = $file &&
        $file['error'] !== UPLOAD_ERR_NO_FILE;

    $filePath = $oldMaterial['file_path'] ?? '';

    $fileType = $oldMaterial['file_type'] ?? '';

    $isExternal = (int) (
        $oldMaterial['is_external'] ?? 0
    );

    $newFile = null;

    if (
        mb_strlen($name) < 2 ||
        mb_strlen($name) > 255 ||
        !$subjectExists
    ) {

        $error = 'Введите название и выберите дисциплину.';

    } elseif ($editId > 0 && !$oldMaterial) {

        $error = 'Материал не найден.';

    } elseif ($externalUrl !== '' && $hasUpload) {

        $error = 'Выберите файл или ссылку, но не оба варианта.';

    } elseif ($externalUrl !== '') {

        if (
            !validUrl($externalUrl) ||
            strlen($externalUrl) > 1000
        ) {

            $error = 'Введите корректную ссылку HTTP или HTTPS.';

        } else {

            $filePath = $externalUrl;
            $fileType = 'LINK';
            $isExternal = 1;

        }

    } elseif ($hasUpload) {

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $error = 'Ошибка загрузки файла.';

        } elseif (
            $file['size'] <= 0 ||
            $file['size'] > 20 * 1024 * 1024
        ) {

            $error = 'Размер файла должен быть не более 20 МБ.';

        } else {

            $extension = strtolower(
                pathinfo(
                    $file['name'],
                    PATHINFO_EXTENSION
                )
            );

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file(
                $file['tmp_name']
            );

            if (
                !isset($allowedTypes[$extension]) ||
                !in_array(
                    $mime,
                    $allowedTypes[$extension],
                    true
                )
            ) {

                $error = 'Недопустимый формат файла.';

            } else {

                $storedName = bin2hex(
                    random_bytes(16)
                ) . '.' . $extension;

                $newFile = $uploadDir . $storedName;

                if (
                    !is_dir($uploadDir) ||
                    !move_uploaded_file(
                        $file['tmp_name'],
                        $newFile
                    )
                ) {

                    $error = 'Не удалось сохранить файл.';

                } else {

                    $filePath =
                        'materials/uploads/' .
                        $storedName;

                    $fileType = strtoupper($extension);

                    $isExternal = 0;

                    // Сохраняем расширение в названии

                    if (
                        !str_ends_with(
                            strtolower($name),
                            '.' . $extension
                        )
                    ) {

                        $name .= '.' . $extension;

                    }

                }

            }

        }

    } elseif (!$oldMaterial) {

        $error = 'Выберите документ или укажите ссылку.';

    }

    if ($error === '' && mb_strlen($name) > 255) {

        $error = 'Название файла слишком длинное.';

    }

    // Сохранение записи в SQL

    if ($error === '') {

        try {

            $params = [
                $subjectId,
                $name,
                $filePath,
                $fileType,
                $isExternal
            ];

            if ($editId > 0) {

                $stmt = $pdo->prepare(
                    'UPDATE materials SET
                        subject_id = ?,
                        name = ?,
                        file_path = ?,
                        file_type = ?,
                        is_external = ?
                     WHERE id = ?'
                );

                $params[] = $editId;

            } else {

                $stmt = $pdo->prepare(
                    'INSERT INTO materials (
                        subject_id,
                        name,
                        file_path,
                        file_type,
                        is_external
                     ) VALUES (?, ?, ?, ?, ?)'
                );

            }

            $stmt->execute($params);

            header('Location: materials.php?saved=1');
            exit;

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $error = 'Не удалось сохранить материал.';

        }

    }

    if ($newFile && is_file($newFile)) {

        unlink($newFile);

    }

}

// Загрузка редактируемого материала

if (
    $_SERVER['REQUEST_METHOD'] === 'GET' &&
    isset($_GET['edit'])
) {

    $editId = (int) $_GET['edit'];

    $stmt = $pdo->prepare(
        'SELECT * FROM materials WHERE id = ?'
    );

    $stmt->execute([$editId]);

    $item = $stmt->fetch();

    if ($item) {

        $name = $item['name'];

        $subjectId = (int) $item['subject_id'];

    } else {

        $editId = 0;

        $error = 'Материал не найден.';

    }

}

// Получаем дисциплины

$subjects = $pdo->query(
    'SELECT id, name
     FROM subjects
     ORDER BY name'
)->fetchAll();

// Получаем каталог

$materials = $pdo->query(
    'SELECT
        m.*,
        s.name AS category
     FROM materials m
     INNER JOIN subjects s
        ON m.subject_id = s.id
     ORDER BY m.id DESC'
)->fetchAll();

$externalCount = 0;

foreach ($materials as $item) {

    if ((int) $item['is_external'] === 1) {

        $externalCount++;

    }

}

?>
<!DOCTYPE html>
<html lang="ru">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>И354Б — Учебные материалы</title>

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

                <h1>Учебные материалы</h1>

                <p class="text-secondary mb-0">
                    Управление документами и ссылками
                </p>

            </div>

        </header>

        <section class="admin-stats mb-4">

            <article class="admin-stat">
                <span>Всего материалов</span>
                <strong><?= count($materials) ?></strong>
            </article>

            <article class="admin-stat">
                <span>Документы</span>
                <strong>
                    <?= count($materials) - $externalCount ?>
                </strong>
            </article>

            <article class="admin-stat">
                <span>Внешние ссылки</span>
                <strong><?= $externalCount ?></strong>
            </article>

        </section>

        <?php if (($_GET['saved'] ?? '') === '1'): ?>

            <div class="alert alert-success">
                Материал успешно сохранён.
            </div>

        <?php endif; ?>

        <?php if (($_GET['deleted'] ?? '') === '1'): ?>

            <div class="alert alert-success">
                Материал удалён из каталога.
            </div>

        <?php endif; ?>

        <div class="row g-4">

            <div class="col-xl-4">

                <article class="dashboard-panel">

                    <h2 class="dashboard-heading">

                        <?= $editId > 0
                            ? 'Редактировать материал'
                            : 'Добавить материал' ?>

                    </h2>

                    <?php if ($error): ?>

                        <div class="alert alert-danger">
                            <?= h($error) ?>
                        </div>

                    <?php endif; ?>

                    <form method="POST"
                          action="materials.php"
                          enctype="multipart/form-data">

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
                                   for="materialName">
                                Название материала
                            </label>

                            <input type="text"
                                   name="name"
                                   id="materialName"
                                   class="form-control"
                                   value="<?= h($name) ?>"
                                   maxlength="255"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label"
                                   for="materialSubject">
                                Дисциплина
                            </label>

                            <select name="subject_id"
                                    id="materialSubject"
                                    class="form-select"
                                    required>

                                <option value="">
                                    Выберите дисциплину
                                </option>

                                <?php foreach ($subjects as $subject): ?>

                                    <option
                                        value="<?= (int) $subject['id'] ?>"
                                        <?= $subjectId === (int) $subject['id']
                                            ? 'selected' : '' ?>>

                                        <?= h($subject['name']) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="admin-upload-box mb-3">

                            <div class="fs-2 mb-2">
                                📁
                            </div>

                            <label class="form-label"
                                   for="materialFile">
                                Загрузить документ
                            </label>

                            <input type="file"
                                   name="material_file"
                                   id="materialFile"
                                   class="form-control"
                                   accept=".pdf,.docx,.xlsx,.pptx,.txt">

                            <div class="form-text">

                                PDF, DOCX, XLSX, PPTX, TXT.
                                До 20 МБ.

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label"
                                   for="externalUrl">
                                Или внешняя ссылка
                            </label>

                            <input type="url"
                                   name="external_url"
                                   id="externalUrl"
                                   class="form-control"
                                   placeholder="https://..."
                                   value="<?= h($externalUrl) ?>">

                        </div>

                        <?php if ($editId > 0): ?>

                            <p class="small text-secondary">

                                Если не выбрать новый файл
                                или ссылку, прежний документ
                                будет сохранён.

                            </p>

                        <?php endif; ?>

                        <button class="btn btn-primary w-100"
                                type="submit">

                            <?= $editId > 0
                                ? 'Сохранить изменения'
                                : '+ Добавить материал' ?>

                        </button>

                        <?php if ($editId > 0): ?>

                            <a href="materials.php"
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
                        Каталог материалов
                    </h2>

                    <p class="text-secondary small">
                        Всего: <?= count($materials) ?>
                    </p>

                    <?php foreach ($materials as $item): ?>

                        <?php

                        $external =
                            (int) $item['is_external'] === 1;

                        $path = (string) $item['file_path'];

                        $openUrl = '';

                        if ($external && validUrl($path)) {

                            $openUrl = $path;

                        } elseif (!$external) {

                            $decoded = rawurldecode($path);

                            if (
                                str_starts_with(
                                    $decoded,
                                    'materials/'
                                ) &&
                                !str_contains($decoded, '..') &&
                                !str_contains($decoded, '\\')
                            ) {

                                $openUrl = '../' . $path;

                            }

                        }

                        ?>

                        <article class="admin-material mb-3">

                            <div class="admin-material-heading">

                                <div class="admin-material-icon">

                                    <?= $external ? '🔗' : '📄' ?>

                                    <small>
                                        <?= h($item['file_type']) ?>
                                    </small>

                                </div>

                                <div class="flex-grow-1">

                                    <h3>
                                        <?= h($item['name']) ?>
                                    </h3>

                                    <p class="text-secondary small mb-0">

                                        <?= h($item['category']) ?>

                                    </p>

                                </div>

                            </div>

                            <div class="d-flex flex-wrap gap-2 mt-3">

                                <?php if ($openUrl !== ''): ?>

                                    <a href="<?= h($openUrl) ?>"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-outline-secondary btn-sm">

                                        Открыть

                                    </a>

                                <?php endif; ?>

                                <a href="?edit=<?= (int) $item['id'] ?>"
                                   class="btn btn-outline-primary btn-sm">

                                    ✎ Редактировать

                                </a>

                                <form method="POST"
                                      action="materials.php"
                                      onsubmit="return confirm('Удалить материал из каталога?')">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= h($_SESSION['csrf_token']) ?>">

                                    <input type="hidden"
                                           name="action"
                                           value="delete">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int) $item['id'] ?>">

                                    <button type="submit"
                                            class="btn btn-outline-danger btn-sm">

                                        Удалить

                                    </button>

                                </form>

                            </div>

                        </article>

                    <?php endforeach; ?>

                    <?php if (!$materials): ?>

                        <p class="text-secondary text-center py-4">
                            Материалов пока нет.
                        </p>

                    <?php endif; ?>

                </article>

            </div>

        </div>

    </main>

</body>
</html>

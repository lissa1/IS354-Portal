<?php

require_once __DIR__ . '/config/auth.php';

// Проверяем идентификатор документа

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Некорректный идентификатор файла.');
}

// Получаем документ из базы данных

$stmt = $pdo->prepare(
    'SELECT id, name, file_path, is_external
     FROM materials
     WHERE id = ?
     LIMIT 1'
);

$stmt->execute([$id]);

$material = $stmt->fetch();

if (!$material) {
    http_response_code(404);
    exit('Материал не найден.');
}

// Внешние ссылки открываются отдельно

if ((int)$material['is_external'] === 1) {
    http_response_code(400);
    exit('Это внешний источник.');
}

// Проверяем расположение файла

$baseDir = realpath(__DIR__ . '/materials');

$relativePath = rawurldecode(
    $material['file_path']
);

if (!str_starts_with($relativePath, 'materials/')) {
    http_response_code(403);
    exit('Доступ запрещён.');
}

$filePath = realpath(
    __DIR__ . '/' . $relativePath
);

if (
    !$baseDir ||
    !$filePath ||
    !str_starts_with(
        $filePath,
        $baseDir . DIRECTORY_SEPARATOR
    ) ||
    !is_file($filePath) ||
    !is_readable($filePath)
) {
    http_response_code(404);
    exit('Файл не найден.');
}

// Разрешённые форматы документов

$extension = strtolower(
    pathinfo($filePath, PATHINFO_EXTENSION)
);

$mimeTypes = [
    'pdf' => 'application/pdf',
    'doc' => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'xls' => 'application/vnd.ms-excel',
    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'ppt' => 'application/vnd.ms-powerpoint',
    'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    'txt' => 'text/plain'
];

if (!isset($mimeTypes[$extension])) {
    http_response_code(403);
    exit('Недопустимый формат файла.');
}

// Подготавливаем имя документа

$fileName = basename($material['name']);

$fileName = str_replace(
    ["\r", "\n", '"', '\\'],
    '_',
    $fileName
);

if (!str_ends_with(
    strtolower($fileName),
    '.' . $extension
)) {
    $fileName .= '.' . $extension;
}

// Открытие или скачивание

$disposition = (
    ($_GET['mode'] ?? '') === 'view' &&
    $extension === 'pdf'
) ? 'inline' : 'attachment';

session_write_close();

header('Content-Type: ' . $mimeTypes[$extension]);

header('X-Content-Type-Options: nosniff');

header('Cache-Control: private, no-store');

header(
    'Content-Disposition: ' .
    $disposition .
    "; filename=\"document.$extension\"" .
    "; filename*=UTF-8''" .
    rawurlencode($fileName)
);

header('Content-Length: ' . filesize($filePath));

readfile($filePath);

exit;

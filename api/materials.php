<?php

require_once __DIR__ . '/../config/session.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

// Проверка авторизации

if (empty($_SESSION['user_id'])) {

    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Необходимо войти в аккаунт.'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// Проверка метода запроса

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {

    http_response_code(405);
    header('Allow: GET');

    echo json_encode([
        'success' => false,
        'message' => 'Метод не поддерживается.'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

require_once __DIR__ . '/../config/database.php';

try {

    // Проверка существования пользователя

    $userStmt = $pdo->prepare(
        'SELECT id FROM users WHERE id = ? LIMIT 1'
    );

    $userStmt->execute([$_SESSION['user_id']]);

    if (!$userStmt->fetch()) {

        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Необходимо войти в аккаунт.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // Получение учебных материалов

    
$stmt = $pdo->query(
    'SELECT
        m.id,
        m.subject_id,
        s.name AS category,
        m.name,
        m.file_path,
        m.file_type,
        m.is_external
     FROM materials m
     INNER JOIN subjects s
        ON m.subject_id = s.id
     WHERE m.id != 1
     ORDER BY m.id'
);


    $items = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'count' => count($items),
        'items' => $items
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Не удалось загрузить материалы.'
    ], JSON_UNESCAPED_UNICODE);

}

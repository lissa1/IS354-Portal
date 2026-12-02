
<?php

require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond($data, $status = 200) {

    http_response_code($status);

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE
    );

    exit;
}

// Проверка авторизации

if (empty($_SESSION['user_id'])) {

    respond([
        'success' => false,
        'message' => 'Необходимо войти в аккаунт.'
    ], 401);

}

// Проверка метода запроса

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    respond([
        'success' => false,
        'message' => 'Метод не поддерживается.'
    ], 405);

}

// Получение сообщения

$data = json_decode(
    file_get_contents('php://input'),
    true
);

if (!is_array($data)) {

    respond([
        'success' => false,
        'message' => 'Некорректные данные.'
    ], 400);

}

// Проверка CSRF-токена

$token = (string) ($data['csrf_token'] ?? '');

if (!hash_equals($_SESSION['csrf_token'], $token)) {

    respond([
        'success' => false,
        'message' => 'Ошибка безопасности. Обновите страницу.'
    ], 403);

}

$message = trim(
    (string) ($data['message'] ?? '')
);

// Проверка длины сообщения

if (
    mb_strlen($message) < 10 ||
    mb_strlen($message) > 2000
) {

    respond([
        'success' => false,
        'message' => 'Сообщение должно содержать от 10 до 2000 символов.'
    ], 400);

}

try {

    // Получаем данные пользователя из SQL

    $stmt = $pdo->prepare(
        'SELECT id, name, email
         FROM users
         WHERE id = ?'
    );

    $stmt->execute([
        $_SESSION['user_id']
    ]);

    $user = $stmt->fetch();

    if (!$user) {

        respond([
            'success' => false,
            'message' => 'Пользователь не найден.'
        ], 401);

    }

    // Сохраняем сообщение

    $stmt = $pdo->prepare(
        'INSERT INTO feedback
         (user_id, name, email, message)
         VALUES (?, ?, ?, ?)'
    );

    $stmt->execute([
        $user['id'],
        $user['name'],
        $user['email'],
        $message
    ]);

    respond([
        'success' => true,
        'message' => 'Спасибо! Ваше сообщение отправлено.'
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    respond([
        'success' => false,
        'message' => 'Не удалось отправить сообщение.'
    ], 500);

}

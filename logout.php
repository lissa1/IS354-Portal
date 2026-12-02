
<?php

require_once __DIR__ . '/config/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);
    exit('Метод не разрешён.');

}

$token = (string) ($_POST['csrf_token'] ?? '');

if (!hash_equals($_SESSION['csrf_token'], $token)) {

    http_response_code(403);
    exit('Ошибка безопасности.');

}

$_SESSION = [];

if (ini_get('session.use_cookies')) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => 'Lax'
        ]
    );

}

session_destroy();

header('Location: /login.php');
exit;

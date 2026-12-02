
<?php

require_once __DIR__ . '/auth.php';

// Проверяем права администратора

if ($currentUser['role'] !== 'admin') {

    http_response_code(403);

    exit('Доступ запрещён. Требуются права администратора.');

}

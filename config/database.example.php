
<?php

// Пример подключения к локальной базе данных.
// Скопируйте этот файл в database.php
// и укажите собственные параметры подключения.

$host = 'localhost';
$port = 3306;
$dbname = 'student_portal';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);
    exit('Ошибка подключения к базе данных.');
}

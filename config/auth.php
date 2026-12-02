<?php

require_once __DIR__ . '/session.php';

header('Cache-Control: no-store');

if (empty($_SESSION['user_id'])) {

    header('Location: ' . APP_BASE_PATH . '/login.php');
    exit;

}

require_once __DIR__ . '/database.php';

$stmt = $pdo->prepare(
    'SELECT id, name, email, group_name,
            role, created_at
     FROM users
     WHERE id = ?
     LIMIT 1'
);

$stmt->execute([$_SESSION['user_id']]);

$currentUser = $stmt->fetch();

if (!$currentUser) {

    $_SESSION = [];

    session_destroy();

    header('Location: ' . APP_BASE_PATH . '/login.php');
    exit;

}

<?php

function checkRateLimit(
    PDO $pdo,
    string $scope,
    int $limit = 5,
    int $minutes = 15
): void {

    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $key = hash(
        'sha256',
        $scope . '|' . $ip
    );

    // Удаляем просроченные записи

    $pdo->exec(
        'DELETE FROM auth_attempts
         WHERE expires_at <= NOW()'
    );

    // Учитываем новую попытку

    $minutes = max(1, min(1440, $minutes));

    $stmt = $pdo->prepare(
        "INSERT INTO auth_attempts
            (attempt_key, attempts, expires_at)
         VALUES (
            ?, 1,
            DATE_ADD(NOW(), INTERVAL $minutes MINUTE)
         )
         ON DUPLICATE KEY UPDATE
            attempts = attempts + 1"
    );

    $stmt->execute([$key]);

    $stmt = $pdo->prepare(
        'SELECT attempts FROM auth_attempts
         WHERE attempt_key = ?'
    );

    $stmt->execute([$key]);

    $attempts = (int) $stmt->fetchColumn();

    if ($attempts > $limit) {

        http_response_code(429);

        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: no-store');

        exit(
            'Слишком много попыток. ' .
            'Попробуйте позже.'
        );

    }

}

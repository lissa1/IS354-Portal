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

// Проверяем авторизацию

if (empty($_SESSION['user_id'])) {

    respond([
        'success' => false,
        'message' => 'Необходимо войти в аккаунт.'
    ], 401);

}

$userId = (int) $_SESSION['user_id'];

$method = $_SERVER['REQUEST_METHOD'];

try {

    // =====================================
    // ПОЛУЧЕНИЕ ЗАДАНИЙ
    // =====================================

    if ($method === 'GET') {

        $stmt = $pdo->prepare(
            'SELECT
                d.id,
                d.title,
                d.description,
                d.due_date AS date,
                d.priority,
                d.completed,
                COALESCE(
                    s.name,
                    d.custom_subject,
                    "Без дисциплины"
                ) AS subject
             FROM deadlines d
             LEFT JOIN subjects s
                ON d.subject_id = s.id
             WHERE d.user_id = ?
             ORDER BY d.completed, d.due_date'
        );

        $stmt->execute([$userId]);

        $items = $stmt->fetchAll();

        foreach ($items as &$item) {

            $item['id'] = (string) $item['id'];

            $item['completed'] =
                (bool) $item['completed'];

        }

        unset($item);

        respond([
            'success' => true,
            'items' => $items,
            'csrf_token' => $_SESSION['csrf_token']
        ]);
    }

    // Проверяем метод запроса

    if ($method !== 'POST') {

        respond([
            'success' => false,
            'message' => 'Метод не поддерживается.'
        ], 405);

    }

    // Получаем JSON из JavaScript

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

    // Защита от CSRF

    $token = (string) (
        $data['csrf_token'] ?? ''
    );

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $token
    )) {

        respond([
            'success' => false,
            'message' => 'Ошибка безопасности.'
        ], 403);

    }

    $action = $data['action'] ?? '';

    $id = (int) ($data['id'] ?? 0);

    // =====================================
    // УДАЛЕНИЕ ЗАДАНИЯ
    // =====================================

    if ($action === 'delete') {

        $stmt = $pdo->prepare(
            'DELETE FROM deadlines
             WHERE id = ? AND user_id = ?'
        );

        $stmt->execute([$id, $userId]);

        respond(['success' => true]);

    }

    // =====================================
    // ОЧИСТКА ЛИЧНОГО СПИСКА
    // =====================================

    if ($action === 'clear') {

        $stmt = $pdo->prepare(
            'DELETE FROM deadlines
             WHERE user_id = ?'
        );

        $stmt->execute([$userId]);

        respond(['success' => true]);

    }

    // =====================================
    // ОТМЕТКА О ВЫПОЛНЕНИИ
    // =====================================

    if ($action === 'toggle') {

        $completed = !empty($data['completed'])
            ? 1 : 0;

        $stmt = $pdo->prepare(
            'UPDATE deadlines
             SET completed = ?
             WHERE id = ? AND user_id = ?'
        );

        $stmt->execute([
            $completed,
            $id,
            $userId
        ]);

        respond(['success' => true]);

    }

    // =====================================
    // СОЗДАНИЕ И РЕДАКТИРОВАНИЕ
    // =====================================

    if (
        $action !== 'create' &&
        $action !== 'update'
    ) {

        respond([
            'success' => false,
            'message' => 'Неизвестное действие.'
        ], 400);

    }

    $title = trim((string) ($data['title'] ?? ''));

    $date = (string) ($data['date'] ?? '');

    $subject = trim(
        (string) ($data['subject'] ?? '')
    );

    $description = trim(
        (string) ($data['description'] ?? '')
    );

    $priority = $data['priority'] ?? 'medium';

    $validDate = DateTime::createFromFormat(
        '!Y-m-d',
        $date
    );

    // Серверная проверка данных

    if (
        mb_strlen($title) < 2 ||
        mb_strlen($title) > 255 ||
        mb_strlen($subject) < 2 ||
        mb_strlen($subject) > 255 ||
        mb_strlen($description) > 2000 ||
        !$validDate ||
        $validDate->format('Y-m-d') !== $date ||
        !in_array(
            $priority,
            ['low', 'medium', 'high'],
            true
        )
    ) {

        respond([
            'success' => false,
            'message' => 'Проверьте введённые данные.'
        ], 400);

    }

    // Находим дисциплину в SQL

    $stmt = $pdo->prepare(
        'SELECT id FROM subjects
         WHERE name = ? LIMIT 1'
    );

    $stmt->execute([$subject]);

    $subjectId = $stmt->fetchColumn();

    $customSubject = null;

    if (!$subjectId) {

        $subjectId = null;

        $customSubject = $subject;

    }

    // Добавляем новое задание

    if ($action === 'create') {

        $stmt = $pdo->prepare(
            'INSERT INTO deadlines (
                user_id,
                subject_id,
                custom_subject,
                title,
                description,
                due_date,
                priority
            ) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $userId,
            $subjectId,
            $customSubject,
            $title,
            $description,
            $date,
            $priority
        ]);

    } else {

        // Редактируем существующее

        $stmt = $pdo->prepare(
            'UPDATE deadlines
             SET subject_id = ?,
                 custom_subject = ?,
                 title = ?,
                 description = ?,
                 due_date = ?,
                 priority = ?
             WHERE id = ? AND user_id = ?'
        );

        $stmt->execute([
            $subjectId,
            $customSubject,
            $title,
            $description,
            $date,
            $priority,
            $id,
            $userId
        ]);

    }

    respond(['success' => true]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    respond([
        'success' => false,
        'message' => 'Ошибка сервера.'
    ], 500);

}

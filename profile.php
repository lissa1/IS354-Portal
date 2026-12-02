
<?php

require_once __DIR__ . '/config/auth.php';

$error = '';

$name = $currentUser['name'];
$email = $currentUser['email'];

function h($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_token'], $token)) {

        $error = 'Ошибка безопасности. Обновите страницу.';

    } elseif (
        mb_strlen($name) < 2 ||
        mb_strlen($name) > 150
    ) {

        $error = 'Введите корректное имя и фамилию.';

    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 255
    ) {

        $error = 'Введите корректный email.';

    } else {

        $stmt = $pdo->prepare(
            'SELECT password_hash FROM users WHERE id = ?'
        );

        $stmt->execute([$currentUser['id']]);

        $hash = $stmt->fetchColumn();

        if (!$hash || !password_verify($password, $hash)) {

            $error = 'Неверный текущий пароль.';

        } else {

            try {

                $stmt = $pdo->prepare(
                    'UPDATE users
                     SET name = ?, email = ?
                     WHERE id = ?'
                );

                $stmt->execute([
                    $name,
                    $email,
                    $currentUser['id']
                ]);

                header('Location: cabinet.php');
                exit;

            } catch (PDOException $e) {

                if ($e->getCode() === '23000') {

                    $error = 'Этот email уже используется.';

                } else {

                    error_log($e->getMessage());

                    $error = 'Не удалось сохранить изменения.';

                }
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="ru">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>И354Б — Редактирование профиля</title>

    <link rel="stylesheet"
          href="css/bootstrap.min.css">

    <link rel="stylesheet"
          href="css/style.css">

</head>

<body class="auth-page">

    <main class="auth-container">

        <a href="index.html" class="auth-brand">

            <img src="assets/logo.png"
                 alt="БГТУ ВОЕНМЕХ">

            <strong>И354Б</strong>

        </a>

        <div class="auth-card">

            <h1>Редактирование профиля</h1>

            <p class="auth-subtitle">
                Изменение персональных данных
            </p>

            <?php if ($error): ?>

                <div class="alert alert-danger">
                    <?= h($error) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= h($_SESSION['csrf_token']) ?>">

                <div class="mb-3">

                    <label class="form-label"
                           for="name">
                        Имя и фамилия
                    </label>

                    <input class="form-control"
                           id="name"
                           name="name"
                           type="text"
                           value="<?= h($name) ?>"
                           maxlength="150"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label"
                           for="email">
                        Электронная почта
                    </label>

                    <input class="form-control"
                           id="email"
                           name="email"
                           type="email"
                           value="<?= h($email) ?>"
                           maxlength="255"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label"
                           for="group">
                        Учебная группа
                    </label>

                    <input class="form-control"
                           id="group"
                           value="<?= h($currentUser['group_name']) ?>"
                           readonly>

                </div>

                <div class="mb-4">

                    <label class="form-label"
                           for="password">
                        Текущий пароль
                    </label>

                    <input class="form-control"
                           id="password"
                           name="password"
                           type="password"
                           autocomplete="current-password"
                           required>

                    <div class="form-text">
                        Подтвердите изменения своим паролем.
                    </div>

                </div>

                <button class="btn btn-primary w-100"
                        type="submit">

                    Сохранить изменения

                </button>

                <a href="cabinet.php"
                   class="btn btn-outline-secondary w-100 mt-2">

                    Отмена

                </a>

            </form>

        </div>

        <a href="cabinet.php" class="auth-back">
            ← Вернуться в личный кабинет
        </a>

    </main>

</body>
</html>

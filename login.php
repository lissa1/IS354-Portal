<?php

require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/rate_limit.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: cabinet.php');
    exit;
}

$error = '';
$email = '';

$registered =
    ($_GET['registered'] ?? '') === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
checkRateLimit($pdo, 'login', 5, 15);
    $email = trim((string) ($_POST['email'] ?? ''));

    $password = (string) ($_POST['password'] ?? '');

    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_token'], $token)) {

        $error = 'Ошибка безопасности. Обновите страницу.';

    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 255 ||
        $password === '' ||
        strlen($password) > 72
    ) {

        $error = 'Введите корректный email и пароль.';

    } else {

        $stmt = $pdo->prepare(
            'SELECT id, name, email, password_hash,
                    group_name, role
             FROM users
             WHERE email = ?
             LIMIT 1'
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch();

        if (
            $user &&
            password_verify(
                $password,
                $user['password_hash']
            )
        ) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = (int) $user['id'];

            $_SESSION['csrf_token'] =
                bin2hex(random_bytes(32));

            header('Location: cabinet.php');
            exit;

        } else {

            $error = 'Неверный email или пароль.';

        }
    }
}

function h($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>
<!DOCTYPE html>
<html lang="ru">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>И354Б — Вход в аккаунт</title>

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

            <h1>Вход в аккаунт</h1>

            <p class="auth-subtitle">
                Войдите в свой личный кабинет
            </p>

            <?php if ($registered): ?>

                <div class="alert alert-success">
                    Регистрация успешно завершена!
                    Теперь вы можете войти.
                </div>

            <?php endif; ?>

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
                           for="email">
                        Электронная почта
                    </label>

                    <input class="form-control"
                           id="email"
                           name="email"
                           type="email"
                           value="<?= h($email) ?>"
                           placeholder="example@mail.ru"
                           autocomplete="email"
                           required>

                </div>

                <div class="mb-4">

                    <label class="form-label"
                           for="password">
                        Пароль
                    </label>

                    <input class="form-control"
                           id="password"
                           name="password"
                           type="password"
                           autocomplete="current-password"
                           required>

                </div>

                <button class="btn btn-primary w-100"
                        type="submit">
                    Войти
                </button>

            </form>

            <div class="auth-bottom">

                Нет аккаунта?

                <a href="register.php">
                    Зарегистрироваться
                </a>

            </div>

        </div>

        <a href="index.html" class="auth-back">
            ← Вернуться на главную
        </a>

    </main>

</body>
</html>

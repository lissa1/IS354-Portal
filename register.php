
<?php

require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/invite.php';
require_once __DIR__ . '/config/rate_limit.php';
$error = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

checkRateLimit($pdo, 'register', 5, 15);

$inviteCode = trim(
    (string) ($_POST['invite_code'] ?? '')
);

if (
    GROUP_INVITE_CODE === 'ЗАМЕНИТЬ_НА_СВОЙ_КОД' ||
    !hash_equals(GROUP_INVITE_CODE, $inviteCode)
) {

    http_response_code(403);

    exit(
        'Неверный пригласительный код. ' .
        'Вернитесь на страницу регистрации.'
    );

}

    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm'] ?? '');

    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_token'], $token)) {

        $error = 'Ошибка безопасности. Обновите страницу.';

    } elseif (mb_strlen($name) < 2 ||
              mb_strlen($name) > 150) {

        $error = 'Введите корректное имя и фамилию.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)
              || strlen($email) > 255) {

        $error = 'Введите корректный email.';

    } elseif (strlen($password) < 8 ||
              strlen($password) > 72) {

        $error = 'Пароль должен содержать от 8 до 72 байт.';

    } elseif ($password !== $confirm) {

        $error = 'Пароли не совпадают.';

    } else {

        try {

            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $pdo->prepare(
                'INSERT INTO users
                (name, email, password_hash, group_name)
                VALUES (?, ?, ?, ?)'
            );

            $stmt->execute([
                $name,
                $email,
                $hash,
                'И354Б'
            ]);

            header('Location: login.php?registered=1');
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {

                $error = 'Этот email уже зарегистрирован.';

            } else {

                error_log($e->getMessage());

                $error = 'Не удалось создать аккаунт.';

            }
        }
    }
}

function h($value) {
    return htmlspecialchars(
        $value,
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

    <title>И354Б — Регистрация</title>

    <link rel="stylesheet"
          href="css/bootstrap.min.css">

    <link rel="stylesheet"
          href="css/style.css">

</head>

<body class="auth-page">

    <main class="auth-container">

        <a href="index.html"
           class="auth-brand">

            <img src="assets/logo.png"
                 alt="БГТУ ВОЕНМЕХ">

            <strong>И354Б</strong>

        </a>

        <div class="auth-card">

            <h1>Создать аккаунт</h1>

            <p class="auth-subtitle">
                Присоединяйтесь к учебному порталу
            </p>

            <?php if ($error): ?>

                <div class="alert alert-danger">
                    <?= h($error) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

<div class="mb-3">

    <label for="invite_code" class="form-label">
        Пригласительный код группы
    </label>

    <input type="password"
           class="form-control"
           id="invite_code"
           name="invite_code"
           placeholder="Введите код приглашения"
           maxlength="128"
           autocomplete="off"
           required>

    <div class="form-text">
        Получите код у администратора группы И354Б.
    </div>

</div>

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
                           placeholder="Иван Иванов"
                           autocomplete="name"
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
                           placeholder="example@mail.ru"
                           autocomplete="email"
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
                           value="И354Б"
                           readonly>

                </div>

                <div class="mb-3">

                    <label class="form-label"
                           for="password">
                        Пароль
                    </label>

                    <input class="form-control"
                           id="password"
                           name="password"
                           type="password"
                           autocomplete="new-password"
                           minlength="8"
                           maxlength="72"
                           required>

                    <div class="form-text">
                        Не менее 8 символов.
                    </div>

                </div>

                <div class="mb-4">

                    <label class="form-label"
                           for="confirm">
                        Повторите пароль
                    </label>

                    <input class="form-control"
                           id="confirm"
                           name="confirm"
                           type="password"
                           autocomplete="new-password"
                           required>

                </div>

                <button class="btn btn-primary w-100"
                        type="submit">

                    Зарегистрироваться

                </button>

            </form>

            <div class="auth-bottom">

                Уже есть аккаунт?

                <a href="login.php">Войти</a>

            </div>

        </div>

        <a class="auth-back"
           href="index.html">

            ← Вернуться на главную

        </a>

    </main>

</body>
</html>

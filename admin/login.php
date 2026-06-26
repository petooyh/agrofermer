<?php
// admin/login.php
// Авторизация администратора. Пароль хранится в БД как bcrypt-хеш.

session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

// если уже залогинен — сразу в админку
if (!empty($_SESSION['admin_id'])) {
    header('Location: requests.php');
    exit;
}

$error = '';

// простая защита от перебора пароля: не более 5 попыток в течение 5 минут
if (empty($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['login_attempts_start'] = time();
}

if (time() - $_SESSION['login_attempts_start'] > 300) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['login_attempts_start'] = time();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_check($_POST['csrf_token'] ?? '')) {
        $error = 'Сессия устарела, обновите страницу и попробуйте снова.';
    } elseif ($_SESSION['login_attempts'] >= 5) {
        $error = 'Слишком много попыток входа. Подождите 5 минут.';
    } else {
        $login    = trim($_POST['login'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        try {
            $pdo = getPDO();
            // подготовленный запрос — без склейки строк, без риска SQL-инъекций
            $stmt = $pdo->prepare('SELECT id, login, password_hash FROM admins WHERE login = :login LIMIT 1');
            $stmt->execute([':login' => $login]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_login'] = $admin['login'];
                $_SESSION['login_attempts'] = 0;
                header('Location: requests.php');
                exit;
            } else {
                $_SESSION['login_attempts']++;
                $error = 'Неверный логин или пароль.';
            }
        } catch (PDOException $e) {
            error_log('Ошибка при входе админа: ' . $e->getMessage());
            $error = 'Техническая ошибка, попробуйте позже.';
        }
    }
}

$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Вход в админ-панель — Агрофермер</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">

<main class="admin-login-wrap">
    <form class="admin-login-form" method="post" novalidate>
        <h1>Вход для сотрудников</h1>
        <p class="admin-sub">ООО «Агрофермер» — панель заявок</p>

        <?php if ($error): ?>
            <p class="admin-error"><?php echo safe($error); ?></p>
        <?php endif; ?>

        <input type="hidden" name="csrf_token" value="<?php echo safe($csrfToken); ?>">

        <div class="form-group">
            <label for="login">Логин</label>
            <input type="text" id="login" name="login" required autofocus autocomplete="username">
        </div>

        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">
        </div>

        <button type="submit" class="btn btn-primary admin-submit">Войти</button>

        <p class="admin-back"><a href="../index.php">&larr; Вернуться на сайт</a></p>
    </form>
</main>

</body>
</html>

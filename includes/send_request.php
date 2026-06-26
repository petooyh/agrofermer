<?php
// includes/send_request.php
// Принимает заявку с формы обратной связи и пишет её в БД.
// Возвращает JSON, потому что вызывается через fetch() со страницы SPA.

session_start();
header('Content-Type: application/json; charset=utf-8');

require_once 'config.php';
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не поддерживается']);
    exit;
}

// проверка CSRF-токена
$token = $_POST['csrf_token'] ?? '';
if (!csrf_check($token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Сессия устарела, обновите страницу']);
    exit;
}

$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$email   = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];

if ($name === '' || mb_strlen($name) < 2) {
    $errors[] = 'Укажите имя';
}
if (!valid_phone($phone)) {
    $errors[] = 'Укажите корректный номер телефона';
}
if (!valid_email($email)) {
    $errors[] = 'Некорректный e-mail';
}
if (mb_strlen($message) > 1000) {
    $errors[] = 'Сообщение слишком длинное (максимум 1000 символов)';
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => implode('. ', $errors)]);
    exit;
}

try {
    $pdo = getPDO();

    // подготовленный запрос с биндингом параметров — защита от SQL-инъекций
    $stmt = $pdo->prepare(
        'INSERT INTO requests (name, phone, email, message) VALUES (:name, :phone, :email, :message)'
    );

    $stmt->execute([
        ':name'    => $name,
        ':phone'   => $phone,
        ':email'   => $email,
        ':message' => $message,
    ]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    error_log('Ошибка записи заявки: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Не удалось сохранить заявку, попробуйте позже']);
}

<?php
// includes/functions.php
// Общие вспомогательные функции безопасности и валидации.

/**
 * Экранирует строку перед выводом в HTML, защита от XSS.
 */
function safe($value)
{
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

/**
 * Создаёт CSRF-токен и кладёт его в сессию, если ещё нет.
 */
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Проверяет CSRF-токен из формы.
 */
function csrf_check($token)
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Простая валидация телефона (российский формат, разные написания).
 */
function valid_phone($phone)
{
    $digits = preg_replace('/\D/', '', $phone);
    return strlen($digits) >= 10 && strlen($digits) <= 11;
}

/**
 * Валидация email, если он указан (поле необязательное).
 */
function valid_email($email)
{
    if ($email === '') {
        return true;
    }
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

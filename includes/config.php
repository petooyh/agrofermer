<?php
// includes/config.php
// Настройки подключения к базе данных.
// При выгрузке на хостинг практики поменять значения ниже.

define('DB_HOST', 'localhost');
define('DB_NAME', 'agrofermer');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function getPDO()
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // важно для защиты от SQL-инъекций
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // в продакшене ошибку в лог, а не на экран
            error_log('Ошибка подключения к БД: ' . $e->getMessage());
            http_response_code(500);
            die('Не удалось подключиться к базе данных. Попробуйте позже.');
        }
    }

    return $pdo;
}

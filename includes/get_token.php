<?php
// includes/get_token.php
// Отдаёт CSRF-токен текущей сессии, нужен форме на главной странице.

session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'functions.php';

echo json_encode(['token' => csrf_token()]);

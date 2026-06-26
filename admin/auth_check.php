<?php
// admin/auth_check.php
// Подключать первой строкой на каждой защищённой странице админки.

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

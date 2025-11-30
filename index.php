<?php
require_once './application/connect/connect.php';

// Если не авторизован - на страницу авторизации
if (!isset($_COOKIE['login'])) {
    header("Location: ./application/pages/authorization.php");
    exit;
}

// Если авторизован - направляем по роли
if (isset($_COOKIE['login'])) {
    if ($_COOKIE['isAdmin'] == 1) {
        header("Location: ./application/admin/admin_panel.php");
    } else {
        header("Location: ./application/user/user_profile.php");
    }
}
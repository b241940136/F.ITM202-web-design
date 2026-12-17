<?php
/*
 * 4-р хуудас: Системээс гарах
 *  $_SESSION - бүх session өгөгдлийг устгана
 *  $_COOKIE  - session cookie-г устгана. ?forget=1 бол "Намайг сана" cookie-г ч устгана ($_GET)
 */
require 'config.php';

$_SESSION = [];

// Session cookie-г устгах
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();

if (isset($_GET['forget'])) {
    setcookie('remember_user', '', time() - 3600, '/');
}

header('Location: login.php?msg=logged_out');
exit;

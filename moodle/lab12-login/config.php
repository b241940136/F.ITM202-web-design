<?php
/*
 * Бүх хуудсанд дуудагдах тохиргоо:
 *  - $_SESSION ашиглахын тулд session_start()
 *  - Өгөгдлийн сантай холбогдох
 *  - Нэвтрэлт шалгах туслах функцууд
 */
session_start();
date_default_timezone_set('Asia/Ulaanbaatar');

$conn = new mysqli('localhost', 'root', '', 'lab12_auth');
if ($conn->connect_error) {
    die('Өгөгдлийн сантай холбогдож чадсангүй: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
$conn->query("SET time_zone = '+08:00'");

function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Нэвтэрсэн эсэх
function is_logged_in()
{
    return isset($_SESSION['user']);
}

// Нэвтрээгүй бол нэвтрэх хуудас руу шилжүүлнэ.
// Нэвтэрсний дараа буцаж ирэхийн тулд одоогийн хуудсыг ?redirect= параметрт дамжуулна.
function require_login()
{
    if (!is_logged_in()) {
        $back = urlencode(basename($_SERVER['REQUEST_URI']));
        header('Location: login.php?msg=login_required&redirect=' . $back);
        exit;
    }
}

// Нэвтэрсэн хэрэглэгчийн мэдээлэл
function current_user()
{
    return $_SESSION['user'] ?? null;
}

// Зөвхөн энэ сайтын дотоод хуудас руу буцаахыг зөвшөөрнө
function safe_redirect($target)
{
    $allowed = ['index.php', 'profile.php'];
    $page = strtok((string) $target, '?');
    return in_array($page, $allowed, true) ? $target : 'index.php';
}

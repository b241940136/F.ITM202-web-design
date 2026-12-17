<?php
// Өгөгдлийн сантай холбогдох тохиргоо (XAMPP)
session_start();

require __DIR__ . '/includes/functions.php';

$conn = new mysqli('localhost', 'root', '', 'intro_site');

if ($conn->connect_error) {
    die('Өгөгдлийн сантай холбогдож чадсангүй: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');

// PHP болон MySQL-ийн цагийн бүсийг адил болгох
date_default_timezone_set('Asia/Ulaanbaatar');
$conn->query("SET time_zone = '+08:00'");

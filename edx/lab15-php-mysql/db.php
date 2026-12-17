<?php
// Өгөгдлийн сантай холбогдох (XAMPP-ийн анхны тохиргоо)
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'portfolio_db';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $ex) {
    die('Өгөгдлийн сантай холбогдож чадсангүй: ' . $ex->getMessage());
}

$categories = ['Frontend', 'Backend', 'Хэрэгсэл'];

function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

<?php
/*
 * 2-р хуудас: Нүүр (зөвхөн нэвтэрсэн хэрэглэгчид)
 *  $_SESSION - нэвтэрсэн хэрэглэгчийн мэдээлэл, энэ session-д үзсэн хуудасны тоо
 *  $_COOKIE  - сүүлд зочилсон огноо
 *  $_GET     - мэдэгдэл
 */
require 'config.php';
require_login();

$user = current_user();

// Session-д хуудас үзсэн тоог хадгалах
$_SESSION['page_views'] = ($_SESSION['page_views'] ?? 0) + 1;

// Cookie-д сүүлд зочилсон огноог хадгалах
$lastVisit = $_COOKIE['last_visit'] ?? null;
setcookie('last_visit', date('Y-m-d H:i:s'), time() + 60 * 60 * 24 * 30, '/');

$hour = (int) date('G');
$greeting = $hour < 12 ? 'Өглөөний мэнд' : ($hour < 18 ? 'Өдрийн мэнд' : 'Оройн мэнд');
?>
<!DOCTYPE html>
<html lang="mn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Нүүр | Лаб 12</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <?php require 'nav.php'; ?>

  <main class="container my-5">
    <?php if (($_GET['msg'] ?? '') === 'saved'): ?>
      <div class="alert alert-success">Мэдээлэл хадгалагдлаа.</div>
    <?php endif; ?>

    <div class="p-4 mb-4 bg-white rounded shadow-sm">
      <h1 class="h3"><?= $greeting ?>, <?= e($user['full_name']) ?>!</h1>
      <p class="text-muted mb-0">Та <strong><?= e($_SESSION['login_time']) ?></strong>-д нэвтэрсэн байна.</p>
    </div>

    <div class="row g-4">
      <div class="col-md-6">
        <div class="card h-100">
          <div class="card-header">Session мэдээлэл ($_SESSION)</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">Хэрэглэгчийн нэр: <strong><?= e($user['username']) ?></strong></li>
            <li class="list-group-item">Эрх: <strong><?= e($user['role']) ?></strong></li>
            <li class="list-group-item">Энэ session-д нүүр хуудсыг үзсэн: <strong><?= (int) $_SESSION['page_views'] ?></strong> удаа</li>
            <li class="list-group-item">Өмнөх нэвтрэлт: <strong><?= e($user['last_login'] ?? 'Анх удаа') ?></strong></li>
            <li class="list-group-item small text-muted">Session ID: <?= e(session_id()) ?></li>
          </ul>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card h-100">
          <div class="card-header">Cookie мэдээлэл ($_COOKIE)</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">Сүүлд зочилсон: <strong><?= e($lastVisit ?? 'Анх удаа') ?></strong></li>
            <li class="list-group-item">"Намайг сана": <strong><?= isset($_COOKIE['remember_user']) ? e($_COOKIE['remember_user']) : 'идэвхгүй' ?></strong></li>
          </ul>
        </div>
      </div>
    </div>

    <?php if ($user['role'] === 'admin'): ?>
      <div class="alert alert-info mt-4">Та админ эрхтэй тул бүх хэрэглэгчийн жагсаалтыг харах боломжтой.</div>
      <?php $users = $conn->query('SELECT username, full_name, role, last_login FROM users ORDER BY id')->fetch_all(MYSQLI_ASSOC); ?>
      <table class="table table-bordered bg-white">
        <thead class="table-light"><tr><th>Нэр</th><th>Овог нэр</th><th>Эрх</th><th>Сүүлд нэвтэрсэн</th></tr></thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr><td><?= e($u['username']) ?></td><td><?= e($u['full_name']) ?></td><td><?= e($u['role']) ?></td><td><?= e($u['last_login']) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </main>
</body>
</html>

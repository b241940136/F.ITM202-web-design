<?php
// Нэвтэрсэн хэрэглэгчийн цэс (index.php, profile.php-д ашиглана)
$user = current_user();
$current = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">Лаб 12</a>
    <ul class="navbar-nav me-auto">
      <li class="nav-item"><a class="nav-link <?= $current === 'index.php' ? 'active' : '' ?>" href="index.php">Нүүр</a></li>
      <li class="nav-item"><a class="nav-link <?= $current === 'profile.php' ? 'active' : '' ?>" href="profile.php">Миний мэдээлэл</a></li>
    </ul>
    <span class="navbar-text text-white me-3">👤 <?= e($user['full_name']) ?> (<?= e($user['role']) ?>)</span>
    <a href="logout.php" class="btn btn-light btn-sm">Гарах</a>
  </div>
</nav>

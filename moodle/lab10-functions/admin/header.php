<?php
// Админ хэсгийн дээд хэсэг. $pageTitle хувьсагч өмнө нь тодорхойлогдсон байна.
$current = basename($_SERVER['PHP_SELF']);
$menu = [
    'index.php'    => 'Хяналтын самбар',
    'profile.php'  => 'Хувийн мэдээлэл',
    'skills.php'   => 'Ур чадвар',
    'projects.php' => 'Төслүүд',
    'messages.php' => 'Зурвас',
];
$notice = flash();
?>
<!DOCTYPE html>
<html lang="mn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> | Админ</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="index.php">Танилцуулга сайт - Админ</a>
      <ul class="navbar-nav me-auto">
        <?php foreach ($menu as $file => $label): ?>
          <li class="nav-item">
            <a class="nav-link <?= $current === $file ? 'active' : '' ?>" href="<?= $file ?>"><?= $label ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
      <a href="../index.php" class="btn btn-outline-light btn-sm" target="_blank">Сайт харах</a>
    </div>
  </nav>
  <main class="container my-4">
    <h1 class="h3 mb-4"><?= e($pageTitle) ?></h1>
    <?php if ($notice): ?>
      <div class="alert alert-<?= e($notice['type']) ?>"><?= e($notice['message']) ?></div>
    <?php endif; ?>

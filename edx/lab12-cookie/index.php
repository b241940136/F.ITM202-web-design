<?php
/*
 * Лаб 12 - Cookie
 * 1. Хэрэглэгчийн нэрийг cookie-д хадгалах (30 хоног)
 * 2. Хуудсанд зочилсон тоог cookie-оор тоолох
 * 3. Сүүлд зочилсон огноог хадгалах
 * 4. Өнгөний загвар (theme) сонголтыг хадгалах
 * 5. Cookie устгах
 */

$days30 = time() + 60 * 60 * 24 * 30;

// --- Cookie устгах ---
if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    foreach (['username', 'visits', 'last_visit', 'theme'] as $name) {
        setcookie($name, '', time() - 3600);   // хугацааг өнгөрсөн болгож устгана
    }
    header('Location: index.php');
    exit;
}

// --- Нэр хадгалах (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['username'])) {
    $username = trim($_POST['username']);
    setcookie('username', $username, $days30);
    header('Location: index.php');
    exit;
}

// --- Theme сонгох (GET) ---
if (isset($_GET['theme']) && in_array($_GET['theme'], ['light', 'dark'], true)) {
    setcookie('theme', $_GET['theme'], $days30);
    header('Location: index.php');
    exit;
}

// --- Зочилсон тоо, сүүлд зочилсон огноо ---
$visits = isset($_COOKIE['visits']) ? (int) $_COOKIE['visits'] + 1 : 1;
$lastVisit = isset($_COOKIE['last_visit']) ? $_COOKIE['last_visit'] : null;
setcookie('visits', (string) $visits, $days30);
setcookie('last_visit', date('Y-m-d H:i:s'), $days30);

$username = isset($_COOKIE['username']) ? $_COOKIE['username'] : null;
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="mn" data-bs-theme="<?= e($theme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Лаб 12 - Cookie</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container my-5" style="max-width: 700px">
    <h1 class="mb-4">Лаб 12 - Cookie</h1>

    <div class="card mb-4">
      <div class="card-body">
        <?php if ($username): ?>
          <h4>Тавтай морил, <?= e($username) ?>!</h4>
        <?php else: ?>
          <h4>Сайн байна уу, зочин!</h4>
          <form method="post" class="d-flex gap-2 mt-3">
            <input type="text" name="username" class="form-control" placeholder="Нэрээ оруулна уу" required>
            <button class="btn btn-primary text-nowrap">Санах</button>
          </form>
        <?php endif; ?>
      </div>
    </div>

    <table class="table table-bordered">
      <tr><th>Энэ хуудсанд зочилсон тоо</th><td><?= $visits ?></td></tr>
      <tr><th>Сүүлд зочилсон</th><td><?= $lastVisit ? e($lastVisit) : 'Анх удаа зочилж байна' ?></td></tr>
      <tr><th>Сонгосон загвар</th><td><?= e($theme) ?></td></tr>
    </table>

    <div class="d-flex gap-2 mb-4">
      <a href="?theme=light" class="btn btn-outline-secondary">Цайвар загвар</a>
      <a href="?theme=dark" class="btn btn-outline-secondary">Бараан загвар</a>
      <a href="?action=clear" class="btn btn-danger ms-auto">Cookie устгах</a>
    </div>

    <h5>$_COOKIE массивын агуулга</h5>
    <pre class="bg-body-tertiary p-3 rounded"><?= e(print_r($_COOKIE, true)) ?></pre>
  </div>
</body>
</html>

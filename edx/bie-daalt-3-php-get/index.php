<?php
/*
 * Бие даалт 3
 * GET method ашиглан 3 хуудасны агуулгыг нэг PHP файл дээр харуулах.
 * Жишээ: index.php?page=home, index.php?page=skills, index.php?page=contact
 */

// Хуудаснуудын жагсаалт (зөвхөн эдгээрийг зөвшөөрнө)
$pages = [
    'home'    => 'Нүүр',
    'skills'  => 'Ур чадвар',
    'contact' => 'Холбоо барих',
];

// GET-ээс хуудсын нэрийг авах, байхгүй эсвэл буруу бол 'home'
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
if (!array_key_exists($page, $pages)) {
    $page = 'home';
}

// Ур чадварын өгөгдөл
$skills = [
    ['name' => 'HTML / CSS', 'level' => 90],
    ['name' => 'Bootstrap', 'level' => 80],
    ['name' => 'JavaScript', 'level' => 65],
    ['name' => 'PHP', 'level' => 60],
    ['name' => 'Java', 'level' => 70],
];

// Ур чадварыг GET-ээр шүүх: index.php?page=skills&min=70
$min = isset($_GET['min']) ? (int) $_GET['min'] : 0;

// Холбоо барих форм GET-ээр илгээгдсэн эсэх
$sent = $page === 'contact' && isset($_GET['name'], $_GET['message']) && trim($_GET['name']) !== '';

function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="mn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pages[$page]) ?> | Х.Дөлгөөн</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand fw-bold" href="?page=home">Х.Дөлгөөн</a>
      <ul class="navbar-nav ms-auto">
        <?php foreach ($pages as $key => $title): ?>
          <li class="nav-item">
            <a class="nav-link <?= $key === $page ? 'active fw-bold' : '' ?>" href="?page=<?= $key ?>"><?= e($title) ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </nav>

  <main class="container my-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">

      <?php if ($page === 'home'): ?>
        <!-- 1-р хуудас: Нүүр -->
        <div class="row align-items-center g-4">
          <div class="col-md-3 text-center">
            <img src="avatar.svg" alt="Х.Дөлгөөн" class="img-fluid rounded-circle" style="max-width: 180px">
          </div>
          <div class="col-md-9">
            <h1>Сайн байна уу, би Дөлгөөн</h1>
            <p class="lead">Эрдэнэт цогцолбор их сургуулийн Мэдээллийн технологийн ангийн оюутан.</p>
            <p>Энэ сайт нь <code>$_GET['page']</code> параметрээр 3 өөр агуулгыг нэг PHP файлаас харуулдаг.</p>
            <a href="?page=skills" class="btn btn-primary">Ур чадвар харах</a>
          </div>
        </div>

      <?php elseif ($page === 'skills'): ?>
        <!-- 2-р хуудас: Ур чадвар -->
        <h1 class="mb-3">Ур чадвар</h1>
        <form method="get" class="row g-2 align-items-center mb-4">
          <input type="hidden" name="page" value="skills">
          <div class="col-auto"><label for="min" class="col-form-label">Хамгийн бага түвшин:</label></div>
          <div class="col-auto">
            <select name="min" id="min" class="form-select">
              <?php foreach ([0, 60, 70, 80] as $value): ?>
                <option value="<?= $value ?>" <?= $min === $value ? 'selected' : '' ?>><?= $value ?>%</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-auto"><button class="btn btn-outline-primary">Шүүх</button></div>
        </form>

        <?php foreach ($skills as $skill): ?>
          <?php if ($skill['level'] < $min) continue; ?>
          <p class="mb-1 d-flex justify-content-between">
            <span><?= e($skill['name']) ?></span><span><?= $skill['level'] ?>%</span>
          </p>
          <div class="progress mb-3"><div class="progress-bar" style="width: <?= $skill['level'] ?>%"></div></div>
        <?php endforeach; ?>

      <?php else: ?>
        <!-- 3-р хуудас: Холбоо барих -->
        <h1 class="mb-3">Холбоо барих</h1>
        <?php if ($sent): ?>
          <div class="alert alert-success">
            Баярлалаа, <strong><?= e($_GET['name']) ?></strong>! Таны зурвас хүлээн авлаа:<br>
            <em>"<?= e($_GET['message']) ?>"</em>
          </div>
        <?php endif; ?>
        <form method="get" class="row g-3">
          <input type="hidden" name="page" value="contact">
          <div class="col-md-6">
            <label for="name" class="form-label">Нэр</label>
            <input type="text" class="form-control" id="name" name="name" required>
          </div>
          <div class="col-md-6">
            <label for="email" class="form-label">И-мэйл</label>
            <input type="email" class="form-control" id="email" name="email">
          </div>
          <div class="col-12">
            <label for="message" class="form-label">Зурвас</label>
            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
          </div>
          <div class="col-12"><button class="btn btn-primary">Илгээх (GET)</button></div>
        </form>
      <?php endif; ?>

      </div>
    </div>
    <p class="text-muted small mt-3">Одоогийн хуудас: <code>?page=<?= e($page) ?></code></p>
  </main>

  <footer class="bg-dark text-white-50 text-center py-3">
    &copy; <?= date('Y') ?> Х.Дөлгөөн | Бие даалт 3 - PHP GET
  </footer>
</body>
</html>

<?php
// Танилцуулга сайтын нүүр хуудас (Лаб 10 - функц ашигласан хувилбар)
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $message === '' || !is_valid_email($email)) {
        flash('danger', 'Нэр, зөв и-мэйл, зурвасаа бүрэн оруулна уу.');
    } else {
        $stmt = $conn->prepare('INSERT INTO messages (name, email, message) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $name, $email, $message);
        $stmt->execute();
        flash('success', 'Зурвас амжилттай илгээгдлээ. Баярлалаа!');
    }
    redirect('index.php#contact');
}

$profile = get_profile($conn);
$skills = get_all($conn, 'skills');
$projects = get_all($conn, 'projects');
$notice = flash();
?>
<!DOCTYPE html>
<html lang="mn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($profile['full_name']) ?> - Танилцуулга</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .hero { background: linear-gradient(135deg, #0f3f7a, #1a5fb4); }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="index.php"><?= e($profile['full_name']) ?></a>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#skills">Ур чадвар</a></li>
        <li class="nav-item"><a class="nav-link" href="#projects">Төслүүд</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Холбоо барих</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="admin/">Админ</a></li>
      </ul>
    </div>
  </nav>

  <header class="hero text-white py-5">
    <div class="container py-4">
      <h1 class="display-5 fw-bold"><?= e($profile['full_name']) ?></h1>
      <p class="lead mb-2"><?= e($profile['title']) ?></p>
      <p class="col-lg-8"><?= nl2br(e($profile['about'])) ?></p>
    </div>
  </header>

  <main class="container my-5">
    <section id="skills" class="mb-5">
      <h2 class="mb-4">Ур чадвар</h2>
      <div class="row">
        <?php foreach ($skills as $skill): ?>
          <?php $info = level_info($skill['level']); ?>
          <div class="col-md-6 mb-3">
            <div class="d-flex justify-content-between">
              <span><?= e($skill['name']) ?> <span class="badge <?= $info['class'] ?>"><?= $info['label'] ?></span></span>
              <span><?= (int) $skill['level'] ?>%</span>
            </div>
            <div class="progress"><div class="progress-bar <?= $info['class'] ?>" style="width: <?= (int) $skill['level'] ?>%"></div></div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="projects" class="mb-5">
      <h2 class="mb-4">Төслүүд</h2>
      <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($projects as $project): ?>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title"><?= e($project['title']) ?></h5>
                <p class="card-text text-muted"><?= e(excerpt($project['description'], 120)) ?></p>
              </div>
              <div class="card-footer bg-white d-flex justify-content-between">
                <small class="text-muted"><?= (int) $project['year'] ?></small>
                <?php if ($project['link']): ?>
                  <a href="<?= e($project['link']) ?>" target="_blank">Үзэх</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="contact" class="row g-5">
      <div class="col-md-5">
        <h2 class="mb-4">Холбоо барих</h2>
        <p><strong>И-мэйл:</strong> <?= e($profile['email']) ?></p>
        <p><strong>Утас:</strong> <?= e($profile['phone']) ?></p>
        <p><strong>Хаяг:</strong> <?= e($profile['address']) ?></p>
        <p><strong>GitHub:</strong> <a href="<?= e($profile['github']) ?>" target="_blank"><?= e($profile['github']) ?></a></p>
      </div>
      <div class="col-md-7">
        <?php if ($notice): ?>
          <div class="alert alert-<?= e($notice['type']) ?>"><?= e($notice['message']) ?></div>
        <?php endif; ?>
        <form method="post">
          <div class="mb-3"><input type="text" name="name" class="form-control" placeholder="Нэр" required></div>
          <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="И-мэйл" required></div>
          <div class="mb-3"><textarea name="message" rows="4" class="form-control" placeholder="Зурвас" required></textarea></div>
          <button class="btn btn-primary">Илгээх</button>
        </form>
      </div>
    </section>
  </main>

  <footer class="bg-dark text-white-50 text-center py-3 mt-5">
    &copy; <?= date('Y') ?> <?= e($profile['full_name']) ?>
  </footer>
</body>
</html>

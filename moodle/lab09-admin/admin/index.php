<?php
require '../config.php';

$pageTitle = 'Хяналтын самбар';

$skillCount = $conn->query('SELECT COUNT(*) AS c FROM skills')->fetch_assoc()['c'];
$projectCount = $conn->query('SELECT COUNT(*) AS c FROM projects')->fetch_assoc()['c'];
$messageCount = $conn->query('SELECT COUNT(*) AS c FROM messages')->fetch_assoc()['c'];
$latest = $conn->query('SELECT * FROM messages ORDER BY created_at DESC, id DESC LIMIT 5')->fetch_all(MYSQLI_ASSOC);

require 'header.php';
?>
<div class="row g-4 mb-4">
  <div class="col-md-4">
    <div class="card text-bg-primary">
      <div class="card-body">
        <h5 class="card-title">Ур чадвар</h5>
        <p class="display-6 mb-0"><?= $skillCount ?></p>
        <a href="skills.php" class="stretched-link"></a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-bg-success">
      <div class="card-body">
        <h5 class="card-title">Төсөл</h5>
        <p class="display-6 mb-0"><?= $projectCount ?></p>
        <a href="projects.php" class="stretched-link"></a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-bg-warning">
      <div class="card-body">
        <h5 class="card-title">Зурвас</h5>
        <p class="display-6 mb-0"><?= $messageCount ?></p>
        <a href="messages.php" class="stretched-link"></a>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">Сүүлийн зурвасууд</div>
  <ul class="list-group list-group-flush">
    <?php if (!$latest): ?>
      <li class="list-group-item text-muted">Зурвас алга.</li>
    <?php endif; ?>
    <?php foreach ($latest as $m): ?>
      <li class="list-group-item">
        <strong><?= htmlspecialchars($m['name']) ?></strong>
        <small class="text-muted">(<?= htmlspecialchars($m['email']) ?>, <?= $m['created_at'] ?>)</small><br>
        <?= htmlspecialchars($m['message']) ?>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
<?php require 'footer.php'; ?>

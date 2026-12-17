<?php
require '../config.php';

$pageTitle = 'Хяналтын самбар';

$cards = [
    ['label' => 'Ур чадвар', 'count' => count_rows($conn, 'skills'),   'link' => 'skills.php',   'color' => 'primary'],
    ['label' => 'Төсөл',     'count' => count_rows($conn, 'projects'), 'link' => 'projects.php', 'color' => 'success'],
    ['label' => 'Зурвас',    'count' => count_rows($conn, 'messages'), 'link' => 'messages.php', 'color' => 'warning'],
];
$latest = array_slice(get_all($conn, 'messages'), 0, 5);

require 'header.php';
?>
<div class="row g-4 mb-4">
  <?php foreach ($cards as $card): ?>
    <div class="col-md-4">
      <div class="card text-bg-<?= $card['color'] ?>">
        <div class="card-body">
          <h5 class="card-title"><?= e($card['label']) ?></h5>
          <p class="display-6 mb-0"><?= $card['count'] ?></p>
          <a href="<?= $card['link'] ?>" class="stretched-link"></a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="card">
  <div class="card-header">Сүүлийн зурвасууд</div>
  <ul class="list-group list-group-flush">
    <?php if (!$latest): ?>
      <li class="list-group-item text-muted">Зурвас алга.</li>
    <?php endif; ?>
    <?php foreach ($latest as $m): ?>
      <li class="list-group-item">
        <strong><?= e($m['name']) ?></strong>
        <small class="text-muted">(<?= e($m['email']) ?>, <?= time_ago($m['created_at']) ?>)</small><br>
        <?= e(excerpt($m['message'], 100)) ?>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
<?php require 'footer.php'; ?>

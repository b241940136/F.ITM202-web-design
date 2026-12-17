<?php
// add.php болон edit.php-д хамтдаа ашиглах форм
// $skill, $errors, $title хувьсагчид өмнө нь тодорхойлогдсон байна.
?>
<!DOCTYPE html>
<html lang="mn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?> | Лаб 15</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container my-5" style="max-width: 640px">
    <h1 class="h3 mb-4"><?= e($title) ?></h1>

    <?php if ($errors): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" class="card card-body shadow-sm">
      <div class="mb-3">
        <label class="form-label">Нэр</label>
        <input type="text" name="name" class="form-control" value="<?= e($skill['name']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Ангилал</label>
        <select name="category" class="form-select">
          <?php foreach ($categories as $c): ?>
            <option <?= $c === $skill['category'] ? 'selected' : '' ?>><?= e($c) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="row">
        <div class="col-6 mb-3">
          <label class="form-label">Түвшин (0-100)</label>
          <input type="number" name="level" min="0" max="100" class="form-control" value="<?= e($skill['level']) ?>" required>
        </div>
        <div class="col-6 mb-3">
          <label class="form-label">Туршлага (жил)</label>
          <input type="number" name="years" min="0" max="50" step="0.5" class="form-control" value="<?= e($skill['years']) ?>">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Тайлбар</label>
        <textarea name="description" rows="3" class="form-control"><?= e($skill['description']) ?></textarea>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-primary">Хадгалах</button>
        <a href="index.php" class="btn btn-outline-secondary">Буцах</a>
      </div>
    </form>
  </div>
</body>
</html>

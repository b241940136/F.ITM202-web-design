<?php
require 'db.php';

// Хайлт, шүүлт (GET)
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

$sql = 'SELECT * FROM skills WHERE 1=1';
$types = '';
$params = [];

if ($q !== '') {
    $sql .= ' AND (name LIKE ? OR description LIKE ?)';
    $types .= 'ss';
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if (in_array($category, $categories, true)) {
    $sql .= ' AND category = ?';
    $types .= 's';
    $params[] = $category;
}
$sql .= ' ORDER BY level DESC, name';

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$skills = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
$messages = [
    'added'   => 'Шинэ ур чадвар нэмэгдлээ.',
    'updated' => 'Мэдээлэл шинэчлэгдлээ.',
    'deleted' => 'Устгагдлаа.',
];
?>
<!DOCTYPE html>
<html lang="mn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Лаб 15 - PHP MySQL | Ур чадвар</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h3 mb-0">Ур чадварын жагсаалт</h1>
      <a href="add.php" class="btn btn-success">+ Шинэ нэмэх</a>
    </div>

    <?php if (isset($messages[$msg])): ?>
      <div class="alert alert-success"><?= $messages[$msg] ?></div>
    <?php endif; ?>

    <form class="row g-2 mb-3" method="get">
      <div class="col-md-6">
        <input type="text" name="q" class="form-control" placeholder="Нэр, тайлбараар хайх" value="<?= e($q) ?>">
      </div>
      <div class="col-md-3">
        <select name="category" class="form-select">
          <option value="">Бүх ангилал</option>
          <?php foreach ($categories as $c): ?>
            <option <?= $c === $category ? 'selected' : '' ?>><?= e($c) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary flex-fill">Хайх</button>
        <a href="index.php" class="btn btn-outline-secondary">Цэвэрлэх</a>
      </div>
    </form>

    <div class="table-responsive bg-white shadow-sm rounded">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-primary">
          <tr>
            <th>#</th>
            <th>Нэр</th>
            <th>Ангилал</th>
            <th style="width: 25%">Түвшин</th>
            <th>Жил</th>
            <th>Тайлбар</th>
            <th class="text-end">Үйлдэл</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$skills): ?>
            <tr><td colspan="7" class="text-center text-muted py-4">Илэрц олдсонгүй.</td></tr>
          <?php endif; ?>
          <?php foreach ($skills as $i => $s): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td class="fw-semibold"><?= e($s['name']) ?></td>
              <td><span class="badge bg-secondary"><?= e($s['category']) ?></span></td>
              <td>
                <div class="progress" style="height: 18px">
                  <div class="progress-bar" style="width: <?= (int) $s['level'] ?>%"><?= (int) $s['level'] ?>%</div>
                </div>
              </td>
              <td><?= e($s['years']) ?></td>
              <td class="text-muted small"><?= e($s['description']) ?></td>
              <td class="text-end text-nowrap">
                <a href="edit.php?id=<?= (int) $s['id'] ?>" class="btn btn-sm btn-outline-primary">Засах</a>
                <form action="delete.php" method="post" class="d-inline" onsubmit="return confirm('Устгах уу?')">
                  <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                  <button class="btn btn-sm btn-outline-danger">Устгах</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="text-muted mt-2">Нийт: <?= count($skills) ?> мөр</p>
  </div>
</body>
</html>

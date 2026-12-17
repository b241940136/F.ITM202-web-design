<?php
require '../config.php';

$pageTitle = 'Ур чадвар';
$error = '';

// Устгах
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int) $_POST['id'];
    $stmt = $conn->prepare('DELETE FROM skills WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: skills.php?msg=deleted');
    exit;
}

// Нэмэх / засах
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $level = (int) ($_POST['level'] ?? 0);
    $sort = (int) ($_POST['sort_order'] ?? 0);

    if ($name === '' || $level < 0 || $level > 100) {
        $error = 'Нэр оруулж, түвшинг 0-100 хооронд өгнө үү.';
    } else {
        if ($id > 0) {
            $stmt = $conn->prepare('UPDATE skills SET name = ?, level = ?, sort_order = ? WHERE id = ?');
            $stmt->bind_param('siii', $name, $level, $sort, $id);
        } else {
            $stmt = $conn->prepare('INSERT INTO skills (name, level, sort_order) VALUES (?, ?, ?)');
            $stmt->bind_param('sii', $name, $level, $sort);
        }
        $stmt->execute();
        header('Location: skills.php?msg=saved');
        exit;
    }
}

// Засах гэж буй мөр
$edit = ['id' => 0, 'name' => '', 'level' => 50, 'sort_order' => 0];
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = $conn->prepare('SELECT * FROM skills WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row) {
        $edit = $row;
    }
}

$skills = $conn->query('SELECT * FROM skills ORDER BY sort_order, id')->fetch_all(MYSQLI_ASSOC);
$msg = $_GET['msg'] ?? '';

require 'header.php';
?>
<?php if ($msg === 'saved'): ?><div class="alert alert-success">Хадгалагдлаа.</div><?php endif; ?>
<?php if ($msg === 'deleted'): ?><div class="alert alert-warning">Устгагдлаа.</div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<div class="row g-4">
  <div class="col-lg-4">
    <form method="post" class="card card-body">
      <h5><?= $edit['id'] ? 'Засах' : 'Шинээр нэмэх' ?></h5>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
      <div class="mb-3">
        <label class="form-label">Нэр</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($edit['name']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Түвшин (%)</label>
        <input type="number" name="level" min="0" max="100" class="form-control" value="<?= (int) $edit['level'] ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Эрэмбэ</label>
        <input type="number" name="sort_order" class="form-control" value="<?= (int) $edit['sort_order'] ?>">
      </div>
      <button class="btn btn-primary">Хадгалах</button>
      <?php if ($edit['id']): ?><a href="skills.php" class="btn btn-link">Болих</a><?php endif; ?>
    </form>
  </div>

  <div class="col-lg-8">
    <table class="table table-bordered bg-white align-middle">
      <thead class="table-light">
        <tr><th>Эрэмбэ</th><th>Нэр</th><th>Түвшин</th><th class="text-end">Үйлдэл</th></tr>
      </thead>
      <tbody>
        <?php foreach ($skills as $s): ?>
          <tr>
            <td><?= (int) $s['sort_order'] ?></td>
            <td><?= htmlspecialchars($s['name']) ?></td>
            <td><?= (int) $s['level'] ?>%</td>
            <td class="text-end text-nowrap">
              <a href="?edit=<?= (int) $s['id'] ?>" class="btn btn-sm btn-outline-primary">Засах</a>
              <form method="post" class="d-inline" onsubmit="return confirm('Устгах уу?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                <button class="btn btn-sm btn-outline-danger">Устгах</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require 'footer.php'; ?>

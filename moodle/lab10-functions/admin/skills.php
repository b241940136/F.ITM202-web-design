<?php
require '../config.php';

$pageTitle = 'Ур чадвар';
$action = $_POST['action'] ?? '';

if ($action === 'delete') {
    delete_by_id($conn, 'skills', $_POST['id']);
    flash('warning', 'Устгагдлаа.');
    redirect('skills.php');
}

if ($action === 'save') {
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $level = (int) ($_POST['level'] ?? 0);
    $sort = (int) ($_POST['sort_order'] ?? 0);

    if ($name === '' || $level < 0 || $level > 100) {
        flash('danger', 'Нэр оруулж, түвшинг 0-100 хооронд өгнө үү.');
        redirect('skills.php' . ($id ? '?edit=' . $id : ''));
    }

    if ($id > 0) {
        $stmt = $conn->prepare('UPDATE skills SET name = ?, level = ?, sort_order = ? WHERE id = ?');
        $stmt->bind_param('siii', $name, $level, $sort, $id);
    } else {
        $stmt = $conn->prepare('INSERT INTO skills (name, level, sort_order) VALUES (?, ?, ?)');
        $stmt->bind_param('sii', $name, $level, $sort);
    }
    $stmt->execute();
    flash('success', 'Хадгалагдлаа.');
    redirect('skills.php');
}

$edit = isset($_GET['edit']) ? find_by_id($conn, 'skills', $_GET['edit']) : null;
$edit = $edit ?: ['id' => 0, 'name' => '', 'level' => 50, 'sort_order' => 0];
$skills = get_all($conn, 'skills');

require 'header.php';
?>
<div class="row g-4">
  <div class="col-lg-4">
    <form method="post" class="card card-body">
      <h5><?= $edit['id'] ? 'Засах' : 'Шинээр нэмэх' ?></h5>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
      <div class="mb-3">
        <label class="form-label">Нэр</label>
        <input type="text" name="name" class="form-control" value="<?= e($edit['name']) ?>" required>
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
          <?php $info = level_info($s['level']); ?>
          <tr>
            <td><?= (int) $s['sort_order'] ?></td>
            <td><?= e($s['name']) ?></td>
            <td><span class="badge <?= $info['class'] ?>"><?= (int) $s['level'] ?>% - <?= $info['label'] ?></span></td>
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

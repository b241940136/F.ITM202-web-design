<?php
require '../config.php';

$pageTitle = 'Төслүүд';
$error = '';

// Устгах
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int) $_POST['id'];
    $stmt = $conn->prepare('DELETE FROM projects WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: projects.php?msg=deleted');
    exit;
}

// Нэмэх / засах
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    $id = (int) ($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $link = trim($_POST['link'] ?? '');
    $year = (int) ($_POST['year'] ?? date('Y'));

    if ($title === '') {
        $error = 'Төслийн нэрийг оруулна уу.';
    } elseif ($link !== '' && !filter_var($link, FILTER_VALIDATE_URL)) {
        $error = 'Холбоос буруу байна.';
    } else {
        if ($id > 0) {
            $stmt = $conn->prepare('UPDATE projects SET title = ?, description = ?, link = ?, year = ? WHERE id = ?');
            $stmt->bind_param('sssii', $title, $description, $link, $year, $id);
        } else {
            $stmt = $conn->prepare('INSERT INTO projects (title, description, link, year) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('sssi', $title, $description, $link, $year);
        }
        $stmt->execute();
        header('Location: projects.php?msg=saved');
        exit;
    }
}

$edit = ['id' => 0, 'title' => '', 'description' => '', 'link' => '', 'year' => date('Y')];
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = $conn->prepare('SELECT * FROM projects WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row) {
        $edit = $row;
    }
}

$projects = $conn->query('SELECT * FROM projects ORDER BY year DESC, id DESC')->fetch_all(MYSQLI_ASSOC);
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
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($edit['title']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Тайлбар</label>
        <textarea name="description" rows="3" class="form-control"><?= htmlspecialchars($edit['description']) ?></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Холбоос</label>
        <input type="url" name="link" class="form-control" value="<?= htmlspecialchars($edit['link']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Он</label>
        <input type="number" name="year" class="form-control" value="<?= (int) $edit['year'] ?>">
      </div>
      <button class="btn btn-primary">Хадгалах</button>
      <?php if ($edit['id']): ?><a href="projects.php" class="btn btn-link">Болих</a><?php endif; ?>
    </form>
  </div>

  <div class="col-lg-8">
    <table class="table table-bordered bg-white align-middle">
      <thead class="table-light">
        <tr><th>Он</th><th>Нэр</th><th>Тайлбар</th><th class="text-end">Үйлдэл</th></tr>
      </thead>
      <tbody>
        <?php foreach ($projects as $p): ?>
          <tr>
            <td><?= (int) $p['year'] ?></td>
            <td><?= htmlspecialchars($p['title']) ?></td>
            <td class="small text-muted"><?= htmlspecialchars($p['description']) ?></td>
            <td class="text-end text-nowrap">
              <a href="?edit=<?= (int) $p['id'] ?>" class="btn btn-sm btn-outline-primary">Засах</a>
              <form method="post" class="d-inline" onsubmit="return confirm('Устгах уу?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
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

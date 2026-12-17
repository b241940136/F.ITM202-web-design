<?php
require '../config.php';

$pageTitle = 'Ирсэн зурвас';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int) $_POST['id'];
    $stmt = $conn->prepare('DELETE FROM messages WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: messages.php');
    exit;
}

$messages = $conn->query('SELECT * FROM messages ORDER BY created_at DESC, id DESC')->fetch_all(MYSQLI_ASSOC);

require 'header.php';
?>
<table class="table table-bordered bg-white align-middle">
  <thead class="table-light">
    <tr><th>Огноо</th><th>Нэр</th><th>И-мэйл</th><th>Зурвас</th><th></th></tr>
  </thead>
  <tbody>
    <?php if (!$messages): ?>
      <tr><td colspan="5" class="text-center text-muted">Зурвас алга.</td></tr>
    <?php endif; ?>
    <?php foreach ($messages as $m): ?>
      <tr>
        <td class="text-nowrap small"><?= $m['created_at'] ?></td>
        <td><?= htmlspecialchars($m['name']) ?></td>
        <td><a href="mailto:<?= htmlspecialchars($m['email']) ?>"><?= htmlspecialchars($m['email']) ?></a></td>
        <td><?= nl2br(htmlspecialchars($m['message'])) ?></td>
        <td>
          <form method="post" onsubmit="return confirm('Устгах уу?')">
            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
            <button class="btn btn-sm btn-outline-danger">Устгах</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require 'footer.php'; ?>

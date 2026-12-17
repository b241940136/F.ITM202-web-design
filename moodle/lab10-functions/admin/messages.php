<?php
require '../config.php';

$pageTitle = 'Ирсэн зурвас';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    if (delete_by_id($conn, 'messages', $_POST['id'])) {
        flash('warning', 'Зурвас устгагдлаа.');
    }
    redirect('messages.php');
}

$messages = get_all($conn, 'messages');

require 'header.php';
?>
<table class="table table-bordered bg-white align-middle">
  <thead class="table-light">
    <tr><th>Хэзээ</th><th>Нэр</th><th>И-мэйл</th><th>Зурвас</th><th></th></tr>
  </thead>
  <tbody>
    <?php if (!$messages): ?>
      <tr><td colspan="5" class="text-center text-muted">Зурвас алга.</td></tr>
    <?php endif; ?>
    <?php foreach ($messages as $m): ?>
      <tr>
        <td class="text-nowrap small" title="<?= e($m['created_at']) ?>"><?= time_ago($m['created_at']) ?></td>
        <td><?= e($m['name']) ?></td>
        <td><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a></td>
        <td><?= nl2br(e($m['message'])) ?></td>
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

<?php
require '../config.php';

$pageTitle = 'Хувийн мэдээлэл засах';
$saved = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $about = trim($_POST['about'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $github = trim($_POST['github'] ?? '');

    if ($full_name === '' || $title === '') {
        $error = 'Нэр, албан тушаал/гарчгийг заавал бөглөнө.';
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'И-мэйл хаяг буруу байна.';
    } else {
        $stmt = $conn->prepare('UPDATE profile SET full_name = ?, title = ?, about = ?, email = ?, phone = ?, address = ?, github = ? WHERE id = 1');
        $stmt->bind_param('sssssss', $full_name, $title, $about, $email, $phone, $address, $github);
        $stmt->execute();
        $saved = true;
    }
}

$profile = $conn->query('SELECT * FROM profile WHERE id = 1')->fetch_assoc();

require 'header.php';
?>
<?php if ($saved): ?>
  <div class="alert alert-success">Хадгалагдлаа.</div>
<?php elseif ($error): ?>
  <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="post" class="card card-body" style="max-width: 760px">
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Овог нэр</label>
      <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($profile['full_name']) ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Гарчиг / мэргэжил</label>
      <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($profile['title']) ?>" required>
    </div>
    <div class="col-12">
      <label class="form-label">Миний тухай</label>
      <textarea name="about" rows="4" class="form-control"><?= htmlspecialchars($profile['about']) ?></textarea>
    </div>
    <div class="col-md-6">
      <label class="form-label">И-мэйл</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($profile['email']) ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">Утас</label>
      <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($profile['phone']) ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">Хаяг</label>
      <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($profile['address']) ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">GitHub</label>
      <input type="url" name="github" class="form-control" value="<?= htmlspecialchars($profile['github']) ?>">
    </div>
    <div class="col-12">
      <button class="btn btn-primary">Хадгалах</button>
    </div>
  </div>
</form>
<?php require 'footer.php'; ?>

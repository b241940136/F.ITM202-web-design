<?php
require '../config.php';

$pageTitle = 'Хувийн мэдээлэл засах';
$fields = ['full_name', 'title', 'about', 'email', 'phone', 'address', 'github'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [];
    foreach ($fields as $field) {
        $data[$field] = trim($_POST[$field] ?? '');
    }

    if ($data['full_name'] === '' || $data['title'] === '') {
        flash('danger', 'Нэр, гарчгийг заавал бөглөнө.');
    } elseif ($data['email'] !== '' && !is_valid_email($data['email'])) {
        flash('danger', 'И-мэйл хаяг буруу байна.');
    } else {
        $stmt = $conn->prepare('UPDATE profile SET full_name = ?, title = ?, about = ?, email = ?, phone = ?, address = ?, github = ? WHERE id = 1');
        $values = array_values($data);
        $stmt->bind_param('sssssss', ...$values);
        $stmt->execute();
        flash('success', 'Хадгалагдлаа.');
    }
    redirect('profile.php');
}

$profile = get_profile($conn);

require 'header.php';
?>
<form method="post" class="card card-body" style="max-width: 760px">
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Овог нэр</label>
      <input type="text" name="full_name" class="form-control" value="<?= e($profile['full_name']) ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Гарчиг / мэргэжил</label>
      <input type="text" name="title" class="form-control" value="<?= e($profile['title']) ?>" required>
    </div>
    <div class="col-12">
      <label class="form-label">Миний тухай</label>
      <textarea name="about" rows="4" class="form-control"><?= e($profile['about']) ?></textarea>
    </div>
    <div class="col-md-6">
      <label class="form-label">И-мэйл</label>
      <input type="email" name="email" class="form-control" value="<?= e($profile['email']) ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">Утас</label>
      <input type="text" name="phone" class="form-control" value="<?= e($profile['phone']) ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">Хаяг</label>
      <input type="text" name="address" class="form-control" value="<?= e($profile['address']) ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">GitHub</label>
      <input type="url" name="github" class="form-control" value="<?= e($profile['github']) ?>">
    </div>
    <div class="col-12">
      <button class="btn btn-primary">Хадгалах</button>
    </div>
  </div>
</form>
<?php require 'footer.php'; ?>

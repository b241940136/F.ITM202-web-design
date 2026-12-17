<?php
/*
 * 3-р хуудас: Миний мэдээлэл (зөвхөн нэвтэрсэн хэрэглэгчид)
 *  $_REQUEST - идэвхтэй таб (GET холбоос болон POST формоос аль алинаас нь ирнэ)
 *  $_POST    - мэдээлэл, нууц үг солих форм
 *  $_SESSION - нэвтэрсэн хэрэглэгчийн id, мэдээллийг шинэчлэх
 */
require 'config.php';
require_login();

$user = current_user();
$tab = $_REQUEST['tab'] ?? 'info';
if (!in_array($tab, ['info', 'password'], true)) {
    $tab = 'info';
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tab === 'info') {
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($fullName === '') {
            $error = 'Овог нэрээ оруулна уу.';
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'И-мэйл хаяг буруу байна.';
        } else {
            $stmt = $conn->prepare('UPDATE users SET full_name = ?, email = ? WHERE id = ?');
            $stmt->bind_param('ssi', $fullName, $email, $user['id']);
            $stmt->execute();

            // Session дахь мэдээллийг шинэчилнэ
            $_SESSION['user']['full_name'] = $fullName;
            $_SESSION['user']['email'] = $email;
            header('Location: index.php?msg=saved');
            exit;
        }
    } else {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $stmt = $conn->prepare('SELECT password FROM users WHERE id = ?');
        $stmt->bind_param('i', $user['id']);
        $stmt->execute();
        $hash = $stmt->get_result()->fetch_assoc()['password'];

        if (!password_verify($current, $hash)) {
            $error = 'Одоогийн нууц үг буруу байна.';
        } elseif (strlen($new) < 6) {
            $error = 'Шинэ нууц үг хамгийн багадаа 6 тэмдэгт байна.';
        } elseif ($new !== $confirm) {
            $error = 'Шинэ нууц үг таарахгүй байна.';
        } else {
            $newHash = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
            $stmt->bind_param('si', $newHash, $user['id']);
            $stmt->execute();
            $success = 'Нууц үг амжилттай солигдлоо.';
        }
    }
}

$user = current_user();
?>
<!DOCTYPE html>
<html lang="mn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Миний мэдээлэл | Лаб 12</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <?php require 'nav.php'; ?>

  <main class="container my-5" style="max-width: 640px">
    <h1 class="h3 mb-4">Миний мэдээлэл</h1>

    <ul class="nav nav-tabs mb-3">
      <li class="nav-item"><a class="nav-link <?= $tab === 'info' ? 'active' : '' ?>" href="?tab=info">Ерөнхий</a></li>
      <li class="nav-item"><a class="nav-link <?= $tab === 'password' ? 'active' : '' ?>" href="?tab=password">Нууц үг солих</a></li>
    </ul>

    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <?php if ($tab === 'info'): ?>
      <form method="post" class="card card-body">
        <input type="hidden" name="tab" value="info">
        <div class="mb-3">
          <label class="form-label">Хэрэглэгчийн нэр</label>
          <input type="text" class="form-control" value="<?= e($user['username']) ?>" disabled>
        </div>
        <div class="mb-3">
          <label class="form-label">Овог нэр</label>
          <input type="text" name="full_name" class="form-control" value="<?= e($user['full_name']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">И-мэйл</label>
          <input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>">
        </div>
        <button class="btn btn-primary">Хадгалах</button>
      </form>
    <?php else: ?>
      <form method="post" class="card card-body">
        <input type="hidden" name="tab" value="password">
        <div class="mb-3">
          <label class="form-label">Одоогийн нууц үг</label>
          <input type="password" name="current_password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Шинэ нууц үг</label>
          <input type="password" name="new_password" class="form-control" minlength="6" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Шинэ нууц үг давтах</label>
          <input type="password" name="confirm_password" class="form-control" minlength="6" required>
        </div>
        <button class="btn btn-primary">Солих</button>
      </form>
    <?php endif; ?>
  </main>
</body>
</html>

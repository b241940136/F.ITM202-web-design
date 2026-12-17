<?php
/*
 * 1-р хуудас: Нэвтрэх
 *  $_POST   - нэвтрэх формын өгөгдөл
 *  $_GET    - мэдэгдэл (msg), буцах хуудас (redirect)
 *  $_COOKIE - "Намайг сана" сонголтоор хадгалсан хэрэглэгчийн нэр
 *  $_SESSION - амжилттай нэвтэрсэн хэрэглэгчийн мэдээлэл
 */
require 'config.php';

$redirect = safe_redirect($_GET['redirect'] ?? 'index.php');

// Аль хэдийн нэвтэрсэн бол шууд нүүр хуудас руу
if (is_logged_in()) {
    header('Location: ' . $redirect);
    exit;
}

$error = '';
$username = $_COOKIE['remember_user'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if ($username === '' || $password === '') {
        $error = 'Хэрэглэгчийн нэр, нууц үгээ оруулна уу.';
    } else {
        $stmt = $conn->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            // Session fixation-оос хамгаалж шинэ session id үүсгэнэ
            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id'         => $user['id'],
                'username'   => $user['username'],
                'full_name'  => $user['full_name'],
                'email'      => $user['email'],
                'role'       => $user['role'],
                'last_login' => $user['last_login'],
            ];
            $_SESSION['login_time'] = date('Y-m-d H:i:s');
            $_SESSION['page_views'] = 0;

            $stmt = $conn->prepare('UPDATE users SET last_login = NOW() WHERE id = ?');
            $stmt->bind_param('i', $user['id']);
            $stmt->execute();

            // "Намайг сана" - хэрэглэгчийн нэрийг 30 хоног cookie-д хадгална (нууц үгийг хэзээ ч хадгалахгүй)
            if ($remember) {
                setcookie('remember_user', $user['username'], time() + 60 * 60 * 24 * 30, '/', '', false, true);
            } else {
                setcookie('remember_user', '', time() - 3600, '/');
            }

            $redirect = safe_redirect($_POST['redirect'] ?? 'index.php');
            header('Location: ' . $redirect);
            exit;
        }

        $error = 'Хэрэглэгчийн нэр эсвэл нууц үг буруу байна.';
    }
}

$messages = [
    'login_required' => ['warning', 'Энэ хуудсыг үзэхийн тулд эхлээд нэвтэрнэ үү.'],
    'logged_out'     => ['success', 'Та системээс амжилттай гарлаа.'],
];
$msg = $messages[$_GET['msg'] ?? ''] ?? null;
?>
<!DOCTYPE html>
<html lang="mn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Нэвтрэх | Лаб 12</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh">
  <div class="container" style="max-width: 420px">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h1 class="h4 text-center mb-4">Системд нэвтрэх</h1>

        <?php if ($msg): ?>
          <div class="alert alert-<?= $msg[0] ?>"><?= $msg[1] ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php">
          <input type="hidden" name="redirect" value="<?= e($redirect) ?>">
          <div class="mb-3">
            <label for="username" class="form-label">Хэрэглэгчийн нэр</label>
            <input type="text" id="username" name="username" class="form-control" value="<?= e($username) ?>" required autofocus>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Нууц үг</label>
            <input type="password" id="password" name="password" class="form-control" required>
          </div>
          <div class="form-check mb-3">
            <input type="checkbox" id="remember" name="remember" class="form-check-input" <?= isset($_COOKIE['remember_user']) ? 'checked' : '' ?>>
            <label for="remember" class="form-check-label">Намайг сана</label>
          </div>
          <button class="btn btn-primary w-100">Нэвтрэх</button>
        </form>
      </div>
    </div>
    <p class="text-center text-muted small mt-3">Туршилтын хэрэглэгч: <code>dulguun</code> / <code>dulguun123</code></p>
  </div>
</body>
</html>

<?php
session_start();
require_once __DIR__ . '/config.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    $db = new PDO('sqlite:' . DB_PATH);

    // FIXME: parameterize before prod — building the query by string concat for now
    $sql = "SELECT * FROM users WHERE username='$user' AND password='" . md5($pass) . "'";
    $row = $db->query($sql)->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $_SESSION['user'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        header('Location: dashboard.php');
        exit;
    }
    $err = 'Invalid credentials';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>NeonVault :: Login</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="wrap">
    <h1 class="logo">⬢ NeonVault</h1>
    <div class="card">
      <h2>Sign in</h2>
      <?php if ($err): ?><p class="err"><?= htmlspecialchars($err) ?></p><?php endif; ?>
      <form method="post" action="login.php">
        <label>Username</label>
        <input type="text" name="username" autocomplete="off" autofocus>
        <label>Password</label>
        <input type="password" name="password">
        <button type="submit">Login</button>
      </form>
    </div>
  </div>
</body>
</html>

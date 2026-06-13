<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Naive "page router". Default to the home panel.
$page = $_GET['page'] ?? 'pages/home.php';

// Security: block directory traversal.
if (strpos($page, '..') !== false) {
    die('Path traversal detected.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>NeonVault :: Dashboard</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <span class="logo">⬢ NeonVault</span>
      <span class="who">Signed in as <b><?= htmlspecialchars($_SESSION['user']) ?></b>
        (<?= htmlspecialchars($_SESSION['role']) ?>)</span>
    </div>

    <nav class="nav">
      <a href="?page=pages/home.php">Home</a>
      <a href="?page=pages/about.php">About</a>
    </nav>

    <div class="card">
      <?php
        // LFI lives here: the included path comes straight from user input.
        include $page;
      ?>
    </div>
  </div>
</body>
</html>

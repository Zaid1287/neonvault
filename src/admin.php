<?php
session_start();
require_once __DIR__ . '/config.php';

// Must be an authenticated admin...
if (!isset($_SESSION['user']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    die('Forbidden: admin only.');
}

// ...AND present the internal diagnostics token.
$token = $_GET['token'] ?? '';
if (!hash_equals(ADMIN_TOKEN, $token)) {
    http_response_code(403);
    die('Invalid diagnostics token.');
}

$out = '';
if (isset($_GET['host']) && $_GET['host'] !== '') {
    $host = $_GET['host'];
    // Connectivity check. (Unsanitized -> command injection.)
    $out = shell_exec("ping -c 1 " . $host . " 2>&1");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>NeonVault :: Diagnostics</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="wrap">
    <h1 class="logo">⬢ NeonVault &middot; Diagnostics</h1>
    <div class="card">
      <h2>Network connectivity check</h2>
      <form method="get" action="admin.php">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
        <label>Host to ping</label>
        <input type="text" name="host" value="<?= htmlspecialchars($_GET['host'] ?? '') ?>">
        <button type="submit">Run</button>
      </form>
      <?php if ($out !== ''): ?>
        <pre class="out"><?= htmlspecialchars($out) ?></pre>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>

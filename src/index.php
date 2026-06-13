<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>NeonVault :: Secure File Vault</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="wrap">
    <h1 class="logo">⬢ NeonVault</h1>
    <p class="tag">Corporate secure file vault &mdash; authorized personnel only.</p>

    <div class="card">
      <h2>Welcome</h2>
      <p>The vault dashboard is restricted. Please <a href="login.php">sign in</a> to continue.</p>
      <p class="muted">v1.3.7 &nbsp;|&nbsp; &copy; NeonVault Systems</p>
    </div>
  </div>

  <!--
    DEV NOTES (remove before launch!):
      - migrated auth to sqlite, looks good
      - TODO: delete the old backup file  login.php.bak  from webroot, it's still there
      - TODO: parameterize the login query
  -->
</body>
</html>

<?php
/**
 * DB bootstrap — runs once at container start (from entrypoint.sh).
 * Lives outside the webroot (/var/www/init_db.php) so it is not browsable.
 */
$dbPath = '/var/www/data/vault.db';
$db = new PDO('sqlite:' . $dbPath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("CREATE TABLE IF NOT EXISTS users (
    id       INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL,
    password TEXT NOT NULL,   -- md5 hash
    role     TEXT NOT NULL
)");

$count = (int) $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
if ($count === 0) {
    // Strong, non-guessable admin password on purpose: the intended foothold is
    // SQL injection auth-bypass, NOT credential guessing/cracking.
    $stmt = $db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->execute(['admin', md5('Xq7!v_Pr0d_V4ult_9f3aZ'), 'admin']);
    $stmt->execute(['guest', md5('guest'),                  'user']);
}

echo "[init_db] ready\n";

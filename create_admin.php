<?php
// Run from terminal only: php create_admin.php
if (PHP_SAPI !== 'cli') {
    exit('CLI only');
}
require_once __DIR__ . '/db.php';

echo 'Username: ';
$username = trim((string)fgets(STDIN));
echo 'Password (min 8 characters, visible while typing): ';
$password = rtrim((string)fgets(STDIN), "\r\n");

if ($username === '' || strlen($password) < 8) {
    exit("Username required and password must be at least 8 characters.\n");
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare(
    "INSERT INTO admins (id, username, full_name, email, password_hash, role, created_at)
     VALUES ('adm_sumi', ?, 'Sumithra', 'admin@sumipavi.com', ?, 'Super Admin', CURDATE())
     ON DUPLICATE KEY UPDATE username = VALUES(username), password_hash = VALUES(password_hash)"
);
$stmt->bind_param('ss', $username, $hash);
$stmt->execute();
echo "Admin saved.\n";

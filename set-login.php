<?php
// Run from terminal only: php set-login.php
if (PHP_SAPI !== 'cli') {
    exit('CLI only');
}
require_once __DIR__ . '/db.php';

foreach ($conn->query('SELECT id, full_name, username FROM admins ORDER BY id') as $row) {
    echo $row['id'] . '. ' . $row['full_name'] . ' (' . ($row['username'] ?? 'no username') . ")\n";
}

echo 'Admin ID: ';
$id = (int)trim((string)fgets(STDIN));
echo 'New username: ';
$username = trim((string)fgets(STDIN));
echo 'New password (min 8 characters, visible while typing): ';
$password = rtrim((string)fgets(STDIN), "\r\n");

$check = $conn->prepare('SELECT id FROM admins WHERE id = ?');
$check->bind_param('i', $id);
$check->execute();
if (!$check->get_result()->fetch_assoc()) {
    exit("No admin with that ID.\n");
}
if ($username === '' || strlen($password) < 8) {
    exit("Username required and password must be at least 8 characters.\n");
}

$hash = password_hash($password, PASSWORD_DEFAULT);
try {
    $stmt = $conn->prepare('UPDATE admins SET username = ?, password_hash = ? WHERE id = ?');
    $stmt->bind_param('ssi', $username, $hash, $id);
    $stmt->execute();
} catch (mysqli_sql_exception $ex) {
    exit($ex->getCode() === 1062 ? "That username is already taken.\n" : "Could not save.\n");
}
echo "Login saved.\n";

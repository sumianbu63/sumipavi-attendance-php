<?php
require_once __DIR__ . '/auth.php';
// Deletes only on POST (the list page asks for confirmation first)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admins.php');
    exit;
}
require_once __DIR__ . '/db.php';

$id = $_POST['id'] ?? '';
$stmt = $conn->prepare('DELETE FROM admins WHERE id = ?');
$stmt->bind_param('s', $id);
$stmt->execute();

header('Location: admins.php?msg=' . ($stmt->affected_rows ? 'deleted' : 'none'));
exit;

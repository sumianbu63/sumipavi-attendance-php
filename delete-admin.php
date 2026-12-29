<?php
require_once __DIR__ . '/auth.php';
// Deletes only on POST (the list page asks for confirmation first)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admins.php');
    exit;
}
require_once __DIR__ . '/includes/sample-data.php';
require_once __DIR__ . '/includes/photo.php';

$id = $_POST['id'] ?? '';
$find = $conn->prepare('SELECT photo FROM admins WHERE id = ?');
$find->bind_param('s', $id);
$find->execute();
$old = $find->get_result()->fetch_assoc();

$stmt = $conn->prepare('DELETE FROM admins WHERE id = ?');
$stmt->bind_param('s', $id);
$stmt->execute();

if ($stmt->affected_rows) deletePhoto($old['photo'] ?? null);

header('Location: admins.php?msg=' . ($stmt->affected_rows ? 'deleted' : 'none'));
exit;

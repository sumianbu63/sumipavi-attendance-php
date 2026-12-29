<?php
require_once __DIR__ . '/auth.php';
// Deletes only on POST (the list page asks for confirmation first)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: employees.php');
    exit;
}
require_once __DIR__ . '/includes/sample-data.php';

$id = $_POST['id'] ?? '';
require_once __DIR__ . '/includes/photo.php';
$find = $conn->prepare('SELECT photo FROM employees WHERE id = ?');
$find->bind_param('s', $id);
$find->execute();
$old = $find->get_result()->fetch_assoc();

$stmt = $conn->prepare('DELETE FROM employees WHERE id = ?');
$stmt->bind_param('s', $id);
$stmt->execute();

if ($stmt->affected_rows) deletePhoto($old['photo'] ?? null);

header('Location: employees.php?msg=' . ($stmt->affected_rows ? 'deleted' : 'none'));
exit;

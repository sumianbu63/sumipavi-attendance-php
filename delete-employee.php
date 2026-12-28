<?php
require_once __DIR__ . '/auth.php';
// Deletes only on POST (the list page asks for confirmation first)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: employees.php');
    exit;
}
require_once __DIR__ . '/db.php';

$id = $_POST['id'] ?? '';
$stmt = $conn->prepare('DELETE FROM employees WHERE id = ?');
$stmt->bind_param('s', $id);
$stmt->execute();

header('Location: employees.php?msg=' . ($stmt->affected_rows ? 'deleted' : 'none'));
exit;

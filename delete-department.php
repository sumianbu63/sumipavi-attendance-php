<?php
require_once __DIR__ . '/auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: departments.php');
    exit;
}
require_once __DIR__ . '/db.php';
$id = (int)($_POST['id'] ?? 0);

$stmt = $conn->prepare('SELECT COUNT(*) FROM employees e JOIN departments d ON d.name = e.department WHERE d.id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
if ($stmt->get_result()->fetch_row()[0] > 0) {
    header('Location: departments.php?msg=inuse');
    exit;
}

$stmt = $conn->prepare('DELETE FROM departments WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
header('Location: departments.php?msg=deleted');
exit;

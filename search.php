<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

// Returns the IDs of employees that match the search text
$like = '%' . addcslashes(trim((string)($_GET['q'] ?? '')), '%_\\') . '%';

$stmt = $conn->prepare(
    'SELECT id FROM employees
     WHERE employee_code LIKE ? OR full_name LIKE ? OR email LIKE ? OR phone LIKE ?
        OR department LIKE ? OR designation LIKE ?'
);
$stmt->bind_param('ssssss', $like, $like, $like, $like, $like, $like);
$stmt->execute();

header('Content-Type: application/json');
echo json_encode(array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'id'));

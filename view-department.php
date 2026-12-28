<?php
require_once __DIR__ . '/auth.php';
ob_start(); // allows header() redirect after the layout has started
$pageTitle = 'View Department';
$activePage = 'departments';

include 'includes/sample-data.php';
include 'includes/header.php';
include 'includes/navbar.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM departments WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();
if (!$record) {
    echo '<div class="err-box">Department not found.</div><a class="btn" href="departments.php">Back</a>';
    include 'includes/footer.php';
    exit;
}
?>
<div class="page-head"><div><h1>Department Details</h1></div></div>
<div class="table-wrap" style="max-width:720px;">
  <table>
    <tr><th>name</th><td><?php echo e($record['name']); ?></td></tr>
    <tr><th>description</th><td><?php echo e($record['description'] ?: '—'); ?></td></tr>
  </table>
</div>
<p><a class="btn" href="departments.php">Back</a></p>
<?php include 'includes/footer.php'; ?>

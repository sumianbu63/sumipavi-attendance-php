<?php
require_once __DIR__ . '/auth.php';
ob_start(); // allows header() redirect after the layout has started
$pageTitle = 'View Admin';
$activePage = 'admins';

include 'includes/sample-data.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Load the old record with a prepared statement
$id = $_GET['id'] ?? '';
$stmt = $conn->prepare('SELECT * FROM admins WHERE id = ?');
$stmt->bind_param('s', $id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();

if (!$record) {
    echo '<div class="err-box">Record not found.</div><a class="btn" href="admins.php">Back</a>';
    include 'includes/footer.php';
    exit;
}
?>
<div class="page-head"><div><h1>Admin Details</h1></div></div>
<div class="table-wrap" style="max-width:720px;">
  <table>
    <?php if ($record['photo']): ?>
      <tr><th>photo</th><td><img src="uploads/<?php echo e($record['photo']); ?>" alt="Admin photo" style="width:140px;border-radius:8px;" /></td></tr>
    <?php endif; ?>
    <?php foreach (['full_name', 'email', 'role', 'status'] as $field): ?>
      <tr>
        <th><?php echo e($field); ?></th>
        <td><?php echo e($record[$field] ?: '—'); ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
<p><a class="btn" href="admins.php">Back</a> <a class="btn btn-primary" href="edit-admin.php?id=<?php echo e(urlencode($id)); ?>">Edit</a></p>
<?php include 'includes/footer.php'; ?>

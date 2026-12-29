<?php
require_once __DIR__ . '/auth.php';
ob_start(); // allows header() redirect after the layout has started
$pageTitle = 'View Employee';
$activePage = 'employees';

include 'includes/sample-data.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Load the old record with a prepared statement
$id = $_GET['id'] ?? '';
$stmt = $conn->prepare('SELECT * FROM employees WHERE id = ?');
$stmt->bind_param('s', $id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();

if (!$record) {
    echo '<div class="err-box">Record not found.</div><a class="btn" href="employees.php">Back</a>';
    include 'includes/footer.php';
    exit;
}
?>
<div class="page-head"><div><h1>Employee Details</h1></div></div>
<div class="table-wrap" style="max-width:720px;">
  <table>
    <?php if ($record['photo']): ?>
      <tr><th>photo</th><td><img src="uploads/<?php echo e($record['photo']); ?>" alt="Employee photo" style="width:140px;border-radius:8px;" /></td></tr>
    <?php endif; ?>
    <?php foreach (['employee_code', 'full_name', 'email', 'phone', 'department', 'designation', 'shift', 'joining_date', 'status', 'remarks'] as $field): ?>
      <tr>
        <th><?php echo e($field); ?></th>
        <td><?php echo e($record[$field] ?: '—'); ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
<p><a class="btn" href="employees.php">Back</a> <a class="btn btn-primary" href="edit-employee.php?id=<?php echo e(urlencode($id)); ?>">Edit</a></p>
<?php include 'includes/footer.php'; ?>

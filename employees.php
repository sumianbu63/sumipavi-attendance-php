<?php
$pageTitle = 'Employees Table';
$activePage = 'employees';

include 'includes/sample-data.php';
include 'includes/header.php';
include 'includes/navbar.php';

$allEmployees = $employees;
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $allEmployees = array_filter($allEmployees, function ($emp) use ($search) {
        $haystack = strtolower($emp['employee_code'] . ' ' . $emp['full_name'] . ' ' . $emp['email'] . ' ' . $emp['department']);
        return strpos($haystack, strtolower($search)) !== false;
    });
}
?>

<div class="page-head">
  <div>
    <h1>Employees Table</h1>
    <p><?php echo e(count($allEmployees)); ?> records from MySQL database</p>
  </div>
  <a class="btn btn-primary" href="add-employee.php">+ Add Employee</a>
</div>

<?php if (($_GET['msg'] ?? '') === 'updated'): ?>
  <div class="card success-box" style="margin-bottom:18px;"><strong>Employee updated successfully.</strong></div>
<?php elseif (($_GET['msg'] ?? '') === 'deleted'): ?>
  <div class="card success-box" style="margin-bottom:18px;"><strong>Employee deleted successfully.</strong></div>
<?php endif; ?>

<div class="table-wrap">
  <form method="GET" action="employees.php" class="toolbar">
    <input type="text" name="q" placeholder="Search by ID, name, email, or department..." value="<?php echo e($search); ?>" style="flex:1;min-width:220px;" />
    <button type="submit" class="btn">Filter</button>
    <?php if ($search !== ''): ?><a class="btn" href="employees.php">Reset</a><?php endif; ?>
  </form>
  <table>
    <thead>
      <tr>
        <th>employee_code</th>
        <th>full_name</th>
        <th>email</th>
        <th>phone</th>
        <th>department</th>
        <th>designation</th>
        <th>shift</th>
        <th>joining_date</th>
        <th>status</th>
        <th>actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($allEmployees as $emp): ?>
        <tr>
          <td class="mono"><?php echo e($emp['employee_code']); ?></td>
          <td><strong><?php echo e($emp['full_name']); ?></strong></td>
          <td><?php echo e($emp['email']); ?></td>
          <td class="mono"><?php echo e($emp['phone']); ?></td>
          <td><?php echo e($emp['department']); ?></td>
          <td><?php echo e($emp['designation']); ?></td>
          <td class="mono"><?php echo e($emp['shift']); ?></td>
          <td class="mono"><?php echo e($emp['joining_date']); ?></td>
          <td class="st-Present"><?php echo e($emp['status']); ?></td>
          <td style="white-space:nowrap;">
            <a class="btn" href="view-employee.php?id=<?php echo e(urlencode($emp['id'])); ?>">View</a>
            <a class="btn" href="edit-employee.php?id=<?php echo e(urlencode($emp['id'])); ?>">Edit</a>
            <form method="POST" action="delete-employee.php" style="display:inline;" onsubmit="return confirm('Delete this employee? Their attendance records will also be deleted.');">
              <input type="hidden" name="id" value="<?php echo e($emp['id']); ?>" />
              <button type="submit" class="btn">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>

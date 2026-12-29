<?php
require_once __DIR__ . '/auth.php';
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
  <table class="employees" data-enhance data-search-url="search.php">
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
        <tr data-id="<?php echo e($emp['id']); ?>">
          <td class="mono"><?php echo e($emp['employee_code']); ?></td>
          <td>
            <div class="emp-name">
              <?php if ($emp['photo']): ?>
                <img class="avatar" src="uploads/<?php echo e($emp['photo']); ?>" alt="" />
              <?php else: ?>
                <img class="avatar" src="assets/person.svg" alt="" />
              <?php endif; ?>
              <strong><?php echo e($emp['full_name']); ?></strong>
            </div>
          </td>
          <td><?php echo str_replace('@', '<wbr>@', e($emp['email'])); ?></td>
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

<script src="assets/table.js"></script>
<?php include 'includes/footer.php'; ?>

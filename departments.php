<?php
ob_start(); // allows header() redirect after the layout has started
$pageTitle = 'Departments Table';
$activePage = 'departments';

include 'includes/sample-data.php';
include 'includes/header.php';
include 'includes/navbar.php';

if ($conn->query("SHOW TABLES LIKE 'departments'")->num_rows === 0) {
    $conn->query("CREATE TABLE departments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(80) NOT NULL UNIQUE,
        description VARCHAR(255) NOT NULL DEFAULT ''
    )");
    $conn->query("INSERT INTO departments (name, description) VALUES
        ('Engineering', 'Software development and testing'),
        ('Design', 'UI/UX and content design'),
        ('Operations', 'Daily operations and shifts'),
        ('Human Resources', 'Hiring and employee support'),
        ('Finance', 'Accounts and payroll'),
        ('Sales', 'Customers and sales')");
}$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($name === '') {
        $error = 'Department name is required.';
    } else {
        try {
            $stmt = $conn->prepare('INSERT INTO departments (name, description) VALUES (?, ?)');
            $stmt->bind_param('ss', $name, $description);
            $stmt->execute();
            header('Location: departments.php?msg=added');
            exit;
        } catch (mysqli_sql_exception $ex) {
            error_log($ex->getMessage());
            $error = $ex->getCode() === 1062 ? 'This department already exists.' : 'Could not save the department.';
        }
    }
}

$rows = $conn->query('SELECT * FROM departments ORDER BY name')->fetch_all(MYSQLI_ASSOC);
$messages = [
    'added' => 'Department added successfully.',
    'updated' => 'Department updated successfully.',
    'deleted' => 'Department deleted successfully.',
    'inuse' => 'Cannot delete: employees are still in this department.',
];
$msg = $messages[$_GET['msg'] ?? ''] ?? '';
?>
<div class="page-head"><div><h1>Departments Table</h1><p><?php echo e(count($rows)); ?> departments from MySQL database</p></div></div>
<?php if ($error !== ''): ?><div class="err-box"><?php echo e($error); ?></div><?php endif; ?>
<?php if ($msg !== ''): ?><div class="card success-box" style="margin-bottom:18px;"><strong><?php echo e($msg); ?></strong></div><?php endif; ?>

<div class="card" style="margin-bottom:18px;">
  <h3 style="margin:0 0 12px;">Add Department</h3>
  <form method="POST" action="departments.php" class="inline-form">
    <input type="text" name="name" placeholder="Department name" required />
    <input type="text" name="description" placeholder="Description" />
    <button type="submit" class="btn btn-primary">Add Department</button>
  </form>
</div>

<div class="table-wrap">
  <table data-enhance>
    <thead><tr><th>name</th><th>description</th><th>actions</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $row): ?>
        <tr>
          <td><strong><?php echo e($row['name']); ?></strong></td>
          <td><?php echo e($row['description'] ?: '—'); ?></td>
          <td style="white-space:nowrap;">
            <a class="btn" href="view-department.php?id=<?php echo e($row['id']); ?>">View</a>
            <a class="btn" href="edit-department.php?id=<?php echo e($row['id']); ?>">Edit</a>
            <form method="POST" action="delete-department.php" style="display:inline;" onsubmit="return confirm('Delete this department?');">
              <input type="hidden" name="id" value="<?php echo e($row['id']); ?>" />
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

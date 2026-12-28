<?php
require_once __DIR__ . '/auth.php';
ob_start(); // allows header() redirect after the layout has started
$pageTitle = 'Edit Department';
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

$error = '';
$form = $record; // old values fill the form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['name'] = trim($_POST['name'] ?? '');
    $form['description'] = trim($_POST['description'] ?? '');
    if ($form['name'] === '') {
        $error = 'Department name is required.';
    } else {
        try {
            $conn->begin_transaction();
            $stmt = $conn->prepare('UPDATE departments SET name = ?, description = ? WHERE id = ?');
            $stmt->bind_param('ssi', $form['name'], $form['description'], $id);
            $stmt->execute();
            // keep employees linked when the department is renamed
            $stmt = $conn->prepare('UPDATE employees SET department = ? WHERE department = ?');
            $stmt->bind_param('ss', $form['name'], $record['name']);
            $stmt->execute();
            $conn->commit();
            header('Location: departments.php?msg=updated');
            exit;
        } catch (mysqli_sql_exception $ex) {
            $conn->rollback();
            error_log($ex->getMessage());
            $error = $ex->getCode() === 1062 ? 'This department already exists.' : 'Could not update the department.';
        }
    }
}
?>
<div class="page-head"><div><h1>Edit Department</h1></div></div>
<?php if ($error !== ''): ?><div class="err-box"><?php echo e($error); ?></div><?php endif; ?>
<div class="card" style="max-width:720px;">
  <form method="POST" action="edit-department.php?id=<?php echo e($id); ?>">
    <div class="field"><label for="name">Name</label><input id="name" name="name" value="<?php echo e($form['name']); ?>" required /></div>
    <div class="field"><label for="description">Description</label><input id="description" name="description" value="<?php echo e($form['description']); ?>" /></div>
    <a class="btn" href="departments.php">Cancel</a>
    <button type="submit" class="btn btn-primary">Update Department</button>
  </form>
</div>
<?php include 'includes/footer.php'; ?>

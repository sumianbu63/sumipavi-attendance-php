<?php
require_once __DIR__ . '/auth.php';
ob_start(); // allows header() redirect after the layout has started
$pageTitle = 'Edit Admin';
$activePage = 'admins';

include 'includes/sample-data.php';
require_once __DIR__ . '/includes/photo.php';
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

$errors = [];
$form = $record; // old values fill the form

if ($_SERVER['REQUEST_METHOD'] === 'POST' && postTooLarge()) {
    $errors[] = 'Photo must be under 2 MB.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['full_name', 'email', 'role', 'status'] as $key) {
        $form[$key] = trim($_POST[$key] ?? '');
    }
    if ($form['full_name'] === '') $errors[] = 'Admin name is required.';
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid admin email.';
    if (!in_array($form['role'], ['Super Admin', 'HR Admin', 'Supervisor'], true)) $errors[] = 'Choose a valid role.';
    if (!in_array($form['status'], ['Active', 'Inactive'], true)) $errors[] = 'Choose a valid status.';

    $photoMsg = photoError($_FILES['photo'] ?? null);
    if ($photoMsg !== '') $errors[] = $photoMsg;

    if (empty($errors)) {
        $newPhoto = savePhoto($_FILES['photo'] ?? null);
        $photo = $newPhoto ?? $record['photo'];
        try {
            $stmt = $conn->prepare('UPDATE admins SET full_name = ?, email = ?, role = ?, status = ?, photo = ? WHERE id = ?');
            $stmt->bind_param('ssssss', $form['full_name'], $form['email'], $form['role'], $form['status'], $photo, $id);
            $stmt->execute();
            if ($newPhoto) deletePhoto($record['photo']);
            header('Location: admins.php?msg=updated');
            exit;
        } catch (mysqli_sql_exception $ex) {
            error_log($ex->getMessage());
            deletePhoto($newPhoto);
            $errors[] = $ex->getCode() === 1062 ? 'This value is already used by another record.' : 'Could not update. Please try again.';
        }
    }
}
?>
<div class="page-head"><div><h1>Edit Admin</h1></div></div>

<?php if (!empty($errors)): ?>
  <div class="err-box">
    <?php foreach ($errors as $msg): ?><div><?php echo e($msg); ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="card" style="max-width:820px;">
  <form method="POST" action="edit-admin.php?id=<?php echo e(urlencode($id)); ?>" enctype="multipart/form-data">
    <div class="form-grid">
      <?php $currentPhoto = $record['photo'] ?? ''; $photoTitle = 'Admin Photo'; $photoFieldError = ''; include __DIR__ . '/includes/photo-field.php'; ?>
      <div class="field">
        <label for="full_name">Full Name</label>
        <input id="full_name" name="full_name" type="text" value="<?php echo e($form['full_name']); ?>" />
      </div>
      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?php echo e($form['email']); ?>" />
      </div>
      <div class="field">
        <label for="role">Role</label>
        <select id="role" name="role">
          <?php foreach (['Super Admin', 'HR Admin', 'Supervisor'] as $opt): ?>
            <option value="<?php echo e($opt); ?>" <?php echo $form['role'] === $opt ? 'selected' : ''; ?>><?php echo e($opt); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
          <?php foreach (['Active', 'Inactive'] as $opt): ?>
            <option value="<?php echo e($opt); ?>" <?php echo $form['status'] === $opt ? 'selected' : ''; ?>><?php echo e($opt); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
      <a class="btn" href="admins.php">Cancel</a>
      <button type="submit" class="btn btn-primary">Update Admin</button>
    </div>
  </form>
</div>
<?php include 'includes/footer.php'; ?>

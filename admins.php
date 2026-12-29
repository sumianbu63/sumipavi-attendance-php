<?php
require_once __DIR__ . '/auth.php';
$pageTitle = 'Admins Table';
$activePage = 'admins';

include 'includes/sample-data.php';
require_once __DIR__ . '/includes/photo.php';
include 'includes/header.php';
include 'includes/navbar.php';

$allAdmins = $admins;

$errors = [];
$success = '';
$photoMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && postTooLarge()) {
    $errors[] = 'Photo must be under 2 MB.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = trim($_POST['role'] ?? 'HR Admin');

    if ($name === '') $errors[] = 'Admin name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid admin email.';

    if (!in_array($role, ['Super Admin', 'HR Admin', 'Supervisor'], true)) $errors[] = 'Choose a valid role.';

    $photoMsg = photoError($_FILES['photo'] ?? null);
    if ($photoMsg !== '') $errors[] = $photoMsg;

    if (empty($errors)) {
        $photo = savePhoto($_FILES['photo'] ?? null);
        try {
            // No password field on this form, so store a random unusable one (hashed)
            $hash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
            $stmt = $conn->prepare(
                'INSERT INTO admins (full_name, email, password_hash, role, created_at, photo)
                 VALUES (?, ?, ?, ?, CURDATE(), ?)'
            );
            $stmt->bind_param('sssss', $name, $email, $hash, $role, $photo);
            $stmt->execute();

            $success = 'Success! Admin saved to database.';
            $allAdmins = loadAdmins($conn);
        } catch (mysqli_sql_exception $ex) {
            error_log($ex->getMessage());
            deletePhoto($photo);
            $errors[] = $ex->getCode() === 1062
                ? 'This email is already saved.'
                : 'Could not save the admin. Please try again.';
        }
    }
}
?>

<div class="page-head">
  <div>
    <h1>Admins Table</h1>
    <p><?php echo e(count($allAdmins)); ?> administrator records from MySQL database</p>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div class="err-box">
    <?php foreach ($errors as $msg): ?><div><?php echo e($msg); ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if ($success !== ''): ?>
  <div class="card success-box" style="margin-bottom:18px;"><strong><?php echo e($success); ?></strong></div>
<?php endif; ?>

<div class="card" style="margin-bottom:18px;">
  <h3 style="margin:0 0 12px;">Add Admin (POST)</h3>
  <form method="POST" action="admins.php" class="inline-form" enctype="multipart/form-data">
    <input type="text" name="full_name" placeholder="Full Name" required />
    <input type="email" name="email" placeholder="email@sumipavi.com" required />
    <select name="role">
      <option value="Super Admin">Super Admin</option>
      <option value="HR Admin" selected>HR Admin</option>
      <option value="Supervisor">Supervisor</option>
    </select>
    <div style="flex-basis:100%;width:100%;">
      <?php $currentPhoto = ''; $photoTitle = 'Admin Photo'; $photoFieldError = $photoMsg; include __DIR__ . '/includes/photo-field.php'; ?>
    </div>
    <button type="submit" class="btn btn-primary">Add Admin</button>
  </form>
</div>

<?php if (($_GET['msg'] ?? '') === 'updated'): ?>
  <div class="card success-box" style="margin-bottom:18px;"><strong>Admin updated successfully.</strong></div>
<?php elseif (($_GET['msg'] ?? '') === 'deleted'): ?>
  <div class="card success-box" style="margin-bottom:18px;"><strong>Admin deleted successfully.</strong></div>
<?php endif; ?>

<div class="table-wrap">
  <table data-enhance>
    <thead>
      <tr>
        <th>full_name</th>
        <th>email</th>
        <th>role</th>
        <th>status</th>
        <th>created_at</th>
        <th>last_login_at</th>
        <th>actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($allAdmins as $adm): ?>
        <tr>
          <td>
            <div class="emp-name">
              <?php if ($adm['photo']): ?>
                <img class="avatar" src="uploads/<?php echo e($adm['photo']); ?>" alt="" />
              <?php else: ?>
                <img class="avatar" src="assets/person.svg" alt="" />
              <?php endif; ?>
              <strong><?php echo e($adm['full_name']); ?></strong>
            </div>
          </td>
          <td><?php echo e($adm['email']); ?></td>
          <td><?php echo e($adm['role']); ?></td>
          <td class="st-Present"><?php echo e($adm['status']); ?></td>
          <td class="mono"><?php echo e($adm['created_at']); ?></td>
          <td class="mono"><?php echo e($adm['last_login_at']); ?></td>
          <td style="white-space:nowrap;">
            <a class="btn" href="view-admin.php?id=<?php echo e(urlencode($adm['id'])); ?>">View</a>
            <a class="btn" href="edit-admin.php?id=<?php echo e(urlencode($adm['id'])); ?>">Edit</a>
            <form method="POST" action="delete-admin.php" style="display:inline;" onsubmit="return confirm('Delete this admin?');">
              <input type="hidden" name="id" value="<?php echo e($adm['id']); ?>" />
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

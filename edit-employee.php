<?php
require_once __DIR__ . '/auth.php';
ob_start(); // allows header() redirect after the layout has started
$pageTitle = 'Edit Employee';
$activePage = 'employees';

include 'includes/sample-data.php';
require_once __DIR__ . '/includes/photo.php';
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

$errors = [];
$form = $record; // old values fill the form

if ($_SERVER['REQUEST_METHOD'] === 'POST' && postTooLarge()) {
    $errors[] = 'Photo must be under 2 MB.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['employee_code', 'full_name', 'email', 'phone', 'department', 'designation', 'shift', 'joining_date', 'status', 'remarks'] as $key) {
        $form[$key] = trim($_POST[$key] ?? '');
    }
    if (!preg_match('/^[A-Za-z]{2,5}-?\d{2,6}$/', $form['employee_code'])) {
        $errors[] = 'Use a valid Employee ID such as SP-111.';
    }
    $others = array_filter($employees, fn($emp) => (string)$emp['id'] !== (string)$id);
    if (isDuplicateEmployeeCode($form['employee_code'], $others)) $errors[] = 'This Employee ID already exists.';
    if ($form['full_name'] === '') $errors[] = 'Full Name is required.';
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!isValidPhone($form['phone'])) $errors[] = 'Enter a valid 10-digit phone number starting with 6, 7, 8 or 9.';
    elseif (isDuplicatePhone($form['phone'], $others)) $errors[] = 'This phone number is already used by another employee.';
    if ($form['department'] === '') $errors[] = 'Please select a department.';
    if ($form['designation'] === '') $errors[] = 'Designation is required.';
    if ($form['shift'] === '') $errors[] = 'Please select a shift.';
    if (!isValidDateString($form['joining_date'])) $errors[] = 'Enter a valid joining date.';
    if (!in_array($form['status'], ['Active', 'Inactive'], true)) $errors[] = 'Choose a valid status.';

    $photoMsg = photoError($_FILES['photo'] ?? null);
    if ($photoMsg !== '') $errors[] = $photoMsg;

    if (empty($errors)) {
        $newPhoto = savePhoto($_FILES['photo'] ?? null);
        $photo = $newPhoto ?? $record['photo'];
        try {
            $stmt = $conn->prepare('UPDATE employees SET employee_code = ?, full_name = ?, email = ?, phone = ?, department = ?, designation = ?, shift = ?, joining_date = ?, status = ?, remarks = ?, photo = ? WHERE id = ?');
            $stmt->bind_param('ssssssssssss', $form['employee_code'], $form['full_name'], $form['email'], $form['phone'], $form['department'], $form['designation'], $form['shift'], $form['joining_date'], $form['status'], $form['remarks'], $photo, $id);
            $stmt->execute();
            if ($newPhoto) deletePhoto($record['photo']);
            header('Location: employees.php?msg=updated');
            exit;
        } catch (mysqli_sql_exception $ex) {
            error_log($ex->getMessage());
            deletePhoto($newPhoto);
            $errors[] = $ex->getCode() === 1062 ? 'This value is already used by another record.' : 'Could not update. Please try again.';
        }
    }
}
?>
<div class="page-head"><div><h1>Edit Employee</h1></div></div>

<?php if (!empty($errors)): ?>
  <div class="err-box">
    <?php foreach ($errors as $msg): ?><div><?php echo e($msg); ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="card" style="max-width:820px;">
  <form method="POST" action="edit-employee.php?id=<?php echo e(urlencode($id)); ?>" enctype="multipart/form-data">
    <div class="form-grid">
      <?php $currentPhoto = $record['photo'] ?? ''; $photoFieldError = ''; ?>
      <?php include __DIR__ . '/includes/photo-field.php'; ?>

      <div class="field">
        <label for="employee_code">Employee Code</label>
        <input id="employee_code" name="employee_code" type="text" value="<?php echo e($form['employee_code']); ?>" />
      </div>
      <div class="field">
        <label for="full_name">Full Name</label>
        <input id="full_name" name="full_name" type="text" value="<?php echo e($form['full_name']); ?>" />
      </div>
      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?php echo e($form['email']); ?>" />
      </div>
      <div class="field">
        <label for="phone">Phone</label>
        <input id="phone" name="phone" type="text" value="<?php echo e($form['phone']); ?>" />
      </div>
      <div class="field">
        <label for="department">Department</label>
        <select id="department" name="department">
          <?php foreach ($departments as $opt): ?>
            <option value="<?php echo e($opt); ?>" <?php echo $form['department'] === $opt ? 'selected' : ''; ?>><?php echo e($opt); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="designation">Designation</label>
        <input id="designation" name="designation" type="text" value="<?php echo e($form['designation']); ?>" />
      </div>
      <div class="field">
        <label for="shift">Shift</label>
        <select id="shift" name="shift">
          <?php foreach ($shifts as $opt): ?>
            <option value="<?php echo e($opt); ?>" <?php echo $form['shift'] === $opt ? 'selected' : ''; ?>><?php echo e($opt); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="joining_date">Joining Date</label>
        <input id="joining_date" name="joining_date" type="date" value="<?php echo e($form['joining_date']); ?>" />
      </div>
      <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
          <?php foreach (['Active', 'Inactive'] as $opt): ?>
            <option value="<?php echo e($opt); ?>" <?php echo $form['status'] === $opt ? 'selected' : ''; ?>><?php echo e($opt); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="remarks">Remarks</label>
        <input id="remarks" name="remarks" type="text" value="<?php echo e($form['remarks']); ?>" />
      </div>
    </div>
    <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
      <a class="btn" href="employees.php">Cancel</a>
      <button type="submit" class="btn btn-primary">Update Employee</button>
    </div>
  </form>
</div>
<?php include 'includes/footer.php'; ?>

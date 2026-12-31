<?php
require_once __DIR__ . '/auth.php';
$pageTitle = 'Add Employee Form';
$activePage = 'add-employee';

include 'includes/sample-data.php';
require_once __DIR__ . '/includes/photo.php';
include 'includes/header.php';
include 'includes/navbar.php';

$allEmployees = $employees;

$errors = [];
$submittedData = null;

$form = [
    'employee_code' => getNextEmployeeCode($allEmployees),
    'full_name'     => '',
    'email'         => '',
    'phone'         => '',
    'department'    => 'Engineering',
    'designation'   => '',
    'shift'         => '09:00 – 18:00',
    'joining_date'  => date('Y-m-d'),
    'status'        => 'Active',
    'remarks'       => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && postTooLarge()) {
    $errors['photo'] = 'Photo must be under 2 MB.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $default) {
        $form[$key] = trim($_POST[$key] ?? '');
    }
    $form['employee_code'] = strtoupper($form['employee_code']);

    // 1. Employee ID required, valid format, and MUST BE UNIQUE
    if ($form['employee_code'] === '') {
        $errors['employee_code'] = 'Employee ID is required.';
    } elseif (!preg_match('/^[A-Za-z]{2,5}-?\d{2,6}$/', $form['employee_code'])) {
        $errors['employee_code'] = 'Use a valid format such as SP-111 or SP111.';
    } elseif (isDuplicateEmployeeCode($form['employee_code'], $allEmployees)) {
        $errors['employee_code'] = 'Invalid Employee ID: "' . $form['employee_code'] . '" already exists. Every employee must have a unique ID.';
    }

    // 2. Required fields (no empty values)
    if ($form['full_name'] === '') {
        $errors['full_name'] = 'Full Name is required.';
    }
    if ($form['email'] === '') {
        $errors['email'] = 'Work Email is required.';
    } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    // 3. Phone number validation (must start with 6, 7, 8, or 9)
    if ($form['phone'] === '') {
        $errors['phone'] = 'Phone Number is required.';
    } elseif (!isValidPhone($form['phone'])) {
        $errors['phone'] = 'Invalid phone number. Must be 10 digits starting with 6, 7, 8, or 9 (optional +91 prefix).';
    } else {
  $inputDigits = substr(preg_replace('/\D+/', '', $form['phone']), -10);
  $dupCheck = $conn->query('SELECT phone FROM employees');
  while ($row = $dupCheck->fetch_assoc()) {
    $existingDigits = substr(preg_replace('/\D+/', '', $row['phone'] ?? ''), -10);
    if ($existingDigits !== '' && $existingDigits === $inputDigits) {
      $errors['phone'] = 'This phone number already exists!';
      break;
    }
  }
  $dupCheck->free();
}

    if ($form['department'] === '') {
        $errors['department'] = 'Please select a department.';
    }
    if ($form['designation'] === '') {
        $errors['designation'] = 'Designation is required.';
    }
    if ($form['shift'] === '') {
        $errors['shift'] = 'Please select an assigned shift.';
    }

    // 3. Date validation using checkdate()
    if ($form['joining_date'] === '') {
        $errors['joining_date'] = 'Joining Date is required.';
    } elseif (!isValidDateString($form['joining_date'])) {
        $errors['joining_date'] = 'Enter a valid date in YYYY-MM-DD format.';
    }

    if ($form['status'] === '') {
        $errors['status'] = 'Employment Status is required.';
    }

    if (!in_array($form['status'], ['Active', 'Inactive'], true)) {
        $errors['status'] = 'Choose a valid status.';
    }

    $photoMsg = photoError($_FILES['photo'] ?? null);
    if ($photoMsg !== '') {
        $errors['photo'] = $photoMsg;
    }

    if (empty($errors)) {
        $photo = savePhoto($_FILES['photo'] ?? null);
        try {
            $saved = array_map(fn($v) => $v, $form); // copy before bind_param binds by reference
            $stmt = $conn->prepare(
                'INSERT INTO employees (employee_code, full_name, email, phone, department, designation, shift, joining_date, status, remarks, photo)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->bind_param('sssssssssss', $form['employee_code'], $form['full_name'], $form['email'],
                $form['phone'], $form['department'], $form['designation'], $form['shift'],
                $form['joining_date'], $form['status'], $form['remarks'], $photo);
            $stmt->execute();

            $submittedData = $saved;
            $allEmployees = loadEmployees($conn);
            $form['employee_code'] = getNextEmployeeCode($allEmployees);
        } catch (mysqli_sql_exception $ex) {
            error_log($ex->getMessage());
            deletePhoto($photo);
            $errors['form'] = $ex->getCode() === 1062
                ? 'This Employee ID or email is already saved.'
                : 'Could not save the employee. Please try again.';
        }
    }
}
?>

<div class="page-head">
  <div>
    <h1>Add Employee Form</h1>
    <p>POST submission with PHP validation and htmlspecialchars() output</p>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div class="err-box" role="alert">
    <strong>Please fix the following validation errors:</strong>
    <ul>
      <?php foreach ($errors as $msg): ?>
        <li><?php echo e($msg); ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<?php if ($submittedData !== null): ?>
  <div class="card success-box" style="margin-bottom:20px;">
    <h3 style="margin:0 0 4px;">Success! Employee saved to database.</h3>
    <p class="muted" style="margin:0 0 14px;">HTTP Method: POST &middot; Saved in MySQL with a prepared statement</p>
    <table>
      <thead>
        <tr>
          <th>Field</th>
          <th>Safe Displayed Output</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($submittedData as $key => $val): ?>
          <tr>
            <td class="mono"><?php echo e($key); ?></td>
            <td><?php echo $val !== '' ? e($val) : '—'; ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<div class="card" style="max-width:820px;">
  <h3 style="margin:0 0 4px;">Employee Details</h3>
  <p class="muted" style="margin:0 0 18px;">All required fields are validated server-side in PHP before display</p>

  <form method="POST" action="add-employee.php" enctype="multipart/form-data" novalidate>
    <div class="form-grid">
      <div class="field">
        <label for="employee_code">Employee ID *</label>
        <input id="employee_code" name="employee_code" class="mono" value="<?php echo e($form['employee_code']); ?>" required />
        <?php if (isset($errors['employee_code'])): ?><span class="field-err"><?php echo e($errors['employee_code']); ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label for="status">Employment Status *</label>
        <select id="status" name="status">
          <option value="Active" <?php echo $form['status'] === 'Active' ? 'selected' : ''; ?>>Active</option>
          <option value="Inactive" <?php echo $form['status'] === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
        </select>
      </div>

      <div class="field" style="grid-column:1/-1;">
        <label for="full_name">Full Name *</label>
        <input id="full_name" name="full_name" placeholder="e.g. Santhosh Kumar" value="<?php echo e($form['full_name']); ?>" required />
        <?php if (isset($errors['full_name'])): ?><span class="field-err"><?php echo e($errors['full_name']); ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label for="email">Work Email *</label>
        <input id="email" name="email" type="email" placeholder="name@sumipavi.com" value="<?php echo e($form['email']); ?>" required />
        <?php if (isset($errors['email'])): ?><span class="field-err"><?php echo e($errors['email']); ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label for="phone">Phone Number *</label>
        <input id="phone" name="phone" placeholder="+91 98400 00000" pattern="^(?:\+91|91)?[\s\-]*[6-9][0-9\s\-]{9,13}$" title="10-digit number starting with 6, 7, 8, or 9" value="<?php echo e($form['phone']); ?>" required />
        <?php if (isset($errors['phone'])): ?><span class="field-err"><?php echo e($errors['phone']); ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label for="department">Department *</label>
        <select id="department" name="department">
          <?php foreach ($departments as $dept): ?>
            <option value="<?php echo e($dept); ?>" <?php echo $form['department'] === $dept ? 'selected' : ''; ?>><?php echo e($dept); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="field">
        <label for="designation">Designation *</label>
        <input id="designation" name="designation" placeholder="e.g. Software Engineer" value="<?php echo e($form['designation']); ?>" required />
        <?php if (isset($errors['designation'])): ?><span class="field-err"><?php echo e($errors['designation']); ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label for="shift">Assigned Shift *</label>
        <select id="shift" name="shift">
          <?php foreach ($shifts as $s): ?>
            <option value="<?php echo e($s); ?>" <?php echo $form['shift'] === $s ? 'selected' : ''; ?>><?php echo e($s); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="field">
        <label for="joining_date">Joining Date *</label>
        <input id="joining_date" name="joining_date" type="date" value="<?php echo e($form['joining_date']); ?>" required />
        <?php if (isset($errors['joining_date'])): ?><span class="field-err"><?php echo e($errors['joining_date']); ?></span><?php endif; ?>
      </div>

      <?php $currentPhoto = ''; $photoFieldError = $errors['photo'] ?? ''; ?>
      <?php include __DIR__ . '/includes/photo-field.php'; ?>

      <div class="field" style="grid-column:1/-1;">
        <label for="remarks">Notes / Remarks (optional — try HTML tags to verify escaping)</label>
        <input id="remarks" name="remarks" placeholder="e.g. Joined Chennai engineering team" value="<?php echo e($form['remarks']); ?>" />
      </div>
    </div>

    <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
      <a class="btn" href="add-employee.php">Clear Form</a>
      <button type="submit" class="btn btn-primary">Submit via POST</button>
    </div>
  </form>
</div>

<?php if (!empty($errors)):
  $fieldOrder = ['employee_code', 'status', 'full_name', 'email', 'phone', 'department', 'designation', 'shift', 'joining_date', 'photo', 'remarks'];
  $firstErrorField = '';
  foreach ($fieldOrder as $fKey) {
      if (isset($errors[$fKey])) {
          $firstErrorField = $fKey;
          break;
      }
  }
?>
  <script>
    (function () {
      var targetId = <?php echo json_encode($firstErrorField); ?>;
      var el = targetId ? document.getElementById(targetId) : null;
      if (el) {
        el.classList.add('input-invalid');
        el.setAttribute('aria-invalid', 'true');
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        setTimeout(function () { el.focus(); }, 120);
      }
      <?php foreach (array_keys($errors) as $errKey): ?>
      var errEl = document.getElementById(<?php echo json_encode($errKey); ?>);
      if (errEl) {
        errEl.classList.add('input-invalid');
        errEl.setAttribute('aria-invalid', 'true');
      }
      <?php endforeach; ?>
    })();
  </script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

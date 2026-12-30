<?php
require_once __DIR__ . '/auth.php';
$pageTitle = 'Dashboard';
$activePage = 'dashboard';

include 'includes/sample-data.php';
include 'includes/header.php';
include 'includes/navbar.php';

$totalEmployees = count($employees);

// Total counts straight from the database
$totals = $conn->query(
    'SELECT (SELECT COUNT(*) FROM employees) AS employees,
            (SELECT COUNT(*) FROM admins) AS admins,
            (SELECT COUNT(*) FROM attendance) AS attendance'
)->fetch_assoc();
$totals['departments'] = count($departments);
$presentCount = 0;
$lateCount = 0;
$leaveCount = 0;
$absentCount = 0;

// Dashboard shows only the latest attendance date
$latestDate = $attendanceRecords[0]['date'] ?? '';
$attendanceRecords = array_filter($attendanceRecords, fn($r) => $r['date'] === $latestDate);

foreach ($attendanceRecords as $row) {
    if ($row['status'] === 'Present') $presentCount++;
    elseif ($row['status'] === 'Late') $lateCount++;
    elseif ($row['status'] === 'Leave') $leaveCount++;
    elseif ($row['status'] === 'Absent') $absentCount++;
}

$rate = $totalEmployees > 0 ? round((($presentCount + $lateCount) / $totalEmployees) * 100) : 0;
?>

<div class="page-head">
  <div>
    <h1>Dashboard</h1>
    <p>Daily attendance overview using PHP includes and MySQL</p>
  </div>
  <a class="btn btn-primary" href="add-employee.php">+ Add Employee</a>
</div>

<h3 style="margin:0 0 10px;">Total Counts</h3>
<div class="kpi-grid">
  <?php foreach (['employees' => 'Total Employees', 'departments' => 'Total Departments', 'admins' => 'Total Admins', 'attendance' => 'Attendance Entries'] as $key => $label): ?>
    <div class="card">
      <div class="kpi-label"><?php echo e($label); ?></div>
      <div class="kpi-value mono"><?php echo e($totals[$key]); ?></div>
      <div class="kpi-sub">From MySQL database</div>
    </div>
  <?php endforeach; ?>
</div>

<h3 style="margin:0 0 10px;">Latest Day<?php echo $latestDate ? ' (' . e(date('d M Y', strtotime($latestDate))) . ')' : ''; ?></h3>
<div class="kpi-grid">
  <div class="card">
    <div class="kpi-label">Present</div>
    <div class="kpi-value mono st-Present"><?php echo e($presentCount); ?></div>
    <div class="kpi-sub"><?php echo e($lateCount); ?> marked late</div>
  </div>
  <div class="card">
    <div class="kpi-label">Absent / Leave</div>
    <div class="kpi-value mono st-Absent"><?php echo e($absentCount + $leaveCount); ?></div>
    <div class="kpi-sub"><?php echo e($absentCount); ?> absent &middot; <?php echo e($leaveCount); ?> on leave</div>
  </div>
  <div class="card">
    <div class="kpi-label">Attendance Rate</div>
    <div class="kpi-value mono"><?php echo e($rate); ?>%</div>
    <div class="kpi-sub"><?php echo e(count($attendanceRecords)); ?> records on this day</div>
  </div>
</div>

<div class="two-col">
  <div class="card">
    <h3 style="margin:0 0 6px;">Department Attendance</h3>
    <p class="muted" style="margin:0 0 16px;">Calculated from database records</p>
    <?php foreach ($departments as $dept):
      $deptTotal = 0;
      $deptOk = 0;
      foreach ($attendanceRecords as $rec) {
          if ($rec['department'] === $dept) {
              $deptTotal++;
              if ($rec['status'] === 'Present' || $rec['status'] === 'Late') {
                  $deptOk++;
              }
          }
      }
      $pct = $deptTotal > 0 ? round(($deptOk / $deptTotal) * 100) : 0;
    ?>
      <div class="bar-row">
        <div class="bar-meta">
          <span><?php echo e($dept); ?></span>
          <span class="mono"><?php echo e($deptOk); ?>/<?php echo e($deptTotal); ?> (<?php echo e($pct); ?>%)</span>
        </div>
        <div class="bar-track"><div class="bar-fill" style="width: <?php echo e($pct); ?>%"></div></div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="card">
    <h3 style="margin:0 0 6px;">Today's Internship Tasks</h3>
    <p class="muted" style="margin:0 0 14px;">Completed inside this PHP folder</p>
    <ul class="task-list">
      <li>1. Created MySQL database and tables in phpMyAdmin</li>
      <li>2. Connected with <code>db.php</code> (mysqli)</li>
      <li>3. Saved form data using prepared statements</li>
      <li>4. List pages show records from the database</li>
      <li>5. Success / error message after submit</li>
    </ul>
  </div>
</div>

<?php include 'includes/footer.php'; ?>

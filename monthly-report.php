<?php
require_once __DIR__ . '/auth.php';
$pageTitle = 'Monthly Report';
$activePage = 'report';

include 'includes/sample-data.php';

// Selected month (YYYY-MM). Default: month of the latest attendance entry.
$month = $_GET['month'] ?? '';
if (!is_string($month) || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
    $latest = $conn->query('SELECT MAX(attendance_date) AS d FROM attendance')->fetch_assoc()['d'];
    $month = substr($latest ?? date('Y-m-d'), 0, 7);
}
$start = $month . '-01';

$stmt = $conn->prepare(
    "SELECT e.employee_code, e.full_name, e.department,
            COUNT(CASE WHEN a.status = 'Present' THEN 1 END) AS present,
            COUNT(CASE WHEN a.status = 'Late' THEN 1 END) AS late,
            COUNT(CASE WHEN a.status = 'Leave' THEN 1 END) AS on_leave,
            COUNT(CASE WHEN a.status = 'Absent' THEN 1 END) AS absent,
            COUNT(a.id) AS marked
     FROM employees e
     LEFT JOIN attendance a ON a.employee_id = e.id
          AND a.attendance_date >= ? AND a.attendance_date < DATE_ADD(?, INTERVAL 1 MONTH)
     GROUP BY e.id, e.employee_code, e.full_name, e.department
     ORDER BY e.employee_code"
);
$stmt->bind_param('ss', $start, $start);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$totals = [];
foreach (['present', 'late', 'on_leave', 'absent', 'marked'] as $key) {
    $totals[$key] = array_sum(array_column($rows, $key));
}
// Late still counts as attended
$percent = fn($r) => $r['marked'] > 0 ? round(($r['present'] + $r['late']) / $r['marked'] * 100) . '%' : '—';

include 'includes/header.php';
include 'includes/navbar.php';
?>
<div class="page-head">
  <div>
    <h1>Monthly Attendance Report</h1>
    <p><?php echo e(date('F Y', strtotime($start))); ?> &middot; <?php echo e($totals['marked']); ?> attendance entries</p>
  </div>
</div>

<div class="card no-print" style="margin-bottom:18px;">
  <form method="GET" action="monthly-report.php" class="inline-form">
    <label for="month">Month</label>
    <input type="month" id="month" name="month" value="<?php echo e($month); ?>" required />
    <button type="submit" class="btn btn-primary">Show Report</button>
    <button type="button" class="btn" onclick="window.print()">Print / Save PDF</button>
  </form>
</div>

<?php if ($totals['marked'] == 0): ?>
  <div class="err-box">No attendance marked for this month.</div>
<?php endif; ?>

<div class="table-wrap">
  <table>
    <thead>
      <tr><th>ID</th><th>Employee</th><th>Department</th><th>Present</th><th>Late</th><th>Leave</th><th>Absent</th><th>Days Marked</th><th>Attendance %</th></tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td class="mono"><?php echo e($r['employee_code']); ?></td>
          <td><strong><?php echo e($r['full_name']); ?></strong></td>
          <td><?php echo e($r['department']); ?></td>
          <td class="st-Present"><?php echo e($r['present']); ?></td>
          <td class="st-Late"><?php echo e($r['late']); ?></td>
          <td class="st-Leave"><?php echo e($r['on_leave']); ?></td>
          <td class="st-Absent"><?php echo e($r['absent']); ?></td>
          <td class="mono"><?php echo e($r['marked']); ?></td>
          <td class="mono"><?php echo e($percent($r)); ?></td>
        </tr>
      <?php endforeach; ?>
      <tr>
        <td></td><td><strong>Total</strong></td><td></td>
        <td><strong><?php echo e($totals['present']); ?></strong></td>
        <td><strong><?php echo e($totals['late']); ?></strong></td>
        <td><strong><?php echo e($totals['on_leave']); ?></strong></td>
        <td><strong><?php echo e($totals['absent']); ?></strong></td>
        <td class="mono"><strong><?php echo e($totals['marked']); ?></strong></td>
        <td class="mono"><strong><?php echo e($percent($totals)); ?></strong></td>
      </tr>
    </tbody>
  </table>
</div>
<?php include 'includes/footer.php'; ?>

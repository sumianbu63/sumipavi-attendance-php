<?php
session_start();

function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username and password are required.';
    } else {
        require_once __DIR__ . '/db.php';
        $stmt = $conn->prepare('SELECT full_name, email, role, password_hash FROM admins WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['sumipavi_admin'] = [
                'full_name' => $admin['full_name'],
                'email' => $admin['email'],
                'role' => $admin['role'],
            ];
            header('Location: index.php');
            exit;
        }
        $error = 'Invalid username or password.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Sign In — SumiPavi</title>
  <link rel="stylesheet" href="assets/style.css" />
  <style>
    body{margin:0;font-family:"Segoe UI",system-ui,sans-serif}
    .auth-shell{display:flex;min-height:100vh}
    .auth-left{flex:1;position:relative;overflow:hidden;background:#0E1F21;color:#fff}
    .auth-left::before,.auth-left::after{content:"";position:absolute;border-radius:50%;border:40px solid rgba(255,255,255,.07)}
    .auth-left::before{width:320px;height:320px;right:-120px;top:-100px}
    .auth-left::after{width:220px;height:220px;right:40px;bottom:-110px}
    .auth-left h1{font-size:40px;line-height:1.2;color:#fff}
    .auth-left p,.auth-left .muted-dark{color:#C2D4D5}
    .auth-right{flex:1;display:flex;align-items:center;justify-content:center;padding:24px;box-sizing:border-box;background:#F5F7F7 radial-gradient(#d5e5e4 1.5px,transparent 1.5px);background-size:22px 22px}
    .auth-card{position:relative;width:100%;max-width:400px;box-sizing:border-box;margin-top:40px;padding:62px 36px 36px;text-align:center;background:#fff;border:1px solid #E2E8E8;border-radius:28px 8px 28px 8px;box-shadow:0 24px 60px rgba(14,31,33,.16)}
    .badge{position:absolute;top:-40px;left:50%;transform:translateX(-50%);width:80px;height:80px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#115E59,#0F766E);border:6px solid #fff;box-shadow:0 8px 20px rgba(15,118,110,.3)}
    .auth-card h2{font-size:26px;color:#0E1F21}
    .auth-card .field{margin-bottom:16px;text-align:left}
    .auth-card label{color:#115E59}
    .auth-card input{width:100%;box-sizing:border-box;padding:13px 18px;border:1.5px solid #E2E8E8;border-radius:999px;background:#F5F7F7;font-size:15px}
    .auth-card input:focus{outline:none;border-color:#0F766E;background:#fff;box-shadow:0 0 0 4px rgba(15,118,110,.15)}
    .auth-card button.btn-primary{padding:14px;border:0;border-radius:999px;font-size:15px;font-weight:600;letter-spacing:.5px;color:#fff;background:linear-gradient(90deg,#0F766E,#115E59);cursor:pointer;transition:transform .15s,box-shadow .15s}
    .auth-card button.btn-primary:hover{transform:translateY(-2px);box-shadow:0 10px 22px rgba(15,118,110,.35)}
    .auth-card .show-pass{display:flex;align-items:center;gap:8px;font-size:13px;color:#475569;margin-bottom:8px}
    .auth-card .show-pass input{width:auto;accent-color:#0F766E}
    @media(max-width:800px){.auth-left{display:none}}
  </style>
</head>
<body>
<div class="auth-shell">
  <div class="auth-left">
    <div class="sb-brand" style="border:0;padding:0;">SumiPavi</div>
    <div>
      <h1>Employee Attendance Management</h1>
      <p>PHP includes, POST form validation, and htmlspecialchars() output protection, with MySQL storage.</p>
    </div>
    <div class="muted-dark">SumiPavi &middot; Internship PHP Edition</div>
  </div>
  <div class="auth-right">
    <div class="auth-card">
      <div class="badge"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10" cy="8" r="4"/><path d="M3 21c0-4 3-6 7-6 1 0 2 .2 3 .5"/><path d="M14 18l2.5 2.5L21 16"/></svg></div>
      <h2 style="margin:0;">Admin Sign In</h2>
      <p class="muted" style="margin:4px 0 18px;">Sign in to access SumiPavi dashboard</p>
      <?php if ($error !== ''): ?><div class="err-box"><?php echo e($error); ?></div><?php endif; ?>
      <form method="POST" action="login.php">
        <div class="field">
          <label for="username">Username</label>
          <input id="username" name="username" type="text" value="<?php echo e($username); ?>" required />
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input id="password" name="password" type="password" required />
        </div>
        <label class="show-pass"><input type="checkbox" onclick="document.getElementById('password').type = this.checked ? 'text' : 'password'"> Show password</label>
        <button type="submit" class="btn btn-primary" style="width:100%;margin-top:8px;">Sign In</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>

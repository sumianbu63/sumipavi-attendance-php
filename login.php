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
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:"Segoe UI",system-ui,sans-serif;color:#0d1f22;min-height:100vh;display:grid;grid-template-columns:52% 48%}
    .side{background:#0d1f22;color:#fff;position:relative;overflow:hidden;padding:75px 55px;display:flex;flex-direction:column}
    .side::before,.side::after{content:"";position:absolute;border:50px solid rgba(255,255,255,.07);border-radius:50%}
    .side::before{width:500px;height:500px;top:-125px;right:-150px}
    .side::after{width:380px;height:380px;bottom:-230px;left:400px}
    .brand{font-size:22px;font-weight:700}
    .hero{margin:auto 0;max-width:540px;position:relative}
    .hero h1{font-size:48px;line-height:1.25;margin-bottom:22px}
    .hero p{font-size:17px;line-height:1.6;color:#c3d1d2;max-width:470px}
    .main{display:grid;place-items:center;padding:80px 20px 40px;background:#f5f8f8 radial-gradient(#cfdcda 2px,transparent 2px) 0 0/30px 30px}
    .card{width:100%;max-width:500px;background:#fff;border-radius:36px 8px;padding:88px 45px 45px;position:relative;box-shadow:0 20px 50px rgba(13,31,34,.1)}
    .badge{position:absolute;top:-50px;left:50%;transform:translateX(-50%);width:100px;height:100px;border-radius:50%;border:7px solid #fff;background:linear-gradient(135deg,#125e58,#11776d);color:#fff;display:grid;place-items:center;box-shadow:0 10px 24px rgba(17,119,109,.25)}
    h2{text-align:center;font-size:32px}
    .sub{text-align:center;color:#687b86;margin:8px 0 26px}
    label{display:block;font-size:15px;font-weight:600;color:#11675f;margin-bottom:8px}
    input{width:100%;height:64px;font:inherit;font-size:17px;padding:0 24px;border:2px solid #e2e9e9;border-radius:32px;background:#f5f8f8;color:inherit;outline:none;margin-bottom:28px}
    input:focus{border-color:#11776d;background:#fff;box-shadow:0 0 0 4px rgba(17,119,109,.15)}
    .pw{position:relative}
    .pw input{padding-right:70px}
    .pw input::-ms-reveal{display:none}
    .eye{position:absolute;right:14px;top:10px;width:44px;height:44px;border:0;background:none;color:#11675f;cursor:pointer;display:grid;place-items:center;border-radius:50%}
    .eye .open,.eye.show .closed{display:none}
    .eye.show .open{display:block}
    .go{width:100%;height:64px;margin-top:4px;font:inherit;font-size:19px;font-weight:700;border:0;border-radius:32px;background:linear-gradient(90deg,#11776d,#125e58);color:#fff;cursor:pointer}
    .go:hover{filter:brightness(1.1)}
    button:focus-visible{outline:3px solid #f2b84b;outline-offset:2px}
    .err{background:#fdecea;color:#a12622;border-radius:12px;padding:12px 16px;margin-bottom:18px}
    @media (max-width:850px){body{grid-template-columns:1fr}.side{padding:28px;gap:24px}.hero h1{font-size:30px}.card{padding:78px 24px 30px}}
  </style>
</head>
<body>
<section class="side">
  <div class="brand">SumiPavi</div>
  <div class="hero">
    <h1>Employee Attendance Management</h1>
    <p>PHP includes, POST form validation, and htmlspecialchars() output protection, with MySQL storage.</p>
  </div>
</section>
<main class="main">
  <div class="card">
    <div class="badge"><svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="7" r="4"/><path d="M2 21a7 7 0 0 1 11-5.7M15 18l2 2 4-4"/></svg></div>
    <h2>Admin Sign In</h2>
    <p class="sub">Sign in to access SumiPavi dashboard</p>
    <?php if ($error !== ''): ?><div class="err" role="alert"><?php echo e($error); ?></div><?php endif; ?>
    <form method="POST" action="login.php">
      <label for="username">Username</label>
      <input id="username" name="username" type="text" autocomplete="username" value="<?php echo e($username); ?>" required />
      <label for="password">Password</label>
      <div class="pw">
        <input id="password" name="password" type="password" autocomplete="current-password" required />
        <button type="button" class="eye" id="eye" aria-label="Show password">
          <svg class="closed" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path d="M4 4l16 16"/></svg>
          <svg class="open" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
        </button>
      </div>
      <button type="submit" class="go">Sign In</button>
    </form>
  </div>
</main>
<script>
  var pw = document.getElementById('password'), eye = document.getElementById('eye');
  eye.addEventListener('click', function () {
    var show = pw.type === 'password';
    pw.type = show ? 'text' : 'password';
    eye.classList.toggle('show', show);
    eye.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
  });
</script>
</body>
</html>

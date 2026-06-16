<?php
// ============================================================
//  login.php
// ============================================================
require_once 'includes/config.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . 'dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields.';
    } elseif (login($username, $password)) {
        header('Location: ' . BASE_URL . 'dashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login – ESTI CGMS</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body.login-page {
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      /* Muted sage/mint background like the screenshot */
      background-color: #c8d8c8;
      padding: 20px;
    }

    /* Card wrapper — white rounded shadow box */
    .login-card {
      width: 340px;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 8px 32px rgba(0,0,0,0.22);
      background: #fff;
    }

    /* ── Hero / top section ── */
    .login-hero {
      position: relative;
      height: 200px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-end;
      padding-bottom: 16px;
      text-align: center;
      overflow: hidden;
      /* School campus background */
      background: url('assets/images/campus.jpg') center/cover no-repeat;
    }

    /* School crest / logo circle */
    .login-logo-circle {
      position: absolute;
      top: 18px;
      left: 50%;
      transform: translateX(-50%);
      width: 68px; height: 68px;
      background: #015b17;
      border: 3px solid #fff;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      z-index: 2;
      box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    }
    .login-logo-circle img {
    width: 150%;
    height: 150%;
    object-fit: cover;
    border-radius: 100%;
}

    .login-logo-circle svg {
      width: 42px; height: 42px;
      fill: #fff;
    }

    .login-hero-text {
      position: relative; z-index: 2;
      color: #fff;
    }

    .login-hero-text h2 {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 0.5px;
      line-height: 1.35;
      text-transform: uppercase;
      text-shadow: 0 1px 3px rgba(0,0,0,0.5);
      color: #015b17;
    }

    .login-hero-text p {
      font-size: 11px;
      font-weight: 400;
      margin-top: 3px;
      opacity: 0.92;
      text-shadow: 0 1px 2px rgba(0,0,0,0.4);
      color: #015b17;
    }

    /* ── Form body ── */
    .login-body {
      padding: 22px 24px 18px;
    }

    .alert-error {
      background: #fff0f0;
      border: 1px solid #f5c6cb;
      color: #c0392b;
      padding: 8px 12px;
      border-radius: 5px;
      font-size: 12.5px;
      margin-bottom: 14px;
    }

    .form-group { margin-bottom: 14px; }

    .form-label {
      display: block;
      font-size: 12px;
      font-weight: 500;
      color: #333;
      margin-bottom: 5px;
    }

    .login-input-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }

    .login-input-icon {
      position: absolute;
      left: 10px;
      color: #888;
      font-size: 13px;
      pointer-events: none;
    }

    .login-input {
      width: 100%;
      padding: 9px 12px 9px 32px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 13px;
      font-family: inherit;
      color: #333;
      outline: none;
      transition: border-color .2s;
      background: #fafafa;
    }

    .login-input:focus { border-color: #1b9a3b; background: #fff; }
    .login-input::placeholder { color: #aaa; }

    /* Eye toggle for password */
    .login-eye-btn {
      position: absolute;
      right: 10px;
      background: none;
      border: none;
      cursor: pointer;
      color: #888;
      font-size: 13px;
      padding: 0;
    }

    /* Remember / Forgot row */
    .login-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 16px;
      font-size: 12px;
    }

    .login-row label {
      display: flex;
      align-items: center;
      gap: 6px;
      cursor: pointer;
      color: #444;
    }

    .login-row a {
      color: #015b17;
      text-decoration: none;
      font-size: 12px;
    }

    .login-row a:hover { text-decoration: underline; }

    /* LOGIN button */
    .btn-login {
      width: 100%;
      padding: 11px;
      background: #015b17;
      color: #fff;
      border: none;
      border-radius: 5px;
      font-size: 14px;
      font-weight: 700;
      letter-spacing: 1.2px;
      cursor: pointer;
      transition: background .2s;
    }

    .btn-login:hover { background: #1b9a3b; }

    .login-footer {
      text-align: center;
      font-size: 10.5px;
      color: #999;
      margin-top: 14px;
    }
  </style>
</head>
<body class="login-page">

<div class="login-card">

  <!-- Hero with campus background -->
  <div class="login-hero">
    <!-- School crest SVG logo -->
    <div class="login-logo-circle">
     <img src="assetss/download.jpg" alt=""> 
      <!-- Shield/crest icon as inline SVG -->
      <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
        <path d="M32 4 L56 14 L56 36 C56 50 44 60 32 62 C20 60 8 50 8 36 L8 14 Z" fill="rgba(255,255,255,0.15)" stroke="#fff" stroke-width="2"/>
        <text x="32" y="32" text-anchor="middle" dominant-baseline="middle" font-size="22" fill="#fff" font-family="serif" font-weight="bold">E</text>
        <path d="M18 42 Q32 48 46 42" fill="none" stroke="#ffd700" stroke-width="1.5"/>
        <circle cx="32" cy="20" r="6" fill="none" stroke="#ffd700" stroke-width="1.5"/>
        <line x1="26" y1="20" x2="38" y2="20" stroke="#ffd700" stroke-width="1"/>
        <line x1="32" y1="14" x2="32" y2="26" stroke="#ffd700" stroke-width="1"/>
      </svg>
    </div>

    <div class="login-hero-text">
      <h2>EDUCATIONAL SYSTEMS<br>TECHNOLOGICAL INSTITUTE</h2>
      <p>College Grading Management System</p>
    </div>
  </div>

  <!-- Form -->
  <div class="login-body">
    <?php if ($error): ?>
      <div class="alert-error"><i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">

      <div class="form-group">
        <label class="form-label">Student ID / Username</label>
        <div class="login-input-wrap">
          <span class="login-input-icon"><i class="fa fa-user"></i></span>
          <input type="text" name="username" class="login-input"
                 placeholder="Enter your Student ID"
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                 autocomplete="username" required>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <div class="login-input-wrap">
          <span class="login-input-icon"><i class="fa fa-lock"></i></span>
          <input type="password" name="password" id="passwordInput" class="login-input"
                 placeholder="Enter your password"
                 autocomplete="current-password" required>
          <button type="button" class="login-eye-btn" onclick="togglePassword()" id="eyeBtn">
            <i class="fa fa-eye" id="eyeIcon"></i>
          </button>
        </div>
      </div>

      <div class="login-row">
        <label>
          <input type="checkbox" name="remember"> Remember me
        </label>
        <a href="#">Forgot password?</a>
      </div>

      <button type="submit" class="btn-login">LOGIN</button>
    </form>

    <div class="login-footer">© 2024 Educational Systems Technological Institute</div>
  </div>
</div>

<script>
function togglePassword() {
  const input = document.getElementById('passwordInput');
  const icon  = document.getElementById('eyeIcon');
  if (input.type === 'password') {
    input.type = 'text';
    icon.className = 'fa fa-eye-slash';
  } else {
    input.type = 'password';
    icon.className = 'fa fa-eye';
  }
}
</script>
</body>
</html>
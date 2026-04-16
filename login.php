<?php
session_start();
if (isset($_SESSION['user_id'])) {
    switch ($_SESSION['role'] ?? '') {
        case 'Administrator':
            header("Location: dashboard_admin.php");
            exit;
        case 'Nurse':
        case 'Doctor':
            header("Location: dashboard_clinical.php");
            exit;
        case 'Clerk':
            header("Location: dashboard_clerk.php");
            exit;
        case 'Lab Department':
            header("Location: dashboard_lab.php");
            exit;
        case 'Pharmacy Department':
            header("Location: dashboard_pharmacy.php");
            exit;
        case 'HTS Department':
            header("Location: dashboard_hts.php");
            exit;
        case 'COW/CRF':
            header("Location: dashboard_cowcrf.php");
            exit;
    }
}
require_once 'includes/helpers.php';

$message = '';
$message_type = 'error';
$login_id = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_id = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($login_id === '' || $password === '') {
        $message = 'Please enter username/email and password.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
        if (!$stmt) {
            $message = 'Database error: unable to prepare login query.';
        } else {
            $stmt->bind_param('ss', $login_id, $login_id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result && $result->num_rows === 1) {
                $user = $result->fetch_assoc();
                if (($user['status'] ?? '') === 'pending') $message = 'Your account is awaiting administrator approval.';
                elseif (($user['status'] ?? '') === 'deactivated') $message = 'Your account has been deactivated.';
                elseif (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['full_name'] = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    header('Location: ' . role_dashboard($user['role']));
                    exit;
                } else $message = 'Invalid password.';
            } else $message = 'User not found.';
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ARMS Login</title>
<link rel="stylesheet" href="assets/css/style.css"><script defer src="assets/js/app.js"></script>
</head>
<body>
<div class="page">
  <aside class="sidebar">
    <div class="brand"><div class="brand-badge">AR</div><div class="brand-text"><h2>ARMS Dashboard</h2><p>ART Retention Monitoring System</p></div></div>
    <div class="menu-title">Access</div>
    <nav class="nav">
      <a href="landing.php"><span>Home</span></a>
      <a href="login.php" class="active"><span>Login</span></a>
      <a href="register.php"><span>Register</span></a>
      <a href="forgot_password.php"><span>Forgot Password</span></a>
    </nav>
    <div class="side-note">Use your approved ARMS account to access your department dashboard. Login supports both username and email stored in the system database.</div>
  </aside>
  <main class="main">
    <div class="shell auth-shell">
      <div class="top-strip"></div>
      <section class="hero-card">
        <div class="hero-logo"><img src="logo1.jpg" alt="MOHCC Logo"></div>
        <div class="hero-center"><h1>ARMS User Login</h1><h3>ART Retention Monitoring System</h3><p>Access clinical, administrative, laboratory, pharmacy, HTS, or follow-up workflows using your approved system credentials.</p></div>
        <div class="hero-icon" style="text-align:right;"><img src="logo2.jpg" alt="System Icon"></div>
      </section>
      <section class="content-grid">
        <div class="card">
          <h2>Login to Account</h2><div class="subhead">Enter your credentials to access the system</div>
          <?php if ($message): ?><div class="message-box <?= e($message_type) ?>"><?= e($message) ?></div><?php endif; ?>
          <form action="login.php" method="POST" autocomplete="off">
            <div class="grid" style="grid-template-columns:1fr;">
              <div><label for="username">Username or Email</label>
              <input type="text" name="fakeuser" style="display:none;">
              <input type="text" name="username" id="username" value="<?= e($login_id) ?>"  autocomplete="off" required>
            </div>
              <div>
                <label for="loginPassword">Password</label>
                <div class="password-wrapper">
                  <input type="password" name="fakepass" style="display:none;">
                  <input type="password" name="password" id="loginPassword" autocomplete="new-password" required>
                  <button type="button" class="show-btn" onclick="togglePassword('loginPassword', this)">Show</button>
                </div>
                <div id="capsLockWarning">Caps Lock is on</div>
              </div>
            </div>
            <div class="options"><a href="forgot_password.php">Forgot Password?</a></div>
            <button type="submit" class="btn">Login</button>
            <div class="bottom-link">No account? <a href="register.php">Register here</a></div>
          </form>
          <div class="footer-note">&copy; 2026 ART Retention Monitoring System</div>
        </div>
        <div class="card">
          <h3>Login Guidance</h3><div class="subhead">Before signing in</div>
          <div class="feature-list">
            <div class="feature-item"><h4>Approval Required</h4><p>Your account must be approved by an administrator before login access is granted.</p></div>
            <div class="feature-item" style="border-left-color:#ef8f00;"><h4>Use Username or Email</h4><p>You can log in using either your saved username or your registered email address.</p></div>
            <div class="feature-item" style="border-left-color:#18a957;"><h4>Role-Based Access</h4><p>After successful login, ARMS redirects you to the correct dashboard based on your department role.</p></div>
          </div>
        </div>
      </section>
    </div>
  </main>
</div>
<script>window.onload = function() {
    document.getElementById("username").value = "";
    document.getElementById("password").value = "";
}
document.addEventListener('DOMContentLoaded', function(){ bindCapsLock('loginPassword','capsLockWarning'); });</script>
</body></html>
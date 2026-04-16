<?php
session_start();
require_once 'includes/helpers.php';
list($message, $message_type) = get_flash();
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ARMS Registration</title>
<link rel="stylesheet" href="assets/css/style.css">
<script defer src="assets/js/app.js"></script>
</head>
<body>
<div class="page">
  <aside class="sidebar">
    <div class="brand"><div class="brand-badge">AR</div><div class="brand-text"><h2>ARMS Dashboard</h2><p>ART Retention Monitoring System</p></div></div>
    <div class="menu-title">Access</div>
    <nav class="nav">
      <a href="landing.php"><span>Home</span></a>
      <a href="login.php"><span>Login</span></a>
      <a href="register.php" class="active"><span>Register</span></a>
      <a href="forgot_password.php"><span>Forgot Password</span></a>
    </nav>
    <div class="side-note">New accounts remain pending until approved by an administrator. Choose the correct department role during registration.</div>
  </aside>
  <main class="main">
    <div class="shell auth-shell">
      <div class="top-strip"></div>
      <section class="hero-card">
        <div class="hero-logo"><img src="logo1.jpg" alt="MOHCC Logo"></div>
        <div class="hero-center">
          <h1>ARMS User Registration</h1><h3>ART Retention Monitoring System</h3>
          <p>Create a system account for clinical, administrative, laboratory, pharmacy, HTS, or follow-up workflows.</p>
        </div>
        <div class="hero-icon" style="text-align:right;"><img src="logo2.jpg" alt="System Icon"></div>
      </section>
      <section class="content-grid">
        <div class="card">
          <h2>Create Account</h2><div class="subhead">Your account will become active after admin approval</div>
          <?php if ($message): ?><div class="message-box <?= e($message_type) ?>"><?= e($message) ?></div><?php endif; ?>
          <form action="connect.php" method="POST" autocomplete="off" id="registerForm">
            <div class="grid">
              <div><label for="first_name">First Name</label><input type="text" name="first_name" id="first_name" required></div>
              <div><label for="last_name">Surname</label><input type="text" name="last_name" id="last_name" required></div>
              <div><label for="username">Username</label><input type="text" name="username" id="username" required></div>
              <div><label for="email">Email</label><input type="email" name="email" id="email" required></div>
              <div><label for="phone">Phone Number</label><input type="text" name="phone" id="phone" required></div>
              <div><label for="role">User Role</label>
                <select name="role" id="role" required>
                  <option value="">Select role</option>
                  <option value="Administrator">Administrator</option>
                  <option value="Nurse">Nurse</option>
                  <option value="Doctor">Doctor</option>
                  <option value="Clerk">Clerk</option>
                  <option value="Lab Department">Lab Department</option>
                  <option value="Pharmacy Department">Pharmacy Department</option>
                  <option value="COW/CRF">COW/CRF</option>
                  <option value="HTS Department">HTS Department</option>
                </select>
              </div>
              <div>
                <label for="password">Password</label>
                <div class="password-wrapper">
                  <input type="password" name="password" id="password" minlength="8" maxlength="20" required>
                  <button type="button" class="show-btn" onclick="togglePassword('password', this)">Show</button>
                </div>
                <div id="strengthMessage"></div><div id="capsLockWarning">Caps Lock is on</div>
              </div>
              <div>
                <label for="confirm_password">Confirm Password</label>
                <div class="password-wrapper">
                  <input type="password" name="confirm_password" id="confirm_password" minlength="8" maxlength="20" required>
                  <button type="button" class="show-btn" onclick="togglePassword('confirm_password', this)">Show</button>
                </div>
                <div id="matchMessage"></div><div id="capsLockWarning2">Caps Lock is on</div>
              </div>
              <div id="passwordError"></div>
            </div>
            <button type="submit" class="btn">Register Account</button>
            <div class="bottom-link">Already have an account? <a href="login.php">Login here</a></div>
          </form>
          <div class="footer-note">&copy; 2026 ART Retention Monitoring System</div>
        </div>
        <div class="card">
          <h3>Registration Guidance</h3><div class="subhead">Before creating an account</div>
          <div class="feature-list">
            <div class="feature-item"><h4>Choose the Correct Role</h4><p>Select the department or staff category that matches your ARMS duties so you receive the right dashboard and notifications.</p></div>
            <div class="feature-item" style="border-left-color:#ef8f00;"><h4>Use a Strong Password</h4><p>Your password must include uppercase, lowercase, number, and special character requirements before submission is allowed.</p></div>
            <div class="feature-item" style="border-left-color:#18a957;"><h4>Approval Required</h4><p>New accounts remain inactive until an administrator reviews and approves them from the ARMS user panel.</p></div>
          </div>
        </div>
      </section>
    </div>
  </main>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('registerForm');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const errorBox = document.getElementById('passwordError');
    const strengthMessage = document.getElementById('strengthMessage');
    const matchMessage = document.getElementById('matchMessage');
    const capsLockWarning = document.getElementById('capsLockWarning');
    const capsLockWarning2 = document.getElementById('capsLockWarning2');
    function checkStrength() {
        const value = password.value;
        const hasLength = value.length >= 8 && value.length <= 20;
        const hasUpper = /[A-Z]/.test(value);
        const hasLower = /[a-z]/.test(value);
        const hasNumber = /[0-9]/.test(value);
        const hasSpecial = /[^A-Za-z0-9]/.test(value);
        let score = 0;
        if (hasLength) score++; if (hasUpper) score++; if (hasLower) score++; if (hasNumber) score++; if (hasSpecial) score++;
        if (value.length === 0) { strengthMessage.textContent = ''; return false; }
        if (score <= 2) { strengthMessage.textContent = 'Password strength: Weak'; strengthMessage.style.color = 'red'; }
        else if (score <= 4) { strengthMessage.textContent = 'Password strength: Medium'; strengthMessage.style.color = '#d97706'; }
        else { strengthMessage.textContent = 'Password strength: Strong'; strengthMessage.style.color = 'green'; }
        return hasLength && hasUpper && hasLower && hasNumber && hasSpecial;
    }
    function validatePasswords() {
        const strongEnough = checkStrength();
        if (confirmPassword.value === '') { matchMessage.textContent=''; errorBox.textContent=''; return strongEnough; }
        if (password.value !== confirmPassword.value) { matchMessage.textContent='Passwords do not match.'; matchMessage.style.color='red'; errorBox.textContent='Passwords do not match.'; return false; }
        matchMessage.textContent='Passwords match.'; matchMessage.style.color='green';
        if (!strongEnough) { errorBox.textContent='Password does not meet all requirements.'; return false; }
        errorBox.textContent=''; return true;
    }
    function handleCapsLock(event, warningBox) {
        warningBox.style.display = (event.getModifierState && event.getModifierState('CapsLock')) ? 'block' : 'none';
    }
    password.addEventListener('input', validatePasswords);
    confirmPassword.addEventListener('input', validatePasswords);
    password.addEventListener('keyup', function(e){ handleCapsLock(e, capsLockWarning); });
    password.addEventListener('keydown', function(e){ handleCapsLock(e, capsLockWarning); });
    confirmPassword.addEventListener('keyup', function(e){ handleCapsLock(e, capsLockWarning2); });
    confirmPassword.addEventListener('keydown', function(e){ handleCapsLock(e, capsLockWarning2); });
    form.addEventListener('submit', function(e){ if (!validatePasswords()) e.preventDefault(); });
});
</script>
</body></html>
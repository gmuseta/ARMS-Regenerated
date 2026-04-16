<?php
session_start();
require_once 'includes/helpers.php';
$message=''; $message_type='error'; $token = $_GET['token'] ?? '';
$reset = null;
if ($token !== '') {
    $reset = fetch_one($conn, "SELECT * FROM password_resets WHERE reset_token = ? ORDER BY id DESC LIMIT 1", [$token], 's');
}
if (!$reset || strtotime($reset['expires_at']) < time()) {
    $message = 'Invalid or expired reset token.';
}
if ($reset && $_SERVER['REQUEST_METHOD']==='POST') {
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if ($password !== $confirm) $message = 'Passwords do not match.';
    elseif (!is_strong_password($password)) $message = 'Password must be 8-20 characters and include uppercase, lowercase, number, and special character.';
    else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param('si', $hash, $reset['user_id']);
        $stmt->execute(); $stmt->close();
        $stmt = $conn->prepare("DELETE FROM password_resets WHERE user_id = ?");
        $stmt->bind_param('i', $reset['user_id']);
        $stmt->execute(); $stmt->close();
        set_flash('Password reset successful. You can now log in.', 'success');
        header('Location: login.php'); exit;
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Reset Password</title><link rel="stylesheet" href="assets/css/style.css"><script defer src="assets/js/app.js"></script></head><body>
<div class="page"><aside class="sidebar"><div class="brand"><div class="brand-badge">AR</div><div class="brand-text"><h2>ARMS Dashboard</h2><p>ART Retention Monitoring System</p></div></div><div class="menu-title">Access</div><nav class="nav"><a href="landing.php"><span>Home</span></a><a href="login.php"><span>Login</span></a><a href="register.php"><span>Register</span></a><a href="forgot_password.php" class="active"><span>Forgot Password</span></a></nav><div class="side-note">Choose a strong new password before completing the reset process.</div></aside>
<main class="main"><div class="shell auth-shell"><div class="top-strip"></div><section class="hero-card"><div class="hero-logo"><img src="logo1.jpg" alt="Logo"></div><div class="hero-center"><h1>Reset Password</h1><h3>Update Your Credentials</h3><p>Set a strong new password for your ARMS account.</p></div><div class="hero-icon" style="text-align:right;"><img src="logo2.jpg" alt="Icon"></div></section><section class="content-grid"><div class="card"><h2>New Password</h2><div class="subhead">Enter and confirm your new password</div><?php if ($message): ?><div class="message-box error"><?= e($message) ?></div><?php endif; ?><form method="POST"><div class="grid"><div><label for="password">Password</label><div class="password-wrapper"><input type="password" name="password" id="password" required><button type="button" class="show-btn" onclick="togglePassword('password', this)">Show</button></div><div id="capsLockWarning">Caps Lock is on</div></div><div><label for="confirm_password">Confirm Password</label><div class="password-wrapper"><input type="password" name="confirm_password" id="confirm_password" required><button type="button" class="show-btn" onclick="togglePassword('confirm_password', this)">Show</button></div><div id="capsLockWarning2">Caps Lock is on</div></div></div><button type="submit" class="btn">Reset Password</button></form></div><div class="card"><h3>Password Requirements</h3><div class="feature-list"><div class="feature-item"><h4>8-20 Characters</h4><p>Use a password between eight and twenty characters long.</p></div><div class="feature-item" style="border-left-color:#ef8f00;"><h4>Complexity Required</h4><p>Include uppercase, lowercase, a number, and a special character.</p></div></div></div></section></div></main></div>
<script>document.addEventListener('DOMContentLoaded',function(){ bindCapsLock('password','capsLockWarning'); bindCapsLock('confirm_password','capsLockWarning2');});</script>
</body></html>
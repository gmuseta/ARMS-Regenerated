<?php
session_start();
require_once 'includes/helpers.php';
$message=''; $message_type='success'; $link='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email = trim($_POST['email'] ?? '');
    if ($email === '') { $message='Please enter your email.'; $message_type='error'; }
    else {
        $user = fetch_one($conn, "SELECT id FROM users WHERE email = ?", [$email], 's');
        if (!$user) { $message='No account found with that email.'; $message_type='error'; }
        else {
            $token = bin2hex(random_bytes(24));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            $stmt = $conn->prepare("INSERT INTO password_resets (user_id, reset_token, expires_at, created_at) VALUES (?,?,?,NOW())");
            $stmt->bind_param('iss', $user['id'], $token, $expires);
            $stmt->execute(); $stmt->close();
            $link = 'http://localhost/Main-Arm/reset_password.php?token=' . $token;
            $message='Reset link generated successfully. Use the link below locally.';
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Forgot Password</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<div class="page"><aside class="sidebar"><div class="brand"><div class="brand-badge">AR</div><div class="brand-text"><h2>ARMS Dashboard</h2><p>ART Retention Monitoring System</p></div></div><div class="menu-title">Access</div><nav class="nav"><a href="landing.php"><span>Home</span></a><a href="login.php"><span>Login</span></a><a href="register.php"><span>Register</span></a><a href="forgot_password.php" class="active"><span>Forgot Password</span></a></nav><div class="side-note">Generate a one-time reset link using the email stored on your ARMS user account.</div></aside>
<main class="main"><div class="shell auth-shell"><div class="top-strip"></div><section class="hero-card"><div class="hero-logo"><img src="logo1.jpg" alt="Logo"></div><div class="hero-center"><h1>Forgot Password</h1><h3>Reset Account Access</h3><p>Use your registered email address to generate a secure reset link.</p></div><div class="hero-icon" style="text-align:right;"><img src="logo2.jpg" alt="Icon"></div></section><section class="content-grid"><div class="card"><h2>Password Reset</h2><div class="subhead">Enter the email attached to your account</div><?php if ($message): ?><div class="message-box <?= e($message_type) ?>"><?= e($message) ?></div><?php endif; ?><form method="POST"><div><label for="email">Registered Email</label><input type="email" name="email" id="email" required></div><button class="btn" type="submit">Generate Reset Link</button></form><?php if ($link): ?><div class="bottom-link" style="margin-top:18px;word-break:break-all;"><a href="<?= e($link) ?>"><?= e($link) ?></a></div><?php endif; ?></div><div class="card"><h3>Security Note</h3><div class="feature-list"><div class="feature-item"><h4>Time Limited</h4><p>Reset links expire after one hour.</p></div><div class="feature-item" style="border-left-color:#ef8f00;"><h4>Single User Match</h4><p>Only the email saved in your user record can generate a reset link.</p></div></div></div></section></div></main></div></body></html>
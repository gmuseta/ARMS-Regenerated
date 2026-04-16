<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ARMS Landing</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="page">
  <aside class="sidebar">
    <div class="brand"><div class="brand-badge">AR</div><div class="brand-text"><h2>ARMS</h2><p>ART Retention Monitoring System</p></div></div>
    <div class="menu-title">Access</div>
    <nav class="nav">
      <a href="landing.php" class="active"><span>Home</span></a>
      <a href="login.php"><span>Login</span></a>
      <a href="register.php"><span>Register</span></a>
      <a href="forgot_password.php"><span>Forgot Password</span></a>
    </nav>
    <div class="side-note">ARMS supports patient registration, appointment follow-up, laboratory workflows, dispensing, notifications, and reporting.</div>
  </aside>
  <main class="main">
    <div class="shell">
      <div class="top-strip"></div>
      <section class="hero-card">
        <div class="hero-logo"><img src="logo1.jpg" alt="MOHCC Logo"></div>
        <div class="hero-center">
          <h1>Welcome to ARMS</h1>
          <h3>ART Retention Monitoring System</h3>
          <p>Access the complete patient retention workflow from one secure platform.</p>
          <p style="margin-top:12px;">
            <a class="btn-soft" href="login.php">Login to System</a>
            <a class="btn-soft" href="register.php" style="margin-left:8px;">Create Account</a>
          </p>
        </div>
        <div class="hero-icon" style="text-align:right;"><img src="logo2.jpg" alt="System Icon"></div>
      </section>
      <section class="grid-4">
        <div class="stat-card"><h4>Patient Care</h4><div class="value blue">Register</div><div class="sub green">Track active clients</div></div>
        <div class="stat-card"><h4>Appointments</h4><div class="value blue">Follow-Up</div><div class="sub orange">Detect missed visits</div></div>
        <div class="stat-card"><h4>Laboratory</h4><div class="value orange">Review</div><div class="sub blue">CD4 and Viral Load</div></div>
        <div class="stat-card"><h4>Pharmacy</h4><div class="value red">Dispense</div><div class="sub green">Medication records</div></div>
      </section>
      <section class="content-grid">
        <div class="card">
          <h3>System Modules</h3><div class="subhead">Core ARMS areas</div>
          <div class="quick-actions">
            <a href="register.php">User Registration</a>
            <a href="login.php">Secure Login</a>
            <a href="patient_management.php">Patient Management</a>
            <a href="appointments.php">Appointments</a>
            <a href="lab_results.php">Lab Results</a>
            <a href="pharmacy.php">Pharmacy</a>
          </div>
        </div>
        <div class="card">
          <h3>Implementation Note</h3><div class="subhead">Database-backed system</div>
          <div class="feature-list">
            <div class="feature-item"><h4>Role Based Access</h4><p>Users are redirected to their dashboards based on the role saved in the users table.</p></div>
            <div class="feature-item" style="border-left-color:#18a957;"><h4>Notification Flow</h4><p>Unread alerts, appointment flags, and module badges are generated from live database records.</p></div>
          </div>
        </div>
      </section>
    </div>
  </main>
</div>
</body></html>
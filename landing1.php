<?php
session_start();

if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'] ?? '';

    switch ($role) {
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
        default:
            header("Location: login.php");
            exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ARMS Landing</title>
  <style>
    * { box-sizing: border-box; font-family: Arial, sans-serif; }
    body {
      margin: 0;
      min-height: 100vh;
      background: linear-gradient(90deg, #4f7fdd 0%, #3f88dd 35%, #31a5d5 72%, #27b8ad 100%);
      color: #16324f;
    }
    .page {
      min-height: 100vh;
      display: grid;
      grid-template-columns: 280px 1fr;
    }
    .sidebar {
      background: linear-gradient(180deg, #123e6b, #0b2f52);
      color: white;
      padding: 18px 16px;
      display: flex;
      flex-direction: column;
    }
    .brand {
      display:flex;
      align-items:center;
      gap:12px;
      padding:10px 8px 18px;
      border-bottom:1px solid rgba(255,255,255,0.12);
      margin-bottom:14px;
    }
    .brand-badge {
      width:42px;
      height:42px;
      border-radius:12px;
      background:rgba(255,255,255,0.14);
      display:flex;
      align-items:center;
      justify-content:center;
      font-weight:bold;
      font-size:20px;
    }
    .brand-text h2 { margin:0; font-size:15px; line-height:1.2; }
    .brand-text p { margin:4px 0 0; font-size:11px; opacity:0.8; line-height:1.3; }
    .menu-title {
      font-size:11px;
      letter-spacing:1px;
      text-transform:uppercase;
      color:rgba(255,255,255,0.7);
      margin:12px 8px 8px;
    }
    .nav a {
      display:block;
      text-decoration:none;
      color:white;
      padding:12px 12px;
      margin:6px 0;
      border-radius:12px;
      font-size:14px;
      transition:0.2s ease;
    }
    .nav a:hover, .nav a.active {
      background: rgba(255,255,255,0.14);
    }
    .side-note {
      margin-top:auto;
      background:rgba(255,255,255,0.08);
      border-radius:16px;
      padding:16px;
      font-size:13px;
      line-height:1.6;
      color:rgba(255,255,255,0.9);
    }
    .main { padding:14px; }
    .shell { max-width:1280px; margin:0 auto; }
    .top-strip {
      height:10px;
      border-radius:14px;
      background:linear-gradient(90deg, #2b6cb0, #25b6a5);
      margin-bottom:14px;
    }
    .hero-card {
      background:#f3f5f7;
      border-radius:18px;
      padding:18px;
      display:grid;
      grid-template-columns:110px 1fr 90px;
      align-items:center;
      gap:16px;
      box-shadow:0 5px 16px rgba(10,35,66,0.08);
      margin-bottom:14px;
    }
    .hero-logo img, .hero-icon img {
      width:56px;
      height:56px;
      object-fit:contain;
      border-radius:12px;
      background:white;
      padding:6px;
      box-shadow:0 4px 10px rgba(0,0,0,0.08);
    }
    .hero-center { text-align:center; }
    .hero-center h1 { margin:0; font-size:21px; color:#112d4e; }
    .hero-center h3 { margin:4px 0 10px; font-size:14px; font-weight:normal; color:#4d6580; }
    .hero-center p { margin:0; font-size:13px; color:#65809d; }
    .content-grid { display:grid; grid-template-columns:1.2fr 0.8fr; gap:14px; }
    .card {
      background:#f3f5f7;
      border-radius:18px;
      padding:18px;
      box-shadow:0 5px 16px rgba(10,35,66,0.08);
    }
    .card h2, .card h3 { margin:0; color:#112d4e; }
    .subhead { margin:6px 0 18px; font-size:13px; color:#67819d; }

    .feature-list { display:grid; gap:12px; }
    .feature-item {
      background:#edf1f5;
      border-radius:12px;
      padding:14px;
      border-left:4px solid #0b4f94;
    }
    .feature-item h4 { margin:0 0 6px; color:#16324f; font-size:15px; }
    .feature-item p { margin:0; color:#5f748b; font-size:13px; line-height:1.5; }

    .action-stack {
      display:grid;
      gap:14px;
    }
    .action-link {
      display:block;
      text-decoration:none;
      background:#0f4c81;
      color:white;
      text-align:center;
      padding:16px;
      border-radius:12px;
      font-size:16px;
      font-weight:bold;
    }
    .action-link:hover {
      background:#0b3b63;
    }
    .action-link.soft {
      background:#edf1f5;
      color:#16324f;
      border:1px solid #d5dde7;
    }
    .footer-note {
      margin-top:16px;
      color:#58708f;
      font-size:13px;
      text-align:center;
    }
    @media (max-width:980px) {
      .page { grid-template-columns:1fr; }
      .content-grid { grid-template-columns:1fr; }
    }
    @media (max-width:760px) {
      .hero-card { grid-template-columns:1fr; text-align:center; }
    }
  </style>
</head>
<body>
  <div class="page">
    <aside class="sidebar">
      <div class="brand">
        <div class="brand-badge">AR</div>
        <div class="brand-text">
          <h2>ARMS Dashboard</h2>
          <p>ART Retention Monitoring System</p>
        </div>
      </div>

      <div class="menu-title">Access</div>
      <nav class="nav">
        <a href="landing.php" class="active">Home</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
        <a href="forgot_password.php">Forgot Password</a>
      </nav>

      <div class="side-note">
        ARMS supports patient registration, appointment tracking, laboratory review, dispensing workflows, notifications, and retention monitoring in one coordinated system.
      </div>
    </aside>

    <main class="main">
      <div class="shell">
        <div class="top-strip"></div>

        <section class="hero-card">
          <div class="hero-logo"><img src="logo1.jpg" alt="MOHCC Logo"></div>
          <div class="hero-center">
            <h1>Welcome to ARMS</h1>
            <h3>ART Retention Monitoring System</h3>
            <p>Securely manage care workflows, patient follow-up, lab coordination, pharmacy processes, and role-based department access.</p>
          </div>
          <div class="hero-icon" style="text-align:right;"><img src="logo2.jpg" alt="System Icon"></div>
        </section>

        <section class="content-grid">
          <div class="card">
            <h2>System Overview</h2>
            <div class="subhead">Core services available in ARMS</div>

            <div class="feature-list">
              <div class="feature-item">
                <h4>Patient Management</h4>
                <p>Register new patients, maintain ART records, and manage transfer in or transfer out workflows.</p>
              </div>

              <div class="feature-item" style="border-left-color:#ef8f00;">
                <h4>Appointment and Retention Tracking</h4>
                <p>Monitor scheduled visits, identify missed appointments, trace defaulters, and support return to care.</p>
              </div>

              <div class="feature-item" style="border-left-color:#18a957;">
                <h4>Laboratory and Pharmacy Workflow</h4>
                <p>Coordinate lab orders, results, prescriptions, dispensing records, and notifications between departments.</p>
              </div>
            </div>

            <div class="footer-note">
              Choose a path on the right to continue.
            </div>
          </div>

          <div class="card">
            <h3>Quick Access</h3>
            <div class="subhead">Enter the system</div>

            <div class="action-stack">
              <a class="action-link" href="login.php">Login as Staff</a>
              <a class="action-link soft" href="register.php">Register New User</a>
              <a class="action-link soft" href="forgot_password.php">Forgot Password</a>
            </div>
          </div>
        </section>
      </div>
    </main>
  </div>
</body>
</html>
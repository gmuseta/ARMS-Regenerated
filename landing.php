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
  <title>ARMS Landing Page</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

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
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 8px 18px;
      border-bottom: 1px solid rgba(255,255,255,0.12);
      margin-bottom: 14px;
    }

    .brand-badge {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      background: rgba(255,255,255,0.14);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      font-size: 20px;
    }

    .brand-text h2 {
      margin: 0;
      font-size: 20px;
      line-height: 1.2;
      text-align: center;
    }

    .brand-text p {
      margin: 4px 0 0;
      font-size: 11px;
      opacity: 1;
      line-height: 1.3;
    }

    .menu-title {
      font-size: 11px;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: rgba(255,255,255,0.7);
      margin: 12px 8px 8px;
    }

    .nav a {
      display: block;
      text-decoration: none;
      color: white;
      padding: 12px 12px;
      margin: 6px 0;
      border-radius: 12px;
      font-size: 14px;
      transition: 0.2s ease;
    }

    .nav a:hover,
    .nav a.active {
      background: rgba(255,255,255,0.14);
    }

    .side-note {
      margin-top: auto;
      background: rgba(255,255,255,0.08);
      border-radius: 16px;
      padding: 16px;
      font-size: 13px;
      line-height: 1.6;
      color: rgba(255,255,255,0.9);
    }

    .main {
      padding: 14px;
    }

    .shell {
      max-width: 1280px;
      margin: 0 auto;
    }

    .top-strip {
      height: 10px;
      border-radius: 14px;
      background: linear-gradient(90deg, #2b6cb0, #25b6a5);
      margin-bottom: 14px;
    }

    .hero-card {
      background: #f3f5f7;
      border-radius: 18px;
      padding: 18px;
      display: grid;
      grid-template-columns: 110px 1fr 90px;
      align-items: center;
      gap: 16px;
      box-shadow: 0 5px 16px rgba(10,35,66,0.08);
      margin-bottom: 14px;
    }

    .hero-logo img,
    .hero-icon img {
      width: 100px;
      height: 100px;
      object-fit: contain;
      border-radius: 12px;
      background: white;
      padding: 6px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }

    .hero-center {
      text-align: center;
    }

    .hero-center h1 {
      margin: 0;
      font-size: 28px;
      color: #112d4e;
    }

    .hero-center h3 {
      margin: 6px 0 10px;
      font-size: 15px;
      font-weight: normal;
      color: #4d6580;
    }

    .hero-center p {
      margin: 0;
      font-size: 14px;
      color: #65809d;
      line-height: 1.6;
    }

    .hero-actions {
      margin-top: 16px;
    }

    .btn-soft {
      display: inline-block;
      text-decoration: none;
      background: #dbe6f1;
      color: #123e6b;
      border-radius: 10px;
      padding: 10px 16px;
      font-size: 13px;
      font-weight: bold;
      margin: 4px;
    }

    .content-grid {
      display: grid;
      grid-template-columns: 1.2fr 0.8fr;
      gap: 14px;
      margin-bottom: 14px;
    }

    .card {
      background: #f3f5f7;
      border-radius: 18px;
      padding: 18px;
      box-shadow: 0 5px 16px rgba(10,35,66,0.08);
    }

    .card h2,
    .card h3 {
      margin: 0;
      color: #112d4e;
    }

    .subhead {
      margin: 8px 0 18px;
      font-size: 14px;
      color: #67819d;
      line-height: 1.7;
    }

    .highlight-box {
      background: #f8fbfd;
      border-left: 6px solid #25b6a5;
      border-radius: 14px;
      padding: 16px;
      margin-bottom: 18px;
      font-size: 14px;
      color: #16324f;
      line-height: 1.6;
      box-shadow: 0 4px 12px rgba(10,35,66,0.05);
    }

    .feature-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    .feature-item {
      background: #edf1f5;
      border-radius: 14px;
      padding: 16px;
      border-left: 6px solid #0b4f94;
      min-height: 130px;
    }

    .feature-item h4 {
      margin: 0 0 10px;
      color: #0b4f94;
      font-size: 16px;
    }

    .feature-item p {
      margin: 0;
      color: #5f748b;
      font-size: 14px;
      line-height: 1.6;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-top: 14px;
    }

    .stat-card {
      background: #edf1f5;
      border-radius: 14px;
      padding: 16px;
      box-shadow: inset 0 0 0 1px rgba(180,190,205,0.35);
    }

    .stat-card h4 {
      margin: 0 0 6px;
      color: #607a97;
      font-size: 14px;
      font-weight: normal;
    }

    .stat-card .value {
      font-size: 26px;
      font-weight: bold;
      color: #0b4f94;
      margin-bottom: 4px;
    }

    .stat-card .sub {
      font-size: 13px;
      color: #58708f;
    }

    .action-stack {
      display: grid;
      gap: 14px;
      margin-bottom: 20px;
    }

    .action-link {
      display: block;
      text-decoration: none;
      text-align: center;
      padding: 16px;
      border-radius: 12px;
      font-size: 16px;
      font-weight: bold;
    }

    .action-primary {
      background: #0f4c81;
      color: white;
    }

    .action-primary:hover {
      background: #0b3b63;
    }

    .action-secondary {
      background: #edf1f5;
      color: #16324f;
      border: 1px solid #d5dde7;
    }

    .action-secondary:hover {
      background: #e5ecf2;
    }

    .info-list {
      display: grid;
      gap: 12px;
    }

    .info-item {
      background: #edf1f5;
      border-radius: 12px;
      padding: 14px;
      border-left: 4px solid #ef8f00;
    }

    .info-item h4 {
      margin: 0 0 6px;
      color: #16324f;
      font-size: 15px;
    }

    .info-item p {
      margin: 0;
      color: #5f748b;
      font-size: 13px;
      line-height: 1.5;
    }

    .footer-note {
      margin-top: 16px;
      color: #58708f;
      font-size: 13px;
      text-align: center;
    }

    @media (max-width: 980px) {
      .page {
        grid-template-columns: 1fr;
      }

      .content-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 760px) {
      .hero-card {
        grid-template-columns: 1fr;
        text-align: center;
      }

      .feature-grid,
      .stats-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="page">
    <aside class="sidebar">
      <div class="brand">
        <div class="brand-badge"></div>
        <div class="brand-text">
          <h2>MOHCC</h2>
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
        ARMS helps healthcare facilities coordinate patient care, appointment follow-up, laboratory review, pharmacy updates, and role-based access in one integrated platform.
      </div>
    </aside>

    <main class="main">
      <div class="shell">
        <div class="top-strip"></div>

        <section class="hero-card">
          <div class="hero-logo">
            <img src="logo1.jpg" alt="MOHCC Logo">
          </div>

          <div class="hero-center">
            <h1>Welcome to ARMS</h1>
            <h3>ART Retention Monitoring System</h3>
            <p>
              The ART Retention Monitoring System helps clinics and health facilities manage
              patient registration, appointments, follow-up, laboratory coordination, pharmacy
              updates, and retention monitoring in one secure platform.
            </p>

            
          </div>

          <div class="hero-icon" style="text-align:right;">
            <img src="logo2.jpg" alt="System Icon">
          </div>
        </section>

        <section class="content-grid">
          <div class="card">
            <h2>System Overview</h2>
            <div class="subhead">
              ARMS is designed to support patient-centered HIV care management by improving visibility,
              coordination, and follow-up across key service departments.
            </div>

            <div class="highlight-box">
              ARMS supports administrators and healthcare staff by making it easier to track patients,
              reduce missed appointments, and improve communication between departments.
            </div>

            <div class="feature-grid">
              <div class="feature-item">
                <h4>Patient Tracking</h4>
                <p>
                  Monitor registration, appointments, missed visits, and retention status to support continuity of care.
                </p>
              </div>

              <div class="feature-item" style="border-left-color:#1e6bb8;">
                <h4>Lab Coordination</h4>
                <p>
                  Support ordering, returning, and reviewing patient laboratory results across departments.
                </p>
              </div>

              <div class="feature-item" style="border-left-color:#0f9d58;">
                <h4>Pharmacy Support</h4>
                <p>
                  Improve prescription flow and medication dispensing updates throughout the system.
                </p>
              </div>

              <div class="feature-item" style="border-left-color:#8b5cf6;">
                <h4>Role-Based Access</h4>
                <p>
                  Allow each department to access tools and data relevant to its responsibilities securely.
                </p>
              </div>
            </div>

            <div class="stats-grid">
              <div class="stat-card">
                <h4>Core Focus</h4>
                <div class="value">ART</div>
                <div class="sub">Retention, follow-up, and continuity of care</div>
              </div>

              <div class="stat-card">
                <h4>Departments</h4>
                <div class="value">7+</div>
                <div class="sub">Clinical, Lab, Pharmacy, HTS, Clerk, COW/CRF, Admin</div>
              </div>
            </div>

            <div class="footer-note">
              Use the quick access options to continue into the system.
            </div>
          </div>

          <div class="card">
            <h3>Quick Access</h3>
            <div class="subhead">Choose how you want to proceed</div>

            <div class="action-stack">
              <a class="action-link action-primary" href="login.php">Login as Staff</a>
              <a class="action-link action-secondary" href="register.php">Register New User</a>
              <a class="action-link action-secondary" href="forgot_password.php">Forgot Password</a>
            </div>

            <h3 style="margin-top:10px;">User Guidance</h3>
            <div class="subhead">Before entering the system</div>

            <div class="info-list">
              <div class="info-item">
                <h4>Approved Access</h4>
                <p>
                  Newly registered users must be approved by an administrator before they can log in.
                </p>
              </div>

              <div class="info-item" style="border-left-color:#18a957;">
                <h4>Department Dashboards</h4>
                <p>
                  After login, users are redirected to role-specific dashboards based on their assigned department.
                </p>
              </div>

              <div class="info-item" style="border-left-color:#0b4f94;">
                <h4>Secure Platform</h4>
                <p>
                  ARMS centralizes sensitive care workflows in one secure environment for better coordination and accountability.
                </p>
              </div>
            </div>
          </div>
        </section>
      </div>
    </main>
  </div>
</body>
</html>
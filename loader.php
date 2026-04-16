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
            header("Location: landing.php");
            exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ARMS Loading...</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      margin: 0;
      min-height: 100vh;
      background: linear-gradient(135deg, #4f8ec7, #39c0a8);
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
      position: relative;
      opacity: 1;
      transition: opacity 0.9s ease;
    }

    body.fade-out {
      opacity: 0;
    }

    .bg-bubble {
      position: absolute;
      border-radius: 50%;
      background: rgba(255,255,255,0.08);
      animation: floatBubble 10s infinite ease-in-out;
    }

    .bubble1 {
      width: 180px;
      height: 180px;
      top: 8%;
      left: 8%;
      animation-delay: 0s;
    }

    .bubble2 {
      width: 120px;
      height: 120px;
      bottom: 10%;
      left: 15%;
      animation-delay: 2s;
    }

    .bubble3 {
      width: 220px;
      height: 220px;
      top: 15%;
      right: 10%;
      animation-delay: 1s;
    }

    .bubble4 {
      width: 140px;
      height: 140px;
      bottom: 8%;
      right: 18%;
      animation-delay: 3s;
    }

    @keyframes floatBubble {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-18px); }
    }

    .loader-container {
      width: 100%;
      max-width: 460px;
      background: rgba(243, 243, 243, 0.97);
      border-radius: 24px;
      padding: 34px 28px;
      text-align: center;
      box-shadow: 0 15px 40px rgba(0,0,0,0.22);
      position: relative;
      z-index: 2;
      backdrop-filter: blur(8px);
      transform: scale(1);
      transition: transform 0.9s ease, opacity 0.9s ease;
    }

    body.fade-out .loader-container {
      transform: scale(1.04);
      opacity: 0;
    }

    .logo-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 18px;
    }

    .logo-row img {
      width: 68px;
      height: 68px;
      object-fit: contain;
      background: white;
      padding: 5px;
      border-radius: 10px;
    }

    .logo-title {
      flex: 1;
      text-align: center;
      padding: 0 10px;
      color: #0f4c81;
      font-size: 20px;
      font-weight: bold;
      line-height: 1.3;
    }

    .loader-visual {
      position: relative;
      width: 130px;
      height: 130px;
      margin: 16px auto 20px;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .pulse-ring {
      position: absolute;
      border: 3px solid rgba(15, 76, 129, 0.25);
      border-radius: 50%;
      animation: pulseRing 2.4s infinite;
    }

    .pulse-ring.one {
      width: 70px;
      height: 70px;
      animation-delay: 0s;
    }

    .pulse-ring.two {
      width: 90px;
      height: 90px;
      animation-delay: 0.5s;
    }

    .pulse-ring.three {
      width: 110px;
      height: 110px;
      animation-delay: 1s;
    }

    @keyframes pulseRing {
      0% {
        transform: scale(0.8);
        opacity: 0.9;
      }
      100% {
        transform: scale(1.25);
        opacity: 0;
      }
    }

    .spinner {
      width: 74px;
      height: 74px;
      border-radius: 50%;
      border: 6px solid #d8e6f2;
      border-top: 6px solid #0f4c81;
      border-right: 6px solid #39c0a8;
      animation: spin 1s linear infinite;
      display: flex;
      justify-content: center;
      align-items: center;
      background: white;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      position: relative;
      z-index: 2;
    }

    .spinner-center {
      font-size: 28px;
      color: #0f4c81;
      animation: heartbeat 1.2s infinite;
    }

    @keyframes spin {
      100% { transform: rotate(360deg); }
    }

    @keyframes heartbeat {
      0%, 100% { transform: scale(1); }
      25% { transform: scale(1.12); }
      50% { transform: scale(0.96); }
      75% { transform: scale(1.08); }
    }

    h2 {
      margin: 8px 0 8px;
      color: #0b1b4d;
      font-size: 28px;
    }

    .subtitle {
      margin: 0 0 18px;
      color: #58708f;
      font-size: 14px;
      line-height: 1.6;
    }

    .progress-area {
      margin-top: 18px;
    }

    .progress-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 8px;
      font-size: 14px;
      color: #0f4c81;
      font-weight: bold;
    }

    .progress-bar {
      width: 100%;
      height: 14px;
      background: #dbe4ee;
      border-radius: 12px;
      overflow: hidden;
      position: relative;
    }

    .progress-fill {
      height: 100%;
      width: 0%;
      border-radius: 12px;
      background: linear-gradient(90deg, #0f4c81, #39c0a8);
      transition: width 0.18s ease;
      position: relative;
    }

    .progress-fill::after {
      content: "";
      position: absolute;
      top: 0;
      right: 0;
      width: 32px;
      height: 100%;
      background: rgba(255,255,255,0.35);
      filter: blur(4px);
    }

    .status-box {
      margin-top: 16px;
      background: #eef5fb;
      border: 1px solid #d7e4ef;
      border-radius: 14px;
      padding: 14px;
      text-align: left;
      min-height: 58px;
    }

    .status-label {
      font-size: 12px;
      color: #58708f;
      margin-bottom: 4px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .status-text {
      color: #0f4c81;
      font-size: 15px;
      font-weight: bold;
    }

    .dots::after {
      content: "";
      animation: dots 1.4s infinite;
    }

    @keyframes dots {
      0% { content: ""; }
      33% { content: "."; }
      66% { content: ".."; }
      100% { content: "..."; }
    }

    .footer-note {
      margin-top: 18px;
      font-size: 13px;
      color: #6c7c90;
      line-height: 1.5;
    }

    @media (max-width: 520px) {
      .loader-container {
        margin: 14px;
        padding: 28px 20px;
      }

      .logo-row {
        flex-direction: column;
        gap: 10px;
      }

      .logo-title {
        padding: 0;
      }

      h2 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>

  <div class="bg-bubble bubble1"></div>
  <div class="bg-bubble bubble2"></div>
  <div class="bg-bubble bubble3"></div>
  <div class="bg-bubble bubble4"></div>

  <div class="loader-container">
    <div class="logo-row">
      <img src="logo1.jpg" alt="Left Logo">
      <div class="logo-title">ART Retention Monitoring System</div>
      <img src="logo2.jpg" alt="Right Logo">
    </div>

    <div class="loader-visual">
      <div class="pulse-ring one"></div>
      <div class="pulse-ring two"></div>
      <div class="pulse-ring three"></div>

      <div class="spinner">
        <div class="spinner-center">+</div>
      </div>
    </div>

    <h2>Loading ARMS</h2>
    <p class="subtitle">
      Please wait while the system prepares secure access, user services, and monitoring modules.
    </p>

    <div class="progress-area">
      <div class="progress-top">
        <span>System startup</span>
        <span id="percent">0%</span>
      </div>

      <div class="progress-bar">
        <div class="progress-fill" id="progressBar"></div>
      </div>
    </div>

    <div class="status-box">
      <div class="status-label">Current step</div>
      <div class="status-text" id="statusText">Initializing system<span class="dots"></span></div>
    </div>

    <div class="footer-note" id="footerNote">
      Preparing a safe and coordinated environment for patient tracking and staff access.
    </div>
  </div>

  <script>
    let progress = 0;
    let hasRedirected = false;

    const progressBar = document.getElementById("progressBar");
    const percentText = document.getElementById("percent");
    const statusText = document.getElementById("statusText");
    const footerNote = document.getElementById("footerNote");

    const steps = [
      {
        status: "Initializing system",
        note: "Preparing a safe and coordinated environment for patient tracking and staff access."
      },
      {
        status: "Connecting to database",
        note: "Establishing access to core records and user authentication services."
      },
      {
        status: "Loading patient modules",
        note: "Preparing registration, appointments, and retention monitoring tools."
      },
      {
        status: "Loading department services",
        note: "Starting laboratory, pharmacy, HTS, and notification workflows."
      },
      {
        status: "Preparing dashboards",
        note: "Finalizing role-based pages and system navigation."
      },
      {
        status: "System ready",
        note: "Opening the ARMS landing page."
      }
    ];

    const totalTime = 6500;
    const intervalTime = 100;
    const stepSize = 100 / (totalTime / intervalTime);

    function updateStatus(progressValue) {
      if (progressValue < 20) {
        statusText.innerHTML = steps[0].status + '<span class="dots"></span>';
        footerNote.textContent = steps[0].note;
      } else if (progressValue < 40) {
        statusText.innerHTML = steps[1].status + '<span class="dots"></span>';
        footerNote.textContent = steps[1].note;
      } else if (progressValue < 60) {
        statusText.innerHTML = steps[2].status + '<span class="dots"></span>';
        footerNote.textContent = steps[2].note;
      } else if (progressValue < 80) {
        statusText.innerHTML = steps[3].status + '<span class="dots"></span>';
        footerNote.textContent = steps[3].note;
      } else if (progressValue < 100) {
        statusText.innerHTML = steps[4].status + '<span class="dots"></span>';
        footerNote.textContent = steps[4].note;
      } else {
        statusText.textContent = steps[5].status;
        footerNote.textContent = steps[5].note;
      }
    }

    function fadeAndRedirect() {
      if (hasRedirected) return;
      hasRedirected = true;
      document.body.classList.add("fade-out");

      setTimeout(() => {
        window.location.href = "landing.php";
      }, 900);
    }

    const interval = setInterval(() => {
      progress += stepSize;

      if (progress >= 100) {
        progress = 100;
        clearInterval(interval);
      }

      progressBar.style.width = progress + "%";
      percentText.textContent = Math.round(progress) + "%";
      updateStatus(progress);

      if (progress === 100) {
        setTimeout(() => {
          fadeAndRedirect();
        }, 500);
      }
    }, intervalTime);
  </script>

</body>
</html>
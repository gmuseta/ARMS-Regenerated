<?php
require_once __DIR__ . '/../config/db.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function current_full_name() {
    return $_SESSION['full_name'] ?? 'User';
}

function current_role() {
    return $_SESSION['role'] ?? '';
}

function role_dashboard($role) {
    switch ($role) {
        case 'Administrator': return 'dashboard_admin.php';
        case 'Nurse':
        case 'Doctor': return 'dashboard_clinical.php';
        case 'Clerk': return 'dashboard_clerk.php';
        case 'Lab Department': return 'dashboard_lab.php';
        case 'Pharmacy Department': return 'dashboard_pharmacy.php';
        case 'HTS Department': return 'dashboard_hts.php';
        case 'COW/CRF': return 'dashboard_cowcrf.php';
        default: return 'dashboard_admin.php';
    }
}

function set_flash($message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

function get_flash() {
    $message = $_SESSION['message'] ?? '';
    $type = $_SESSION['message_type'] ?? 'success';
    unset($_SESSION['message'], $_SESSION['message_type']);
    return [$message, $type];
}

function scalar_query(mysqli $conn, $sql, $params = [], $types = '') {
    $stmt = $conn->prepare($sql);
    if (!$stmt) return 0;
    if ($params) $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_row() : null;
    $stmt->close();
    return $row ? (int)$row[0] : 0;
}

function scalar_float_query(mysqli $conn, $sql, $params = [], $types = '') {
    $stmt = $conn->prepare($sql);
    if (!$stmt) return 0.0;
    if ($params) $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_row() : null;
    $stmt->close();
    return $row ? (float)$row[0] : 0.0;
}

function fetch_all(mysqli $conn, $sql, $params = [], $types = '') {
    $stmt = $conn->prepare($sql);
    if (!$stmt) return [];
    if ($params) $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($result && ($row = $result->fetch_assoc())) {
        $rows[] = $row;
    }
    $stmt->close();
    return $rows;
}

function fetch_one(mysqli $conn, $sql, $params = [], $types = '') {
    $rows = fetch_all($conn, $sql, $params, $types);
    return $rows[0] ?? null;
}

function is_strong_password($password) {
    return (bool)preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{8,20}$/', $password);
}

function unread_notification_count(mysqli $conn, $role) {
    if ($role === 'Administrator') {
        return scalar_query($conn, "SELECT COUNT(*) FROM notifications WHERE read_status = 'Unread'");
    }
    if ($role === 'Nurse' || $role === 'Doctor') {
        return scalar_query($conn, "SELECT COUNT(*) FROM notifications WHERE recipient_role IN ('Nurse','Doctor') AND read_status = 'Unread'");
    }
    return scalar_query($conn, "SELECT COUNT(*) FROM notifications WHERE recipient_role = ? AND read_status = 'Unread'", [$role], 's');
}

function recent_notifications(mysqli $conn, $limit = 5, $role = null) {
    $limit = max(1, (int)$limit);
    if ($role && $role !== 'Administrator') {
        if ($role === 'Nurse' || $role === 'Doctor') {
            return fetch_all($conn,
                "SELECT * FROM notifications WHERE recipient_role IN ('Nurse','Doctor') ORDER BY created_at DESC LIMIT $limit");
        }
        return fetch_all($conn,
            "SELECT * FROM notifications WHERE recipient_role = ? ORDER BY created_at DESC LIMIT $limit",
            [$role], 's');
    }
    return fetch_all($conn, "SELECT * FROM notifications ORDER BY created_at DESC LIMIT $limit");
}

function metric_map(mysqli $conn, $role) {
    $today = date('Y-m-d');
    $activeClients = scalar_query($conn, "SELECT COUNT(*) FROM patients WHERE status = 'Active'");
    $apptsToday = scalar_query($conn, "SELECT COUNT(*) FROM appointments WHERE appointment_date = ?", [$today], 's');
    $defaulters = scalar_query($conn, "SELECT COUNT(*) FROM appointments WHERE status = 'Missed' AND DATEDIFF(CURDATE(), appointment_date) >= 7 AND DATEDIFF(CURDATE(), appointment_date) < 28");
    $ltf = scalar_query($conn, "SELECT COUNT(*) FROM appointments WHERE status = 'Missed' AND DATEDIFF(CURDATE(), appointment_date) >= 28");
    $lowCD4 = scalar_query($conn, "SELECT COUNT(*) FROM lab_tests WHERE test_type = 'CD4' AND numeric_result IS NOT NULL AND numeric_result < 200");
    $highVl = scalar_query($conn, "SELECT COUNT(*) FROM lab_tests WHERE test_type = 'Viral Load' AND numeric_result IS NOT NULL AND numeric_result >= 1000");
    $pendingLab = scalar_query($conn, "SELECT COUNT(*) FROM lab_tests WHERE result_status = 'Pending'");
    $pendingDispense = scalar_query($conn, "SELECT COUNT(*) FROM prescriptions WHERE dispensing_status IN ('Pending','Prescribed')");
    $preArt = scalar_query($conn, "SELECT COUNT(*) FROM patients WHERE current_phase = 'Pre-ART'");
    $pendingApprovals = scalar_query($conn, "SELECT COUNT(*) FROM users WHERE status = 'pending'");
    $totalPatients = scalar_query($conn, "SELECT COUNT(*) FROM patients");
    $unread = unread_notification_count($conn, $role);

    return [
        'active_clients' => $activeClients,
        'appointments_today' => $apptsToday,
        'defaulters' => $defaulters,
        'lost_to_follow_up' => $ltf,
        'low_cd4' => $lowCD4,
        'high_vl' => $highVl,
        'pending_lab' => $pendingLab,
        'pending_dispense' => $pendingDispense,
        'pre_art' => $preArt,
        'pending_approvals' => $pendingApprovals,
        'total_patients' => $totalPatients,
        'unread_notifications' => $unread
    ];
}

function monthly_counts(mysqli $conn, $table, $dateColumn = 'created_at', $months = 6) {
    $allowedTables = ['patients','appointments','lab_tests','prescriptions','notifications','users'];
    if (!in_array($table, $allowedTables, true)) return [];
    $months = max(1, (int)$months);
    $start = date('Y-m-01', strtotime('-' . ($months - 1) . ' months'));
    $sql = "SELECT DATE_FORMAT($dateColumn, '%Y-%m') AS ym, COUNT(*) AS total FROM $table WHERE $dateColumn >= ? GROUP BY ym ORDER BY ym ASC";
    $stmt = $conn->prepare($sql);
    if (!$stmt) return [];
    $stmt->bind_param('s', $start);
    $stmt->execute();
    $result = $stmt->get_result();
    $map = [];
    while ($result && ($row = $result->fetch_assoc())) {
        $map[$row['ym']] = (int)$row['total'];
    }
    $stmt->close();
    $out = [];
    for ($i = $months - 1; $i >= 0; $i--) {
        $ym = date('Y-m', strtotime('-' . $i . ' months'));
        $out[] = ['label' => date('M', strtotime($ym . '-01')), 'value' => $map[$ym] ?? 0, 'ym' => $ym];
    }
    return $out;
}

function sparkline_svg(array $points, $stroke = '#0b4f94', $fill = 'rgba(11,79,148,0.10)') {
    if (!$points) return '';
    $width = 700; $height = 250; $left = 35; $right = 610; $top = 35; $bottom = 200;
    $values = array_map(function ($p) { return (int)($p['value'] ?? 0); }, $points);
    $max = max(max($values), 1);
    $step = count($points) > 1 ? ($right - $left) / (count($points) - 1) : 0;
    $poly = []; $fillPoints = []; $labels = ''; $circles = '';
    foreach ($points as $i => $point) {
        $x = $left + ($i * $step);
        $y = $bottom - ((($point['value'] ?? 0) / $max) * ($bottom - $top));
        $poly[] = sprintf('%.1f,%.1f', $x, $y);
        $fillPoints[] = sprintf('%.1f,%.1f', $x, $y);
        $labels .= '<text x="' . $x . '" y="242" font-size="12" text-anchor="middle" fill="#5f748b">' . e($point['label']) . '</text>';
        $circles .= '<circle cx="' . $x . '" cy="' . $y . '" r="5" fill="' . e($stroke) . '" />';
    }
    $fillPoints[] = sprintf('%d,%d', $right, 250);
    $fillPoints[] = sprintf('%d,%d', $left, 250);
    return '<svg class="chart-svg" viewBox="0 0 ' . $width . ' ' . $height . '" preserveAspectRatio="none">
      <polyline fill="' . e($fill) . '" stroke="none" points="' . implode(' ', $fillPoints) . '" />
      <polyline fill="none" stroke="' . e($stroke) . '" stroke-width="3" points="' . implode(' ', $poly) . '" />
      ' . $circles . $labels . '</svg>';
}

function nav_for_role($role, mysqli $conn) {
    $metrics = metric_map($conn, $role);
    $base = [];
    switch ($role) {
        case 'Administrator':
            $base = [
                'Dashboard' => ['dashboard_admin.php', null],
                'Users / Staff' => ['approve_users.php', $metrics['pending_approvals']],
                'Patient Management' => ['patient_management.php', null],
                'Appointments' => ['appointments.php?status=Missed', $metrics['defaulters']],
                'Lab Results' => ['lab_results.php?filter=pending', $metrics['pending_lab']],
                'Pharmacy' => ['pharmacy.php?status=Pending', $metrics['pending_dispense']],
                'Notifications' => ['notifications.php?filter=Unread', $metrics['unread_notifications']],
                'Reports' => ['reports.php', null],
            ];
            break;
        case 'Nurse':
        case 'Doctor':
            $base = [
                'Dashboard' => ['dashboard_clinical.php', null],
                'Patient Management' => ['patient_management.php', null],
                'Appointments' => ['appointments.php?status=Missed', $metrics['defaulters']],
                'Lab Results' => ['lab_results.php?filter=high_vl', $metrics['high_vl']],
                'Pharmacy' => ['pharmacy.php', null],
                'Notifications' => ['notifications.php?filter=Unread', $metrics['unread_notifications']],
                'Reports' => ['reports.php', null],
            ];
            break;
        case 'Clerk':
            $base = [
                'Dashboard' => ['dashboard_clerk.php', null],
                'Patient Management' => ['patient_management.php', $metrics['total_patients']],
                'Appointments' => ['appointments.php?status=Missed', $metrics['defaulters']],
                'Notifications' => ['notifications.php?filter=Unread', $metrics['unread_notifications']],
                'Back Capturing' => ['eback.php', null],
            ];
            break;
        case 'Lab Department':
            $base = [
                'Dashboard' => ['dashboard_lab.php', null],
                'Lab Results' => ['lab_results.php?filter=pending', $metrics['pending_lab']],
                'Notifications' => ['notifications.php?filter=Unread', $metrics['unread_notifications']],
            ];
            break;
        case 'Pharmacy Department':
            $base = [
                'Dashboard' => ['dashboard_pharmacy.php', null],
                'Pharmacy' => ['pharmacy.php?status=Pending', $metrics['pending_dispense']],
                'Notifications' => ['notifications.php?filter=Unread', $metrics['unread_notifications']],
            ];
            break;
        case 'HTS Department':
            $base = [
                'Dashboard' => ['dashboard_hts.php', null],
                'Patient Management' => ['patient_management.php?phase=Pre-ART', $metrics['pre_art']],
                'Notifications' => ['notifications.php?filter=Unread', $metrics['unread_notifications']],
            ];
            break;
        case 'COW/CRF':
            $base = [
                'Dashboard' => ['dashboard_cowcrf.php', null],
                'Appointments' => ['appointments.php?status=Missed', $metrics['defaulters']],
                'Notifications' => ['notifications.php?filter=Unread', $metrics['unread_notifications']],
            ];
            break;
        default:
            $base = ['Dashboard' => ['dashboard_admin.php', null]];
    }
    $base['Logout'] = ['logout.php', null];
    return $base;
}

function render_layout($title, $heroTitle, $heroSubtitle, $heroText, $content) {
    global $conn;
    $role = current_role();
    $nav = nav_for_role($role, $conn);
    $metrics = metric_map($conn, $role);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script defer src="assets/js/app.js"></script>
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
    <div class="menu-title">Main Menu</div>
    <nav class="nav">
      <?php foreach ($nav as $label => $info): [$href, $badge] = $info; ?>
        <a href="<?= e($href) ?>" class="<?= basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)) === basename($href) ? 'active' : '' ?>">
          <span><?= e($label) ?></span>
          <?php if ($badge !== null && (int)$badge > 0): ?><span class="badge"><?= (int)$badge ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="side-note">
      Logged in as <strong><?= e(current_full_name()) ?></strong><br>
      Role: <?= e($role) ?><br>
      Unread notifications: <strong><?= (int)$metrics['unread_notifications'] ?></strong>
    </div>
  </aside>
  <main class="main">
    <div class="shell">
      <div class="top-strip"></div>
      <div class="topbar">
        <span class="welcome-pill">Welcome, <?= e(current_full_name()) ?></span>
        <a class="chip-link" href="notifications.php?filter=Unread">Unread Notifications <span class="badge" style="background:#dbe6f1;color:#123e6b;"><?= (int)$metrics['unread_notifications'] ?></span></a>
      </div>
      <section class="hero-card">
        <div class="hero-logo"><img src="logo1.jpg" alt="Logo"></div>
        <div class="hero-center">
          <h1><?= e($heroTitle) ?></h1>
          <h3><?= e($heroSubtitle) ?></h3>
          <p><?= e($heroText) ?></p>
        </div>
        <div class="hero-icon" style="text-align:right;"><img src="logo2.jpg" alt="Icon"></div>
      </section>
      <?= $content ?>
    </div>
  </main>
</div>
</body>
</html>
<?php
}

function appointment_flag_update(mysqli $conn) {
    $rows = fetch_all($conn, "SELECT id, patient_id, appointment_date, status FROM appointments WHERE appointment_date < CURDATE() AND status IN ('Scheduled','Missed')");
    foreach ($rows as $row) {
        $days = (int)((strtotime(date('Y-m-d')) - strtotime($row['appointment_date'])) / 86400);
        if ($days < 1) continue;
        if ($row['status'] === 'Scheduled') {
            $stmt = $conn->prepare("UPDATE appointments SET status = 'Missed' WHERE id = ?");
            $stmt->bind_param('i', $row['id']);
            $stmt->execute();
            $stmt->close();
        }
        $thresholds = [1 => '24 Hours', 3 => '3 Days', 7 => '7 Days', 14 => '14 Days', 21 => '21 Days', 28 => '28 Days'];
        foreach ($thresholds as $num => $label) {
            if ($days >= $num) {
                $exists = scalar_query($conn, "SELECT COUNT(*) FROM appointment_flags WHERE appointment_id = ? AND flag_label = ?", [$row['id'], $label], 'is');
                if ($exists === 0) {
                    $stmt = $conn->prepare("INSERT INTO appointment_flags (appointment_id, patient_id, flag_label, days_missed, created_at) VALUES (?, ?, ?, ?, NOW())");
                    $stmt->bind_param('iisi', $row['id'], $row['patient_id'], $label, $days);
                    $stmt->execute();
                    $stmt->close();
                    $message = 'Appointment flag created: ' . $label . ' for patient ID ' . $row['patient_id'];
                    $stmt2 = $conn->prepare("INSERT INTO notifications (patient_id, recipient_role, message, read_status, created_at) VALUES (?, 'COW/CRF', ?, 'Unread', NOW())");
                    $stmt2->bind_param('is', $row['patient_id'], $message);
                    $stmt2->execute();
                    $stmt2->close();
                }
            }
        }
    }
}
?>
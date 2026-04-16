<?php
require_once 'includes/auth_check.php';
require_once 'includes/helpers.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $patient_id = (int)($_POST['patient_id'] ?? 0);
    $test_type = trim($_POST['test_type'] ?? '');
    $numeric_result = ($_POST['numeric_result'] ?? '') !== '' ? (float)$_POST['numeric_result'] : null;
    $text_result = trim($_POST['text_result'] ?? '');
    $result_status = trim($_POST['result_status'] ?? 'Pending');
    $notes = trim($_POST['notes'] ?? '');
    if ($patient_id > 0 && $test_type !== '') {
        $stmt = $conn->prepare("INSERT INTO lab_tests (patient_id, test_type, numeric_result, text_result, result_status, notes, created_at, result_date) VALUES (?,?,?,?,?,?,NOW(), IF(?='Issued', CURDATE(), NULL))");
        $stmt->bind_param('isdssss', $patient_id, $test_type, $numeric_result, $text_result, $result_status, $notes, $result_status);
        $stmt->execute(); $stmt->close();
        $msg = 'Lab test ' . $test_type . ' recorded for patient ID ' . $patient_id . ' with status ' . $result_status;
        $recipient = $result_status === 'Issued' ? 'Nurse' : 'Lab Department';
        $stmt = $conn->prepare("INSERT INTO notifications (patient_id, recipient_role, message, read_status, created_at) VALUES (?, ?, ?, 'Unread', NOW())");
        $stmt->bind_param('iss', $patient_id, $recipient, $msg);
        $stmt->execute(); $stmt->close();
        set_flash('Lab record saved successfully.', 'success');
    } else set_flash('Patient and test type are required.', 'error');
    header('Location: lab_results.php'); exit;
}
$filter = $_GET['filter'] ?? '';
$query = "SELECT l.*, p.oi_art_number, p.first_name, p.last_name FROM lab_tests l JOIN patients p ON p.id=l.patient_id WHERE 1=1";
$params=[]; $types='';
if ($filter === 'pending') $query .= " AND l.result_status = 'Pending'";
if ($filter === 'high_vl') $query .= " AND l.test_type = 'Viral Load' AND l.numeric_result >= 1000";
$query .= " ORDER BY l.id DESC";
$rows = fetch_all($conn, $query, $params, $types);
ob_start();
?>
<div class="card">
  <h2>Enter / Review Laboratory Results</h2>
  <?php [$flash,$flashType]=get_flash(); if($flash): ?><div class="message-box <?= e($flashType) ?>"><?= e($flash) ?></div><?php endif; ?>
  <form method="POST">
    <div class="grid">
      <div><label>Patient</label><select name="patient_id" required><option value="">Select patient</option><?php foreach(fetch_all($conn,"SELECT id, oi_art_number, first_name, last_name FROM patients ORDER BY id DESC") as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['oi_art_number'].' - '.$p['first_name'].' '.$p['last_name']) ?></option><?php endforeach; ?></select></div>
      <div><label>Test Type</label><select name="test_type"><option>CD4</option><option>Viral Load</option><option>TB LAM</option><option>Serum CRAG</option></select></div>
      <div><label>Numeric Result</label><input type="number" step="0.01" name="numeric_result"></div>
      <div><label>Text Result</label><input type="text" name="text_result"></div>
      <div><label>Result Status</label><select name="result_status"><option>Pending</option><option>Issued</option></select></div>
      <div style="grid-column:1/-1;"><label>Notes</label><textarea name="notes"></textarea></div>
    </div>
    <button class="btn" type="submit">Save Result</button>
  </form>
</div>
<div class="table-wrap" style="margin-top:14px;">
  <table><tr><th>Patient</th><th>Test</th><th>Numeric</th><th>Text</th><th>Status</th><th>Date</th></tr>
  <?php foreach($rows as $r): ?><tr><td><?= e($r['oi_art_number'].' - '.$r['first_name'].' '.$r['last_name']) ?></td><td><?= e($r['test_type']) ?></td><td><?= e($r['numeric_result']) ?></td><td><?= e($r['text_result']) ?></td><td><?= e($r['result_status']) ?></td><td><?= e($r['result_date'] ?: $r['created_at']) ?></td></tr><?php endforeach; if(!$rows): ?><tr><td colspan="6">No laboratory records found.</td></tr><?php endif; ?></table>
</div>
<?php
$content = ob_get_clean();
render_layout('Lab Results', 'Lab Results', 'Laboratory Workflow', 'Record test requests and results, including pending and high viral load follow-up.', $content);
?>
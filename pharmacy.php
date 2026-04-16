<?php
require_once 'includes/auth_check.php';
require_once 'includes/helpers.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $patient_id = (int)($_POST['patient_id'] ?? 0);
    $med = trim($_POST['medication'] ?? '');
    $qty = (int)($_POST['quantity'] ?? 0);
    $status = trim($_POST['dispensing_status'] ?? 'Pending');
    $notes = trim($_POST['notes'] ?? '');
    if ($patient_id > 0 && $med !== '') {
        $stmt = $conn->prepare("INSERT INTO prescriptions (patient_id, medication, quantity, dispensing_status, notes, created_at, dispensed_at) VALUES (?,?,?,?,?,NOW(), IF(?='Dispensed', NOW(), NULL))");
        $stmt->bind_param('isisss', $patient_id, $med, $qty, $status, $notes, $status);
        $stmt->execute(); $stmt->close();
        $recipient = $status === 'Dispensed' ? 'Doctor' : 'Pharmacy Department';
        $msg = 'Prescription ' . $med . ' for patient ID ' . $patient_id . ' is now ' . $status;
        $stmt = $conn->prepare("INSERT INTO notifications (patient_id, recipient_role, message, read_status, created_at) VALUES (?, ?, ?, 'Unread', NOW())");
        $stmt->bind_param('iss', $patient_id, $recipient, $msg);
        $stmt->execute(); $stmt->close();
        set_flash('Prescription saved successfully.', 'success');
    } else set_flash('Patient and medication are required.', 'error');
    header('Location: pharmacy.php'); exit;
}
$statusFilter = $_GET['status'] ?? '';
$rows = fetch_all($conn, "SELECT pr.*, p.oi_art_number, p.first_name, p.last_name FROM prescriptions pr JOIN patients p ON p.id=pr.patient_id WHERE (?='' OR pr.dispensing_status=?) ORDER BY pr.id DESC", [$statusFilter,$statusFilter], 'ss');
ob_start();
?>
<div class="card">
  <h2>Dispense Medication</h2>
  <?php [$flash,$flashType]=get_flash(); if($flash): ?><div class="message-box <?= e($flashType) ?>"><?= e($flash) ?></div><?php endif; ?>
  <form method="POST">
    <div class="grid">
      <div><label>Patient</label><select name="patient_id" required><option value="">Select patient</option><?php foreach(fetch_all($conn,"SELECT id, oi_art_number, first_name, last_name FROM patients ORDER BY id DESC") as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['oi_art_number'].' - '.$p['first_name'].' '.$p['last_name']) ?></option><?php endforeach; ?></select></div>
      <div><label>Medication</label><input type="text" name="medication" required></div>
      <div><label>Quantity</label><input type="number" name="quantity" min="1" value="1"></div>
      <div><label>Dispensing Status</label><select name="dispensing_status"><option>Pending</option><option>Prescribed</option><option>Dispensed</option><option>Out of Stock</option></select></div>
      <div style="grid-column:1/-1;"><label>Notes</label><textarea name="notes"></textarea></div>
    </div>
    <button class="btn" type="submit">Save Dispensing Record</button>
  </form>
</div>
<div class="table-wrap" style="margin-top:14px;">
  <table><tr><th>Patient</th><th>Medication</th><th>Qty</th><th>Status</th><th>Created</th></tr>
  <?php foreach($rows as $r): ?><tr><td><?= e($r['oi_art_number'].' - '.$r['first_name'].' '.$r['last_name']) ?></td><td><?= e($r['medication']) ?></td><td><?= (int)$r['quantity'] ?></td><td><?= e($r['dispensing_status']) ?></td><td><?= e($r['created_at']) ?></td></tr><?php endforeach; if(!$rows): ?><tr><td colspan="5">No pharmacy records found.</td></tr><?php endif; ?></table>
</div>
<?php
$content = ob_get_clean();
render_layout('Pharmacy', 'Pharmacy Dispensing', 'Medication Issue and Tracking', 'Record prescriptions, dispensing actions, and pending pharmacy queues.', $content);
?>
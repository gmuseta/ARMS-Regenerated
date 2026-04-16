<?php
require_once 'includes/auth_check.php';
require_once 'includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_patient'])) {
        $id = (int)($_POST['patient_id'] ?? 0);
        $oi = trim($_POST['oi_art_number'] ?? '');
        $first = trim($_POST['first_name'] ?? '');
        $last = trim($_POST['last_name'] ?? '');
        $gender = trim($_POST['gender'] ?? '');
        $phase = trim($_POST['current_phase'] ?? 'Pre-ART');
        $status = trim($_POST['status'] ?? 'Active');
        $phone = trim($_POST['phone'] ?? '');
        $notes = trim($_POST['notes'] ?? '');
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE patients SET oi_art_number=?, first_name=?, last_name=?, gender=?, current_phase=?, status=?, phone=?, notes=? WHERE id=?");
            $stmt->bind_param('ssssssssi', $oi, $first, $last, $gender, $phase, $status, $phone, $notes, $id);
        } else {
            $stmt = $conn->prepare("INSERT INTO patients (oi_art_number, first_name, last_name, gender, current_phase, status, phone, notes, created_at) VALUES (?,?,?,?,?,?,?,?,NOW())");
            $stmt->bind_param('ssssssss', $oi, $first, $last, $gender, $phase, $status, $phone, $notes);
        }
        if ($stmt->execute()) set_flash('Patient record saved successfully.', 'success');
        else set_flash('Failed to save patient: ' . $stmt->error, 'error');
        $stmt->close();
        header('Location: patient_management.php'); exit;
    }
    if (isset($_POST['save_transfer'])) {
        $patient_id = (int)($_POST['transfer_patient_id'] ?? 0);
        $type = trim($_POST['transfer_type'] ?? 'Transfer In');
        $facility = trim($_POST['facility_name'] ?? '');
        $notes = trim($_POST['transfer_notes'] ?? '');
        if ($patient_id > 0 && $facility !== '') {
            $stmt = $conn->prepare("INSERT INTO patient_transfers (patient_id, transfer_type, facility_name, notes, created_at) VALUES (?,?,?,?,NOW())");
            $stmt->bind_param('isss', $patient_id, $type, $facility, $notes);
            $stmt->execute(); $stmt->close();
            $status = $type === 'Transfer Out' ? 'Transfer Out' : 'Transfer In';
            $stmt = $conn->prepare("UPDATE patients SET transfer_status = ? WHERE id = ?");
            $stmt->bind_param('si', $status, $patient_id);
            $stmt->execute(); $stmt->close();
            $msg = $type . ' recorded for patient ID ' . $patient_id . ' to/from ' . $facility;
            $stmt = $conn->prepare("INSERT INTO notifications (patient_id, recipient_role, message, read_status, created_at) VALUES (?, 'Administrator', ?, 'Unread', NOW())");
            $stmt->bind_param('is', $patient_id, $msg);
            $stmt->execute(); $stmt->close();
            set_flash('Transfer saved successfully.', 'success');
        } else set_flash('Select a patient and facility for the transfer.', 'error');
        header('Location: patient_management.php'); exit;
    }
}
$edit = null;
if (isset($_GET['edit'])) {
    $edit = fetch_one($conn, "SELECT * FROM patients WHERE id = ?", [(int)$_GET['edit']], 'i');
}
$phaseFilter = $_GET['phase'] ?? '';
$search = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM patients WHERE 1=1";
$params=[]; $types='';
if ($phaseFilter !== '') { $sql .= " AND current_phase = ?"; $params[]=$phaseFilter; $types.='s'; }
if ($search !== '') { $sql .= " AND (oi_art_number LIKE ? OR first_name LIKE ? OR last_name LIKE ?)"; $like='%'.$search.'%'; $params[]=$like;$params[]=$like;$params[]=$like; $types.='sss'; }
$sql .= " ORDER BY id DESC";
$patients = fetch_all($conn, $sql, $params, $types);
$transfers = fetch_all($conn, "SELECT t.*, p.oi_art_number, p.first_name, p.last_name FROM patient_transfers t JOIN patients p ON p.id=t.patient_id ORDER BY t.id DESC LIMIT 10");
ob_start();
?>
<div class="card">
  <h2><?= $edit ? 'Edit Patient' : 'Register / Update Patient' ?></h2>
  <div class="subhead">Create or modify ARMS patient records</div>
  <?php [$flash,$flashType]=get_flash(); if($flash): ?><div class="message-box <?= e($flashType) ?>"><?= e($flash) ?></div><?php endif; ?>
  <form method="POST">
    <input type="hidden" name="patient_id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="grid">
      <div><label>OI ART Number</label><input type="text" name="oi_art_number" value="<?= e($edit['oi_art_number'] ?? '') ?>" required></div>
      <div><label>First Name</label><input type="text" name="first_name" value="<?= e($edit['first_name'] ?? '') ?>" required></div>
      <div><label>Surname</label><input type="text" name="last_name" value="<?= e($edit['last_name'] ?? '') ?>" required></div>
      <div><label>Gender</label><select name="gender"><option value="">Select gender</option><option <?= (($edit['gender'] ?? '')==='Male')?'selected':'' ?>>Male</option><option <?= (($edit['gender'] ?? '')==='Female')?'selected':'' ?>>Female</option></select></div>
      <div><label>Current Phase</label><select name="current_phase"><option <?= (($edit['current_phase'] ?? '')==='Pre-ART')?'selected':'' ?>>Pre-ART</option><option <?= (($edit['current_phase'] ?? '')==='ART')?'selected':'' ?>>ART</option></select></div>
      <div><label>Status</label><select name="status"><option <?= (($edit['status'] ?? 'Active')==='Active')?'selected':'' ?>>Active</option><option <?= (($edit['status'] ?? '')==='Inactive')?'selected':'' ?>>Inactive</option></select></div>
      <div><label>Phone Number</label><input type="text" name="phone" value="<?= e($edit['phone'] ?? '') ?>"></div>
      <div><label>Transfer Status</label><input type="text" value="<?= e($edit['transfer_status'] ?? 'None') ?>" disabled></div>
      <div style="grid-column:1/-1;"><label>Notes</label><textarea name="notes"><?= e($edit['notes'] ?? '') ?></textarea></div>
    </div>
    <button class="btn" type="submit" name="save_patient">Save Patient Record</button>
  </form>
</div>

<div class="content-grid" style="margin-top:14px;">
  <div class="card">
    <h3>Search Patients</h3>
    <form method="GET" class="filters">
      <div><label>Search</label><input type="text" name="q" value="<?= e($search) ?>"></div>
      <div><label>Phase</label><select name="phase"><option value="">All</option><option value="Pre-ART" <?= $phaseFilter==='Pre-ART'?'selected':'' ?>>Pre-ART</option><option value="ART" <?= $phaseFilter==='ART'?'selected':'' ?>>ART</option></select></div>
      <div style="align-self:end;"><button class="mini-btn" type="submit">Apply</button></div>
      <div style="align-self:end;"><a class="mini-btn" href="patient_management.php">Reset</a></div>
    </form>
    <div class="table-wrap">
      <table><tr><th>ID</th><th>OI ART</th><th>Name</th><th>Phase</th><th>Status</th><th>Transfer</th><th>Action</th></tr>
      <?php foreach($patients as $p): ?><tr><td><?= (int)$p['id'] ?></td><td><?= e($p['oi_art_number']) ?></td><td><?= e($p['first_name'].' '.$p['last_name']) ?></td><td><?= e($p['current_phase']) ?></td><td><?= e($p['status']) ?></td><td><?= e($p['transfer_status']) ?></td><td><a class="mini-btn" href="patient_management.php?edit=<?= (int)$p['id'] ?>">Edit</a></td></tr><?php endforeach; if(!$patients): ?><tr><td colspan="7">No patient records found.</td></tr><?php endif; ?></table>
    </div>
  </div>

  <div class="card">
    <h3>Transfer In / Out</h3>
    <form method="POST">
      <div class="grid">
        <div><label>Patient</label><select name="transfer_patient_id" required><option value="">Select patient</option><?php foreach(fetch_all($conn,"SELECT id, oi_art_number, first_name, last_name FROM patients ORDER BY id DESC LIMIT 100") as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['oi_art_number'].' - '.$p['first_name'].' '.$p['last_name']) ?></option><?php endforeach; ?></select></div>
        <div><label>Transfer Type</label><select name="transfer_type"><option>Transfer In</option><option>Transfer Out</option></select></div>
        <div><label>Facility Name</label><input type="text" name="facility_name" required></div>
        <div style="grid-column:1/-1;"><label>Notes</label><textarea name="transfer_notes"></textarea></div>
      </div>
      <button class="btn" type="submit" name="save_transfer">Save Transfer</button>
    </form>
    <div class="table-wrap" style="margin-top:16px;">
      <table><tr><th>Date</th><th>Patient</th><th>Type</th><th>Facility</th></tr>
      <?php foreach($transfers as $t): ?><tr><td><?= e($t['created_at']) ?></td><td><?= e($t['oi_art_number'].' - '.$t['first_name'].' '.$t['last_name']) ?></td><td><?= e($t['transfer_type']) ?></td><td><?= e($t['facility_name']) ?></td></tr><?php endforeach; if(!$transfers): ?><tr><td colspan="4">No transfer history available.</td></tr><?php endif; ?></table>
    </div>
  </div>
</div>
<?php
$content = ob_get_clean();
render_layout('Patient Management', 'Patient Management', 'Registration and Care Tracking', 'Register new clients, update existing records, and capture transfer activity.', $content);
?>
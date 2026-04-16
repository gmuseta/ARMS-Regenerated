<?php
require_once 'includes/auth_check.php';
require_once 'includes/helpers.php';
appointment_flag_update($conn);

if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (isset($_POST['save_appointment'])) {
        $id = (int)($_POST['appointment_id'] ?? 0);
        $patient_id = (int)($_POST['patient_id'] ?? 0);
        $date = $_POST['appointment_date'] ?? '';
        $status = $_POST['status'] ?? 'Scheduled';
        $notes = trim($_POST['notes'] ?? '');
        if ($patient_id > 0 && $date !== '') {
            if ($id > 0) {
                $stmt = $conn->prepare("UPDATE appointments SET patient_id=?, appointment_date=?, status=?, notes=? WHERE id=?");
                $stmt->bind_param('isssi', $patient_id, $date, $status, $notes, $id);
            } else {
                $stmt = $conn->prepare("INSERT INTO appointments (patient_id, appointment_date, status, notes, created_at) VALUES (?,?,?,?,NOW())");
                $stmt->bind_param('isss', $patient_id, $date, $status, $notes);
            }
            $stmt->execute(); $stmt->close();
            set_flash('Appointment saved successfully.', 'success');
        } else set_flash('Patient and appointment date are required.', 'error');
        header('Location: appointments.php'); exit;
    }
    if (isset($_POST['mark_completed'])) {
        $id = (int)$_POST['mark_completed'];
        $stmt = $conn->prepare("UPDATE appointments SET status='Completed' WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute(); $stmt->close();
        set_flash('Appointment marked as completed.', 'success');
        header('Location: appointments.php'); exit;
    }
}
$edit = isset($_GET['edit']) ? fetch_one($conn, "SELECT * FROM appointments WHERE id = ?", [(int)$_GET['edit']], 'i') : null;
$statusFilter = $_GET['status'] ?? '';
$rows = fetch_all($conn, "SELECT a.*, p.oi_art_number, p.first_name, p.last_name, af.flag_label
                          FROM appointments a
                          JOIN patients p ON p.id = a.patient_id
                          LEFT JOIN appointment_flags af ON af.id = (SELECT id FROM appointment_flags x WHERE x.appointment_id = a.id ORDER BY x.id DESC LIMIT 1)
                          WHERE (? = '' OR a.status = ?)
                          ORDER BY a.appointment_date DESC", [$statusFilter, $statusFilter], 'ss');
ob_start();
?>
<div class="card">
  <h2><?= $edit ? 'Edit Appointment' : 'Schedule Appointment' ?></h2>
  <?php [$flash,$flashType]=get_flash(); if($flash): ?><div class="message-box <?= e($flashType) ?>"><?= e($flash) ?></div><?php endif; ?>
  <form method="POST">
    <input type="hidden" name="appointment_id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="grid">
      <div><label>Patient</label><select name="patient_id" required><option value="">Select patient</option><?php foreach(fetch_all($conn,"SELECT id, oi_art_number, first_name, last_name FROM patients ORDER BY id DESC") as $p): ?><option value="<?= (int)$p['id'] ?>" <?= ((int)($edit['patient_id'] ?? 0)===(int)$p['id'])?'selected':'' ?>><?= e($p['oi_art_number'].' - '.$p['first_name'].' '.$p['last_name']) ?></option><?php endforeach; ?></select></div>
      <div><label>Appointment Date</label><input type="date" name="appointment_date" value="<?= e($edit['appointment_date'] ?? '') ?>" required></div>
      <div><label>Status</label><select name="status"><option <?= (($edit['status'] ?? '')==='Scheduled')?'selected':'' ?>>Scheduled</option><option <?= (($edit['status'] ?? '')==='Completed')?'selected':'' ?>>Completed</option><option <?= (($edit['status'] ?? '')==='Missed')?'selected':'' ?>>Missed</option></select></div>
      <div style="grid-column:1/-1;"><label>Notes</label><textarea name="notes"><?= e($edit['notes'] ?? '') ?></textarea></div>
    </div>
    <button class="btn" type="submit" name="save_appointment">Save Appointment</button>
  </form>
</div>
<div class="table-wrap" style="margin-top:14px;">
  <table><tr><th>Patient</th><th>Date</th><th>Status</th><th>Current Flag</th><th>Action</th></tr>
  <?php foreach($rows as $r): ?><tr><td><?= e($r['oi_art_number'].' - '.$r['first_name'].' '.$r['last_name']) ?></td><td><?= e($r['appointment_date']) ?></td><td><?= e($r['status']) ?></td><td><?= e($r['flag_label'] ?? 'None') ?></td><td><a class="mini-btn" href="appointments.php?edit=<?= (int)$r['id'] ?>">Edit</a> <form method="POST" style="display:inline;"><button class="mini-btn" type="submit" name="mark_completed" value="<?= (int)$r['id'] ?>">Mark Completed</button></form></td></tr><?php endforeach; if(!$rows): ?><tr><td colspan="5">No appointments found.</td></tr><?php endif; ?></table>
</div>
<?php
$content = ob_get_clean();
render_layout('Appointments', 'Appointments', 'Scheduling and Follow-Up', 'Manage appointment dates, missed visits, completion status, and overdue flagging.', $content);
?>
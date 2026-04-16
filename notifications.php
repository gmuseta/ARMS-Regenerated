<?php
require_once 'includes/auth_check.php';
require_once 'includes/helpers.php';

$role = current_role();
if (isset($_GET['mark']) && in_array($_GET['mark'], ['read','unread'], true) && isset($_GET['id'])) {
    $state = $_GET['mark'] === 'read' ? 'Read' : 'Unread';
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("UPDATE notifications SET read_status=?, read_at=IF(?='Read', NOW(), NULL) WHERE id=?");
    $stmt->bind_param('ssi', $state, $state, $id);
    $stmt->execute(); $stmt->close();
    header('Location: notifications.php'); exit;
}
if (isset($_GET['mark_all']) && $_GET['mark_all']==='read') {
    if ($role === 'Administrator') {
        $conn->query("UPDATE notifications SET read_status='Read', read_at=NOW() WHERE read_status='Unread'");
    } elseif ($role === 'Nurse' || $role === 'Doctor') {
        $conn->query("UPDATE notifications SET read_status='Read', read_at=NOW() WHERE recipient_role IN ('Nurse','Doctor') AND read_status='Unread'");
    } else {
        $stmt = $conn->prepare("UPDATE notifications SET read_status='Read', read_at=NOW() WHERE recipient_role = ? AND read_status='Unread'");
        $stmt->bind_param('s', $role); $stmt->execute(); $stmt->close();
    }
    header('Location: notifications.php'); exit;
}
$filter = $_GET['filter'] ?? '';
$search = trim($_GET['q'] ?? '');
$sql = "SELECT n.*, p.oi_art_number, p.first_name, p.last_name
        FROM notifications n
        LEFT JOIN patients p ON p.id = n.patient_id WHERE 1=1";
$params=[]; $types='';
if ($role !== 'Administrator') {
    if ($role === 'Nurse' || $role === 'Doctor') $sql .= " AND n.recipient_role IN ('Nurse','Doctor')";
    else { $sql .= " AND n.recipient_role = ?"; $params[]=$role; $types.='s'; }
}
if ($filter === 'Unread') { $sql .= " AND n.read_status='Unread'"; }
if ($search !== '') { $sql .= " AND (n.message LIKE ? OR p.oi_art_number LIKE ? OR p.first_name LIKE ? OR p.last_name LIKE ?)"; $like='%'.$search.'%'; array_push($params,$like,$like,$like,$like); $types.='ssss'; }
$sql .= " ORDER BY n.id DESC";
$rows = fetch_all($conn, $sql, $params, $types);
ob_start();
?>
<div class="card">
  <h2>Notifications</h2>
  <div class="subhead">Role-aware alerts with read and unread controls</div>
  <div class="filters">
    <form method="GET" style="display:contents;">
      <div><label>Search</label><input type="text" name="q" value="<?= e($search) ?>"></div>
      <div><label>Status</label><select name="filter"><option value="">All</option><option value="Unread" <?= $filter==='Unread'?'selected':'' ?>>Unread</option></select></div>
      <div style="align-self:end;"><button class="mini-btn" type="submit">Apply</button></div>
      <div style="align-self:end;"><a class="mini-btn" href="notifications.php?mark_all=read">Mark Visible as Read</a></div>
    </form>
  </div>
</div>
<div class="table-wrap">
  <table><tr><th>Date</th><th>Recipient</th><th>Patient</th><th>Message</th><th>Read</th><th>Action</th></tr>
  <?php foreach($rows as $r): ?><tr><td><?= e($r['created_at']) ?></td><td><?= e($r['recipient_role']) ?></td><td><?= e(trim(($r['oi_art_number'] ?? '').' '.($r['first_name'] ?? '').' '.($r['last_name'] ?? ''))) ?></td><td><?= e($r['message']) ?></td><td><?= e($r['read_status']) ?></td><td><?php if($r['read_status']==='Unread'): ?><a class="mini-btn" href="notifications.php?mark=read&id=<?= (int)$r['id'] ?>">Mark Read</a><?php else: ?><a class="mini-btn" href="notifications.php?mark=unread&id=<?= (int)$r['id'] ?>">Mark Unread</a><?php endif; ?></td></tr><?php endforeach; if(!$rows): ?><tr><td colspan="6">No notifications found.</td></tr><?php endif; ?></table>
</div>
<?php
$content = ob_get_clean();
render_layout('Notifications', 'Notifications', 'Unread and Role-Specific Alerts', 'Review and manage alerts relevant to the logged-in department.', $content);
?>
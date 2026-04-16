<?php
require_once 'includes/auth_check.php';
require_once 'includes/helpers.php';
if (current_role() !== 'Administrator') { header('Location: login.php'); exit; }
if (isset($_GET['approve'])) {
    $id=(int)$_GET['approve']; $stmt=$conn->prepare("UPDATE users SET status='approved' WHERE id=?"); $stmt->bind_param('i',$id); $stmt->execute(); $stmt->close(); set_flash('User approved.','success'); header('Location: approve_users.php'); exit;
}
if (isset($_GET['deactivate'])) {
    $id=(int)$_GET['deactivate']; $stmt=$conn->prepare("UPDATE users SET status='deactivated' WHERE id=?"); $stmt->bind_param('i',$id); $stmt->execute(); $stmt->close(); set_flash('User deactivated.','success'); header('Location: approve_users.php'); exit;
}
$status = $_GET['status'] ?? '';
$rows = fetch_all($conn, "SELECT * FROM users WHERE (?='' OR status=?) ORDER BY id DESC", [$status,$status], 'ss');
ob_start();
?>
<div class="card">
  <h2>User Approval Panel</h2>
  <?php [$flash,$flashType]=get_flash(); if($flash): ?><div class="message-box <?= e($flashType) ?>"><?= e($flash) ?></div><?php endif; ?>
  <form method="GET" class="filters">
    <div><label>Status</label><select name="status"><option value="">All</option><option value="pending" <?= $status==='pending'?'selected':'' ?>>Pending</option><option value="approved" <?= $status==='approved'?'selected':'' ?>>Approved</option><option value="deactivated" <?= $status==='deactivated'?'selected':'' ?>>Deactivated</option></select></div>
    <div style="align-self:end;"><button class="mini-btn" type="submit">Apply</button></div>
  </form>
</div>
<div class="table-wrap"><table><tr><th>ID</th><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th></tr>
<?php foreach($rows as $u): ?><tr><td><?= (int)$u['id'] ?></td><td><?= e($u['first_name'].' '.$u['last_name']) ?></td><td><?= e($u['username']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td><td><?= e($u['status']) ?></td><td><a class="mini-btn" href="approve_users.php?approve=<?= (int)$u['id'] ?>">Approve</a> <a class="mini-btn" href="approve_users.php?deactivate=<?= (int)$u['id'] ?>">Deactivate</a></td></tr><?php endforeach; if(!$rows): ?><tr><td colspan="7">No users found.</td></tr><?php endif; ?></table></div>
<?php
$content = ob_get_clean();
render_layout('Approve Users', 'Users / Staff', 'Administrative Account Control', 'Approve, deactivate, and review user access in the ARMS system.', $content);
?>
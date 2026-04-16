<?php
require_once 'includes/auth_check.php';
require_once 'includes/helpers.php';
$metrics = metric_map($conn, current_role());
$alerts = recent_notifications($conn, 4, current_role());
ob_start();
?>
<section class="grid-4">
  <div class="stat-card"><h4>Primary Queue</h4><div class="value blue"><?= (int)$metrics['pending_dispense'] ?></div><div class="sub green">Live database count</div></div>
  <div class="stat-card"><h4>Unread Notifications</h4><div class="value blue"><?= (int)$metrics['unread_notifications'] ?></div><div class="sub orange">Role-specific alerts</div></div>
</section>
<section class="content-grid">
  <div class="card"><h3>Current Workload</h3><div class="subhead">Live records behind your module badges</div><div class="task-item"><h4>Queue Count</h4><p><?= (int)$metrics['pending_dispense'] ?> records currently match the live filter for this role.</p></div></div>
  <div class="card"><h3>Recent Notifications</h3><div class="subhead">Latest alerts</div><?php foreach ($alerts as $n): ?><div class="alert-item alert-blue"><h4><?= e($n['recipient_role']) ?></h4><p><?= e($n['message']) ?></p></div><?php endforeach; if(!$alerts): ?><div class="alert-item alert-green"><h4>No current alerts</h4><p>Nothing is waiting in the role notification queue.</p></div><?php endif; ?></div>
</section>
<?php
$content = ob_get_clean();
render_layout('Pharmacy Dashboard','Pharmacy Department Dashboard','Dispensing Workspace','Issue prescriptions, record dispensing, and monitor pending queues.', $content);
?>
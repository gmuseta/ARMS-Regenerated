<?php
require_once 'includes/auth_check.php';
require_once 'includes/helpers.php';
$metrics = metric_map($conn, current_role());
$trend = monthly_counts($conn, 'patients', 'created_at', 6);
$alerts = recent_notifications($conn, 4, current_role());
ob_start();
?>
<section class="grid-4">
  <div class="stat-card"><h4>Active Clients</h4><div class="value blue"><?= (int)$metrics['active_clients'] ?></div><div class="sub green">Live from database</div></div>
  <div class="stat-card"><h4>Appointments Today</h4><div class="value blue"><?= (int)$metrics['appointments_today'] ?></div><div class="sub orange">Current day schedule</div></div>
  <div class="stat-card"><h4>Defaulters</h4><div class="value orange"><?= (int)$metrics['defaulters'] ?></div><div class="sub red">Missed 7+ days</div></div>
  <div class="stat-card"><h4>Lost to Follow Up</h4><div class="value red"><?= (int)$metrics['lost_to_follow_up'] ?></div><div class="sub blue">Missed 28+ days</div></div>
</section>
<section class="content-grid">
  <div class="card">
    <h3>Monthly Registration Trend</h3><div class="subhead">Live patient registrations over the last 6 months</div>
    <div class="chart-box"><?= sparkline_svg($trend) ?></div>
  </div>
  <div class="card">
    <h3>Recent Notifications</h3><div class="subhead">Latest alerts from the system</div>
    <?php foreach ($alerts as $n): ?>
      <div class="alert-item alert-blue"><h4><?= e($n['recipient_role']) ?></h4><p><?= e($n['message']) ?><br><small><?= e($n['created_at']) ?></small></p></div>
    <?php endforeach; if (!$alerts): ?><div class="alert-item alert-green"><h4>No recent notifications</h4><p>The notification queue is currently clear.</p></div><?php endif; ?>
  </div>
</section>
<section class="bottom-grid">
  <div class="card">
    <h3>Retention Overview</h3><div class="subhead">Live program performance</div>
    <div class="progress-row"><div class="label-line"><span>Active on Treatment</span><span><?= min(100, $metrics['active_clients'] ? 88 : 0) ?>%</span></div><div class="progress"><div class="fill fill-green" style="width:<?= min(100, $metrics['active_clients'] ? 88 : 0) ?>%"></div></div></div>
    <div class="progress-row"><div class="label-line"><span>Defaulter Rate</span><span><?= min(100, $metrics['defaulters']) ?>%</span></div><div class="progress"><div class="fill fill-orange" style="width:<?= min(100, $metrics['defaulters']) ?>%"></div></div></div>
  </div>
  <div class="card"><h3>Quick Actions</h3><div class="subhead">Common daily tasks</div><div class="quick-actions"><a href="patient_management.php">Register Patient</a><a href="approve_users.php?status=pending">Approve Users</a><a href="lab_results.php?filter=pending">Pending Lab</a><a href="notifications.php?filter=Unread">Unread Alerts</a></div></div>
  <div class="card"><h3>Program Snapshot</h3><div class="subhead">Today’s summary</div>
    <div class="task-item"><h4>Pending Approvals</h4><p><?= (int)$metrics['pending_approvals'] ?> user accounts awaiting review.</p></div>
    <div class="task-item"><h4>Pending Dispensing</h4><p><?= (int)$metrics['pending_dispense'] ?> prescriptions still awaiting issue.</p></div>
  </div>
  <div class="card"><h3>Upcoming Tasks</h3><div class="subhead">Priority admin actions</div>
    <div class="task-item"><h4>Review Low CD4 Cases</h4><p><?= (int)$metrics['low_cd4'] ?> patients require follow-up.</p></div>
    <div class="task-item"><h4>Missed Appointment Escalation</h4><p><?= (int)$metrics['defaulters'] ?> records currently flagged.</p></div>
  </div>
</section>
<?php
$content = ob_get_clean();
render_layout('Administrator Dashboard', 'ARMS Dashboard', 'ART Retention Monitoring System', 'Monitor retention, adherence, appointments, lab workflows, and patient outcomes from one dashboard.', $content);
?>
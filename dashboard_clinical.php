<?php
require_once 'includes/auth_check.php';
require_once 'includes/helpers.php';
$metrics = metric_map($conn, current_role());
$trend = monthly_counts($conn, 'appointments', 'appointment_date', 6);
$alerts = recent_notifications($conn, 4, current_role());
ob_start();
?>
<section class="grid-4">
  <div class="stat-card"><h4>High Viral Load</h4><div class="value orange"><?= (int)$metrics['high_vl'] ?></div><div class="sub red">Need enhanced counselling</div></div>
  <div class="stat-card"><h4>Low CD4 Cases</h4><div class="value red"><?= (int)$metrics['low_cd4'] ?></div><div class="sub blue">Further investigation needed</div></div>
  <div class="stat-card"><h4>Missed Appointments</h4><div class="value orange"><?= (int)$metrics['defaulters'] ?></div><div class="sub red">Follow-up required</div></div>
  <div class="stat-card"><h4>Unread Notifications</h4><div class="value blue"><?= (int)$metrics['unread_notifications'] ?></div><div class="sub green">Clinical alerts</div></div>
</section>
<section class="content-grid">
  <div class="card"><h3>Appointment Trend</h3><div class="subhead">Live monthly appointment activity</div><div class="chart-box"><?= sparkline_svg($trend,'#18a957','rgba(24,169,87,0.10)') ?></div></div>
  <div class="card"><h3>Clinical Alerts</h3><div class="subhead">Important cases requiring action</div>
  <?php foreach ($alerts as $n): ?><div class="alert-item alert-orange"><h4><?= e($n['recipient_role']) ?></h4><p><?= e($n['message']) ?></p></div><?php endforeach; if(!$alerts): ?><div class="alert-item alert-green"><h4>No active clinical alerts</h4><p>There are no recent role-based notifications.</p></div><?php endif; ?>
  </div>
</section>
<?php
$content = ob_get_clean();
render_layout('Clinical Dashboard','Clinical Dashboard','Nurse / Doctor Workspace','Review patients, order labs, prescribe treatment, and track adherence through live data.', $content);
?>
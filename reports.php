<?php
require_once 'includes/auth_check.php';
require_once 'includes/helpers.php';
$metrics = metric_map($conn, current_role());
ob_start();
?>
<div class="card">
  <h2>Reports</h2>
  <div class="subhead">Summary generated from live system tables</div>
  <div class="table-wrap">
    <table>
      <tr><th>Metric</th><th>Value</th></tr>
      <tr><td>Active Clients</td><td><?= (int)$metrics['active_clients'] ?></td></tr>
      <tr><td>Appointments Today</td><td><?= (int)$metrics['appointments_today'] ?></td></tr>
      <tr><td>Defaulters</td><td><?= (int)$metrics['defaulters'] ?></td></tr>
      <tr><td>Lost To Follow Up</td><td><?= (int)$metrics['lost_to_follow_up'] ?></td></tr>
      <tr><td>Low CD4 Cases</td><td><?= (int)$metrics['low_cd4'] ?></td></tr>
      <tr><td>High Viral Load Cases</td><td><?= (int)$metrics['high_vl'] ?></td></tr>
      <tr><td>Pending Lab Requests</td><td><?= (int)$metrics['pending_lab'] ?></td></tr>
      <tr><td>Pending Dispensing</td><td><?= (int)$metrics['pending_dispense'] ?></td></tr>
    </table>
  </div>
</div>
<?php
$content = ob_get_clean();
render_layout('Reports', 'Reports', 'Live Program Summary', 'Review generated metrics based on saved database records.', $content);
?>
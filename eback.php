<?php
require_once 'includes/auth_check.php';
require_once 'includes/helpers.php';
ob_start();
?>
<div class="card">
  <h2>Back Capturing Module</h2>
  <div class="subhead">Structured page shell ready for historical data entry</div>
  <form>
    <div class="grid">
      <div><label>Patient Number</label><input type="text" placeholder="Enter patient number"></div>
      <div><label>Data Type</label><select><option>Visit Record</option><option>Lab Result</option><option>Dispensing Record</option><option>Appointment Update</option></select></div>
      <div style="grid-column:1/-1;"><label>Captured Data</label><textarea placeholder="Enter historical or back-captured data"></textarea></div>
    </div>
    <button type="button" class="btn">Save Back Captured Data</button>
  </form>
</div>
<?php
$content = ob_get_clean();
render_layout('Back Capturing', 'Back Capturing', 'Historical Data Entry', 'Use this area for e-last or retrospective record entry.', $content);
?>
<?php
require_once 'includes/functions.php';
$consumer = require_login(); $page = 'alerts'; $title = 'Consumption Alert';
$subtitle = 'Warns you when usage goes above your normal limit.';
$bills = get_bills($consumer['consumer_id']);
$h = high_consumption($bills);
include 'includes/header.php';
?>
<?php if (!$bills): ?><div class="card"><?= empty_state('No usage yet to monitor.', 'Generate a bill', 'bill.php') ?></div>
<?php elseif ($h): ?>
  <div class="card alert-box">
    <h3><?= icon('alerts', 22) ?> Your electricity consumption is higher than usual</h3>
    <ul><?php foreach ($h['reasons'] as $r): ?><li><?= e($r) ?></li><?php endforeach; ?></ul>
    <a class="btn" href="coach.php">See how to reduce it</a>
  </div>
<?php else: ?>
  <div class="card verdict good-edge"><div><?= status_pill('All good', 'good lg') ?></div>
    <p>Latest usage is <strong><?= end($bills)['units'] ?> units</strong>, within your normal limit. No alert right now.</p></div>
<?php endif; ?>
<p class="hint">An alert appears when monthly usage is above <?= HIGH_LIMIT_UNITS ?> units, or more than <?= round((HIGH_RATIO - 1) * 100) ?>% above your usual.</p>
<?php include 'includes/footer.php'; ?>

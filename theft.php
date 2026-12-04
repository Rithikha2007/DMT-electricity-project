<?php
require_once 'includes/functions.php';
$consumer = require_login(); $page = 'theft'; $title = 'Theft Detection';
$subtitle = 'Compares each month with your normal usage to find unusual patterns.';
$bills = get_bills($consumer['consumer_id']);
$a = latest_analysis($bills);
include 'includes/header.php';
?>
<div class="card verdict <?= e($a['class']) ?>-edge">
  <?php if ($a['normal'] === null): echo empty_state('Add at least 2 months of bills so the system learns your normal usage.', 'Generate a bill', 'bill.php'); else: ?>
    <div><span class="muted">Latest month status</span><div><?= status_pill($a['status'], $a['class'] . ' lg') ?></div></div>
    <div class="cmp">
      <div><span class="muted">Normal usage</span><strong><?= $a['normal'] ?> units</strong></div>
      <div><span class="muted">This month</span><strong><?= $a['current'] ?> units</strong></div>
      <div><span class="muted">Compared with normal</span><strong><?= $a['ratio'] ?>×</strong></div>
    </div>
    <?php if ($a['status'] === 'Abnormal'): ?><p>This pattern is unusual and may point to possible electricity theft or a meter or wiring fault. Please inspect the meter.</p>
    <?php elseif ($a['status'] === 'Suspicious'): ?><p>Usage is clearly above normal. Check again next month.</p>
    <?php else: ?><p>Your usage is within the normal pattern.</p><?php endif; ?>
  <?php endif; ?>
</div>
<?php if (count($bills) >= 2): $units = array_map('intval', array_column($bills, 'units')); ?>
<div class="card"><h3>Month by month</h3>
  <div class="scroll"><table class="tbl"><tr><th>Month</th><th>Units</th><th>Normal (average of earlier months)</th><th>Ratio</th><th>Status</th></tr>
  <?php foreach (array_reverse(array_keys($bills)) as $i): if ($i === 0) continue;
      $r = analyse_usage($units[$i], array_slice($units, 0, $i)); ?>
    <tr><td><strong><?= e(month_label($bills[$i]['bill_month'])) ?></strong></td><td><?= $units[$i] ?></td><td><?= $r['normal'] ?></td><td><?= $r['ratio'] ?>×</td><td><?= status_pill($r['status'], $r['class']) ?></td></tr>
  <?php endforeach; ?></table></div>
  <p class="hint">Method: anomaly detection. Abnormal = <?= THEFT_RATIO ?>× normal or more, Suspicious = <?= SUSPICIOUS_RATIO ?>× or more.</p>
</div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>

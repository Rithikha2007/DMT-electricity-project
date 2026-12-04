<?php
require_once 'includes/functions.php';
$consumer = require_login(); $page = 'trends'; $title = 'Usage Trends';
$subtitle = 'See which months went up and which came down.';
$bills = get_bills($consumer['consumer_id']);
include 'includes/header.php';
$labels = array_map(fn($b) => month_label($b['bill_month']), $bills);
$units = array_map('intval', array_column($bills, 'units'));
?>
<div class="card">
  <h3>Units used each month</h3>
  <?= bar_chart($labels, $units) ?>
  <?php if ($units): ?><p class="legend"><span class="sw up"></span>Higher than previous month <span class="sw down"></span>Lower <span class="sw first"></span>First month or same</p><?php endif; ?>
</div>
<?php if (count($units) >= 2): $maxI = array_search(max($units), $units); $minI = array_search(min($units), $units); ?>
<div class="cards3">
  <div class="stat"><span>Highest</span><strong><?= $units[$maxI] ?> units</strong><em><?= e($labels[$maxI]) ?></em></div>
  <div class="stat"><span>Lowest</span><strong><?= $units[$minI] ?> units</strong><em><?= e($labels[$minI]) ?></em></div>
  <div class="stat"><span>Average</span><strong><?= round(array_sum($units) / count($units)) ?> units</strong><em><?= count($units) ?> months</em></div>
</div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>

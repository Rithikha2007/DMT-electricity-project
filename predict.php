<?php
require_once 'includes/functions.php';
$consumer = require_login(); $page = 'predict'; $title = 'Bill Prediction';
$subtitle = 'A machine-learning estimate of your next bill.';
$bills = get_bills($consumer['consumer_id']);
$p = predict_next($bills);
$last = $bills ? end($bills) : null;
$nextMonth = $last ? date('M Y', strtotime($last['bill_month'] . '-01 +1 month')) : 'next month';
include 'includes/header.php';
?>
<?php if ($p['ok']): $diff = $p['amount'] - $last['amount']; ?>
<div class="cards3">
  <div class="stat hero"><span>Estimated bill · <?= e($nextMonth) ?></span><strong><?= money($p['amount']) ?></strong><em>about <?= $p['units'] ?> units</em></div>
  <div class="stat"><span>Compared with latest bill</span><strong class="<?= $diff > 0 ? 'bad-t' : 'good-t' ?>"><?= $diff >= 0 ? '+' : '−' ?><?= money(abs($diff)) ?></strong><em>latest was <?= money($last['amount']) ?></em></div>
  <div class="stat"><span>Model</span><strong class="sm"><?= e($p['method']) ?></strong><em>trained on <?= count($bills) ?> months</em></div>
</div>
<div class="card"><h3>Past usage and the estimate</h3>
  <?= bar_chart(array_merge(array_map(fn($b) => month_label($b['bill_month']), $bills), [$nextMonth]),
                array_merge(array_map('intval', array_column($bills, 'units')), [$p['units']]), true) ?>
  <p class="legend"><span class="sw pred"></span>Estimated month <span class="sw up"></span>Increase <span class="sw down"></span>Decrease</p>
</div>
<?php else: ?>
<div class="card"><?= empty_state('Prediction needs at least 2 months of bills.', 'Generate a bill', 'bill.php') ?></div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>

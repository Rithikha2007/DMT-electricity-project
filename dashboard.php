<?php
require_once 'includes/functions.php';
$consumer = require_login(); $page = 'dashboard';
$bills = get_bills($consumer['consumer_id']);
$cur = $bills ? end($bills) : null;
$pred = predict_next($bills);
$an = latest_analysis($bills);
$hc = high_consumption($bills);
$tips = coach_tips($bills);
$h = (int)date('G');
$title = ($h < 12 ? 'Good morning' : ($h < 17 ? 'Good afternoon' : 'Good evening')) . ', ' . explode(' ', trim($consumer['name']))[0];
$subtitle = $cur ? 'Here is your electricity summary for ' . month_label($cur['bill_month']) . '.' : 'Generate your first bill to see your summary.';
include 'includes/header.php';
$pct = $cur ? min(100, round($cur['units'] / HIGH_LIMIT_UNITS * 100)) : 0;
?>
<?php if ($an['status'] === 'Abnormal'): ?>
  <div class="card alert-box"><h3><?= icon('theft', 22) ?> Abnormal usage detected</h3><p>Normal <?= $an['normal'] ?> units, this month <?= $an['current'] ?> units. <a href="theft.php">View details</a></p></div>
<?php elseif ($hc): ?>
  <div class="card alert-box"><h3><?= icon('alerts', 22) ?> Your electricity consumption is higher than usual</h3><p><?= e($hc['reasons'][0]) ?> <a href="alerts.php">View alert</a></p></div>
<?php endif; ?>

<?php if (!$cur): ?><div class="card"><?= empty_state('No bills yet.', 'Generate your first bill', 'bill.php') ?></div><?php else: ?>
<div class="cards4">
  <div class="stat"><i class="si amber"><?= icon('rupee') ?></i><span>Latest bill</span><strong><?= money($cur['amount']) ?></strong><em><?= e(month_label($cur['bill_month'])) ?></em></div>
  <div class="stat"><i class="si blue"><?= icon('units') ?></i><span>Units consumed</span><strong><?= $cur['units'] ?></strong><em><?= $pct ?>% of the <?= HIGH_LIMIT_UNITS ?>-unit limit</em></div>
  <div class="stat"><i class="si teal"><?= icon('predict') ?></i><span>Predicted next bill</span><strong><?= $pred['ok'] ? money($pred['amount']) : '—' ?></strong><em><?= $pred['ok'] ? 'about ' . $pred['units'] . ' units' : 'needs 2+ months' ?></em></div>
  <div class="stat"><i class="si <?= $cur['status'] === 'Paid' ? 'green' : 'amber' ?>"><?= icon('check') ?></i><span>Payment status</span>
    <strong><?= status_pill($cur['status'], ($cur['status'] === 'Paid' ? 'good' : 'warn') . ' lg') ?></strong>
    <?php if ($cur['status'] === 'Unpaid'): ?>
      <form method="post" action="pay.php" data-confirm="Mark this bill as paid?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $cur['id'] ?>"><input type="hidden" name="back" value="dashboard.php"><button class="btn small">Pay now</button></form>
    <?php endif; ?></div>
</div>

<div class="two wide-left">
  <div class="card"><h3>Electricity usage</h3>
    <?= bar_chart(array_map(fn($b) => month_label($b['bill_month']), $bills), array_map('intval', array_column($bills, 'units'))) ?>
    <p class="legend"><span class="sw up"></span>Increase <span class="sw down"></span>Decrease <span class="sw first"></span>First month</p></div>
  <div>
    <div class="card"><h3>Usage pattern</h3>
      <?php if ($an['normal'] !== null): ?>
        <?= status_pill($an['status'], $an['class'] . ' lg') ?>
        <p class="muted">Normal <?= $an['normal'] ?> units · this month <?= $an['current'] ?> units</p>
      <?php else: ?><p class="muted">Needs 2+ months of data.</p><?php endif; ?>
      <div class="meter" role="img" aria-label="<?= $pct ?> percent of monthly limit"><span style="width:<?= $pct ?>%" class="<?= $pct >= 100 ? 'bad' : ($pct >= 80 ? 'warn' : 'good') ?>"></span></div>
      <p class="hint"><?= $pct ?>% of monthly limit</p></div>
    <div class="card"><h3>AI saving tip</h3>
      <p><strong><?= e($tips[0][0]) ?></strong></p><p class="muted"><?= e($tips[0][1]) ?></p><a href="coach.php">See all tips</a></div>
  </div>
</div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>

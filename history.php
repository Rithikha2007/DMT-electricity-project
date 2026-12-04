<?php
require_once 'includes/functions.php';
$consumer = require_login(); $page = 'history'; $title = 'Usage History';
$subtitle = 'Every month\'s units, amount and payment status.';
$bills = get_bills($consumer['consumer_id']);
include 'includes/header.php';
$n = count($bills);
$cur = $n ? $bills[$n-1] : null; $prv = $n > 1 ? $bills[$n-2] : null;
?>
<?php if ($cur && $prv): $du = $cur['units'] - $prv['units']; $da = $cur['amount'] - $prv['amount']; ?>
  <div class="card">
    <h3>This month vs last month</h3>
    <div class="cmp">
      <div><span class="muted"><?= e(month_label($prv['bill_month'])) ?></span><strong><?= $prv['units'] ?> units</strong><em><?= money($prv['amount']) ?></em></div>
      <div><span class="muted"><?= e(month_label($cur['bill_month'])) ?></span><strong><?= $cur['units'] ?> units</strong><em><?= money($cur['amount']) ?></em></div>
      <div class="<?= $du > 0 ? 'bad-t' : 'good-t' ?>"><span class="muted">Change</span>
        <strong><?= $du >= 0 ? '+' : '' ?><?= $du ?> units</strong><em><?= $da >= 0 ? '+' : '−' ?><?= money(abs($da)) ?></em></div>
    </div>
  </div>
<?php endif; ?>
<div class="card">
  <h3>All bills</h3>
  <?php if (!$bills): echo empty_state('No bills yet.', 'Generate your first bill', 'bill.php'); else: ?>
  <div class="scroll"><table class="tbl">
    <tr><th>Month</th><th>Previous</th><th>Current</th><th>Units</th><th>Amount</th><th>Status</th><th class="r">Actions</th></tr>
    <?php foreach (array_reverse($bills) as $b): ?>
    <tr><td><strong><?= e(month_label($b['bill_month'])) ?></strong></td><td><?= $b['prev_reading'] ?></td><td><?= $b['curr_reading'] ?></td>
      <td><?= $b['units'] ?></td><td><?= money($b['amount']) ?></td>
      <td><?= status_pill($b['status'], $b['status'] === 'Paid' ? 'good' : 'warn') ?></td>
      <td class="r actions-inline">
        <a class="btn small ghost" href="invoice.php?id=<?= $b['id'] ?>">View</a>
        <?php if ($b['status'] === 'Unpaid'): ?>
        <form method="post" action="pay.php" data-confirm="Mark this bill as paid?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $b['id'] ?>"><input type="hidden" name="back" value="history.php"><button class="btn small">Pay now</button></form>
        <?php endif; ?></td></tr>
    <?php endforeach; ?></table></div>
  <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>

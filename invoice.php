<?php
require_once 'includes/functions.php';
$consumer = require_login(); $page = 'history'; $title = 'Bill Receipt';
$st = db()->prepare('SELECT * FROM bills WHERE id = ? AND consumer_id = ?');
$st->execute([(int)($_GET['id'] ?? 0), $consumer['consumer_id']]);
$b = $st->fetch();
if (!$b) { flash('Bill not found.', 'bad'); redirect('history.php'); }
$subtitle = month_label($b['bill_month']);
include 'includes/header.php';
global $TARIFF;
// Slab-wise breakup
$rows = []; $prev = 0; $left = (int)$b['units'];
foreach ($TARIFF as [$lim, $rate]) { if ($left <= 0) break; $u = min($b['units'], $lim) - $prev; if ($u > 0) $rows[] = [$u, $rate, $u * $rate]; $prev = $lim; }
?>
<div class="card invoice">
  <div class="inv-head">
    <div><h3>Electricity bill – <?= e(month_label($b['bill_month'])) ?></h3>
      <p class="muted"><?= e($consumer['name']) ?><br><?= e($consumer['address']) ?><br>Consumer ID <?= e($consumer['consumer_id']) ?> · Meter <?= e($consumer['meter_number']) ?></p></div>
    <?= status_pill($b['status'], $b['status'] === 'Paid' ? 'good' : 'warn') ?>
  </div>
  <div class="cmp">
    <div><span class="muted">Previous reading</span><strong><?= $b['prev_reading'] ?></strong></div>
    <div><span class="muted">Current reading</span><strong><?= $b['curr_reading'] ?></strong></div>
    <div><span class="muted">Units consumed</span><strong><?= $b['units'] ?></strong></div>
  </div>
  <table class="tbl"><tr><th>Units</th><th>Rate</th><th class="r">Amount</th></tr>
    <?php foreach ($rows as [$u, $r, $a]): ?><tr><td><?= $u ?></td><td>₹<?= number_format($r, 2) ?></td><td class="r"><?= money($a) ?></td></tr><?php endforeach; ?>
    <tr class="total"><td colspan="2">Total payable</td><td class="r"><?= money($b['amount']) ?></td></tr></table>
  <div class="actions no-print">
    <?php if ($b['status'] === 'Unpaid'): ?>
      <form method="post" action="pay.php" data-confirm="Mark this bill as paid?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $b['id'] ?>"><input type="hidden" name="back" value="invoice.php"><button class="btn"><?= icon('check', 16) ?> Pay now</button></form>
    <?php endif; ?>
    <button class="btn ghost" type="button" onclick="window.print()"><?= icon('print', 16) ?> Print</button>
    <a class="btn ghost" href="history.php">Back to history</a>
  </div>
</div>
<?php include 'includes/footer.php'; ?>

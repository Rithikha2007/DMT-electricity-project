<?php
require_once 'includes/functions.php';
$consumer = require_login(); $page = 'bill'; $title = 'Generate Bill';
$subtitle = 'Enter the meter readings and the bill is calculated from the tariff.';
$bills = get_bills($consumer['consumer_id']);
$lastReading = $bills ? (int)end($bills)['curr_reading'] : '';
$err = '';
$month = date('Y-m'); $prevIn = $lastReading; $currIn = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $month = $_POST['bill_month'] ?? ''; $prevIn = (int)($_POST['prev_reading'] ?? 0); $currIn = (int)($_POST['curr_reading'] ?? 0);
    if (!preg_match('/^\d{4}-\d{2}$/', $month)) $err = 'Choose a valid month.';
    elseif ($currIn < $prevIn) $err = 'Current reading cannot be less than the previous reading.';
    elseif ($bills && $prevIn !== (int)end($bills)['curr_reading'])
        $err = 'Previous reading must match your last bill (' . end($bills)['curr_reading'] . ').';
    else {
        $units = $currIn - $prevIn;
        try {
            db()->prepare('INSERT INTO bills (consumer_id,bill_month,prev_reading,curr_reading,units,amount) VALUES (?,?,?,?,?,?)')
                ->execute([$consumer['consumer_id'], $month, $prevIn, $currIn, $units, calc_bill($units)]);
            flash('Bill generated for ' . month_label($month) . '.');
            redirect('invoice.php?id=' . db()->lastInsertId());
        } catch (PDOException $ex) { $err = 'A bill for ' . month_label($month) . ' already exists.'; }
    }
}
include 'includes/header.php';
global $TARIFF;
?>
<?php if ($err): ?><p class="note bad" role="alert"><?= e($err) ?></p><?php endif; ?>
<div class="two">
  <form method="post" class="card"><?= csrf_field() ?>
    <h3>Meter readings</h3>
    <label for="bm">Billing month<input id="bm" type="month" name="bill_month" value="<?= e($month) ?>" required></label>
    <label for="prev">Previous reading<input id="prev" type="number" name="prev_reading" min="0" value="<?= e($prevIn) ?>" <?= $bills ? 'readonly' : '' ?> required></label>
    <?php if ($bills): ?><p class="hint">Filled from your last bill.</p><?php endif; ?>
    <label for="curr">Current reading<input id="curr" type="number" name="curr_reading" min="0" value="<?= e($currIn) ?>" required></label>
    <div class="live"><div><span class="muted">Units</span><strong id="u">0</strong></div><div><span class="muted">Bill amount</span><strong id="a">₹0.00</strong></div></div>
    <button class="btn block">Generate bill</button>
  </form>
  <div class="card">
    <h3>Tariff</h3>
    <table class="tbl"><tr><th>Slab (units)</th><th class="r">Rate</th></tr>
    <?php $lo = 0; foreach ($TARIFF as [$hi, $rate]): ?>
      <tr><td><?= $lo ? $lo + 1 : 1 ?> – <?= $hi === PHP_INT_MAX ? 'above' : $hi ?></td><td class="r">₹<?= number_format($rate, 2) ?></td></tr>
    <?php $lo = $hi; endforeach; ?></table>
    <p class="hint">Example: previous 1200, current 1350 → 150 units → ₹750.</p>
  </div>
</div>
<script>
const slabs = <?= json_encode(array_map(fn($s) => [$s[0] === PHP_INT_MAX ? 1e12 : $s[0], $s[1]], $TARIFF)) ?>;
const prev = document.getElementById('prev'), curr = document.getElementById('curr');
function calc(u){let t=0,p=0;for(const [lim,r] of slabs){if(u<=p)break;t+=(Math.min(u,lim)-p)*r;p=lim;}return t;}
function upd(){const u=Math.max(0,(+curr.value||0)-(+prev.value||0));
  document.getElementById('u').textContent=u;
  document.getElementById('a').textContent='₹'+calc(u).toLocaleString('en-IN',{minimumFractionDigits:2,maximumFractionDigits:2});}
prev.addEventListener('input',upd);curr.addEventListener('input',upd);upd();
</script>
<?php include 'includes/footer.php'; ?>

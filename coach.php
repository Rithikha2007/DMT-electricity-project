<?php
require_once 'includes/functions.php';
$consumer = require_login(); $page = 'coach'; $title = 'AI Energy Coach';
$subtitle = 'Personal tips based on your own usage.';
$bills = get_bills($consumer['consumer_id']);
$tips = coach_tips($bills);
$saving = array_sum(array_column($tips, 2));
include 'includes/header.php';
$units = array_map('intval', array_column($bills, 'units'));
?>
<?php if ($bills): $cur = end($units); $usual = count($units) > 1 ? round(array_sum(array_slice($units, 0, -1)) / (count($units) - 1)) : null; ?>
<div class="card verdict">
  <div><span class="muted">What the coach sees</span></div>
  <p>You used <strong><?= $cur ?> units</strong> last month<?= $usual ? ' (your usual is about ' . $usual . ')' : '' ?>.
  Following these tips could save about <strong><?= (int)$saving ?> units</strong>, roughly <strong><?= money(calc_bill($cur) - calc_bill(max(0, $cur - $saving))) ?></strong> a month.</p>
</div>
<?php endif; ?>
<div class="tips">
<?php foreach ($tips as [$t, $d, $s]): ?>
  <div class="card tip"><h3><?= e($t) ?></h3><p><?= e($d) ?></p><?php if ($s): ?><?= status_pill('Save about ' . $s . ' units', 'good') ?><?php endif; ?></div>
<?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>

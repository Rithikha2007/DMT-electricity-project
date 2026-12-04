<?php
require_once 'includes/functions.php';
$c = require_login();
$back = in_array($_POST['back'] ?? '', ['dashboard.php', 'history.php', 'invoice.php'], true) ? $_POST['back'] : 'history.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    db()->prepare("UPDATE bills SET status='Paid' WHERE id=? AND consumer_id=?")->execute([$id, $c['consumer_id']]);
    flash('Payment recorded. Thank you!');
    if ($back === 'invoice.php') $back .= '?id=' . $id;
}
redirect($back);

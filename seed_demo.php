<?php
// Open once in the browser to create a demo consumer with 8 months of data.
// Login:  Consumer ID = C1001   Password = demo123      (delete this file when you are done)
require_once 'includes/functions.php';
$pdo = db();
$pdo->prepare("DELETE FROM consumers WHERE consumer_id='C1001'")->execute();
$pdo->prepare('INSERT INTO consumers (consumer_id,name,address,mobile,meter_number,password_hash) VALUES (?,?,?,?,?,?)')
    ->execute(['C1001', 'Demo Consumer', '12, Gandhi Road, Erode', '9876543210', 'MTR-5001', password_hash('demo123', PASSWORD_DEFAULT)]);
$units = [140, 150, 145, 160, 155, 150, 150, 500];   // last month is a spike for the theft / alert demo
$reading = 1000; $n = count($units);
foreach ($units as $i => $u) {
    $month = date('Y-m', strtotime('first day of -' . ($n - 1 - $i) . ' month'));
    $pdo->prepare('INSERT INTO bills (consumer_id,bill_month,prev_reading,curr_reading,units,amount,status) VALUES (?,?,?,?,?,?,?)')
        ->execute(['C1001', $month, $reading, $reading + $u, $u, calc_bill($u), $i < $n - 1 ? 'Paid' : 'Unpaid']);
    $reading += $u;
}
echo 'Demo data created. <a href="index.php">Go to login</a> (C1001 / demo123)';

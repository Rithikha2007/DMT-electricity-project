<?php
// ---- Database (XAMPP defaults) ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'ebill_db');
define('DB_USER', 'root');
define('DB_PASS', '');          // XAMPP root has no password by default

// ---- Python used for the ML module ----
// Windows: 'python'  (or full path e.g. 'C:\\Python312\\python.exe')
// Linux/Mac: 'python3'
define('PYTHON_CMD', 'python');

// ---- Tariff slabs: [upper limit of slab, rate per unit] ----
// 150 units => 150 x 5 = Rs.750 (matches the example in the project brief)
// Change these to match the real TNEB tariff if you want.
$TARIFF = [
    [200, 5.0],     // first 200 units  : Rs.5 / unit
    [500, 7.0],     // 201 - 500 units  : Rs.7 / unit
    [PHP_INT_MAX, 9.0], // above 500    : Rs.9 / unit
];

// ---- Alert thresholds ----
define('HIGH_LIMIT_UNITS', 300);   // absolute monthly limit
define('HIGH_RATIO', 1.25);        // alert if usage > 125% of usual
define('THEFT_RATIO', 2.0);        // abnormal if usage >= 2x of usual
define('SUSPICIOUS_RATIO', 1.5);   // suspicious if usage >= 1.5x of usual

ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');

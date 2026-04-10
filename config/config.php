<?php

declare(strict_types=1);

define('APP_NAME', 'VAcademy');
define('BASE_URL', 'http://localhost/VAcademy');

define('DB_HOST', 'localhost');
define('DB_NAME', 'vacademy');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('RAZORPAY_KEY_ID', '');
define('RAZORPAY_KEY_SECRET', '');
define('RAZORPAY_CURRENCY', 'INR');
define('RAZORPAY_DISPLAY_NAME', APP_NAME);

date_default_timezone_set('Asia/Kolkata');
error_reporting(E_ALL);
ini_set('display_errors', '1');

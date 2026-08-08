<?php
session_start();
date_default_timezone_set('Asia/Dhaka');

define('ROOT_PATH', dirname(__DIR__));
define('CACHE_PATH', ROOT_PATH . '/storage/cache/');
define('STORAGE_PATH', ROOT_PATH . '/storage/');

 $config = [
    'app_name' => 'Pharmacy ERP',
    'currency' => '৳',
    'low_stock_threshold' => 10,
    'expiry_alert_days' => 30,
];

if (!is_dir(CACHE_PATH)) {
    mkdir(CACHE_PATH, 0755, true);
}

// Composer autoloader
if (file_exists(ROOT_PATH . '/vendor/autoload.php')) {
    require_once ROOT_PATH . '/vendor/autoload.php';
} else {
    die("Run 'composer install' in the project root directory.");
}

require_once ROOT_PATH . '/config/security.php';
require_once ROOT_PATH . '/config/google_drive.php';
require_once ROOT_PATH . '/config/json_db.php';
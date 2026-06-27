<?php
// პროექტის root — config/ ერთი დონე ქვევით
define('ROOT_DIR', dirname(__DIR__));

// BASE_URL — ყოველთვის პროექტის root-ზე, განურჩევლად რომელი ფაილი გამოიძახა
$_root  = str_replace('\\', '/', ROOT_DIR);
$_droot = str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'], '/\\'));
$_path  = substr($_root, strlen($_droot));
define('BASE_URL', $_path ? rtrim($_path, '/') . '/' : '/');

define('DB_HOST', 'localhost');
define('DB_NAME', 'food_ordering_system');
define('DB_USER', 'root');
define('DB_PASS', '');

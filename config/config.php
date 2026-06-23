<?php
declare(strict_types=1);

define('APP_NAME', 'Beauty Home');
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', '/php'); // например: '/php' если проект в подпапке

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'beauty_home');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('UPLOAD_DIR', BASE_PATH . '/uploads/masters/');
define('UPLOAD_URL', BASE_URL . '/uploads/masters/');

session_start();

require_once BASE_PATH . '/includes/db.php';
require_once BASE_PATH . '/includes/functions.php';
require_once BASE_PATH . '/includes/auth.php';

<?php

declare(strict_types=1);

define('APP_NAME', 'Gestion des Ventes & Stocks');
define('BASE_PATH', dirname(__DIR__));

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$baseDir = rtrim(str_replace('/index.php', '', $scriptName), '/');
define('BASE_URL', $baseDir === '' ? '' : $baseDir);

define('UPLOAD_DIR', BASE_PATH . '/public/uploads');
define('UPLOAD_URL', BASE_URL . '/public/uploads');

date_default_timezone_set('Africa/Casablanca');

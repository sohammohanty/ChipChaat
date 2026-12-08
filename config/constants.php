<?php
// Local XAMPP defaults. Set environment variables or edit these values for hosting.
if (session_status() === PHP_SESSION_NONE) {
    ini_set("session.use_strict_mode", "1");
    session_set_cookie_params(["httponly"=>true,"samesite"=>"Lax","secure"=>!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"]!=="off","path"=>"/"]);
    session_start();
}
if (ob_get_level() === 0) { ob_start(); }
$script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/food-order/index.php');
$base = rtrim(dirname($script), '/');
if (basename($base) === 'admin') { $base = rtrim(dirname($base), '/'); }
define('SITEURL', ($base === '.' ? '' : $base) . '/');
$db = require __DIR__.'/database.php';
define('LOCALHOST', $db['host']);
define('DB_USERNAME', $db['user']);
define('DB_PASSWORD', $db['password']);
define('DB_NAME', $db['name']);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli(LOCALHOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
    $conn->set_charset('utf8mb4');
    $db_select = true;
    $conn->query('SELECT id FROM tbl_admin LIMIT 1');
} catch (Throwable $e) {
    error_log('ChipChaat database: '.$e->getMessage());
    http_response_code(503);
    exit('Database setup incomplete. Check config/database.php and import DATABASE/chipchat.sql into a new empty database.');
}

require_once __DIR__."/auth.php";

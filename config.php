<?php
// Database connection settings for Tour'by.
// Override the local defaults below with the TOURBY_DB_* environment
// variables (see SETUP.md), or edit the fallback values directly.
$dbhost = getenv('TOURBY_DB_HOST') ?: 'localhost';
$dbuser = getenv('TOURBY_DB_USER') ?: 'root';
$dbpass = getenv('TOURBY_DB_PASSWORD') ?: '';
$dbname = getenv('TOURBY_DB_NAME') ?: 'db_weguide';

$db = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
if ($db->connect_errno > 0) {
    die('Unable to establish database connection :' . $db->connect_error);
}
$db->set_charset('utf8mb4');
?>

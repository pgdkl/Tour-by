<?php
/**
 * Sample database configuration for Tour'by.
 *
 * Copy this file to config.php and adjust the values for your environment,
 * or leave the defaults in config.php and set the TOURBY_DB_* environment
 * variables (see SETUP.md).
 */
$dbhost = getenv('TOURBY_DB_HOST') ?: 'localhost';
$dbuser = getenv('TOURBY_DB_USER') ?: 'your_database_user';
$dbpass = getenv('TOURBY_DB_PASSWORD') ?: 'your_database_password';
$dbname = getenv('TOURBY_DB_NAME') ?: 'db_weguide';

$db = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
if ($db->connect_errno > 0) {
    die('Unable to establish database connection :' . $db->connect_error);
}
$db->set_charset('utf8mb4');
?>

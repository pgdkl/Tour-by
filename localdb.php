<?php
// Database settings for the legacy registration script. The defaults match
// config.php and can be overridden with the TOURBY_DB_* environment variables.
define('DB_SERVER', getenv('TOURBY_DB_HOST') ?: 'localhost');
define('DB_USERNAME', getenv('TOURBY_DB_USER') ?: 'root');
define('DB_PASSWORD', getenv('TOURBY_DB_PASSWORD') ?: '');
define('DB_DATABASE', getenv('TOURBY_DB_NAME') ?: 'db_weguide');
$db=mysqli_connect(DB_SERVER,DB_USERNAME,DB_PASSWORD,DB_DATABASE);
if(!$db){
  die("Connection Failed:".mysqli_connect_error());
}
mysqli_set_charset($db, 'utf8mb4');

 ?>

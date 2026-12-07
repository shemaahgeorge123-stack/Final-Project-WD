<?php
// Database credentials for local XAMPP server 
define('DB_SERVER', 'mysql-69ddcea-shemaah-webdesigns.a.aivencloud.com');
define('DB_USERNAME', 'avnadmin');
define('DB_PASSWORD', 'AVNS_iqS39jycyFB-u_OTm2B');
define('DB_NAME', 'finetune');
define('DB_PORT', '23878');

// Attempt to connect to MySQL database 
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME, DB_PORT);

// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
?>

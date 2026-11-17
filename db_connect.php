<?php
// Database configuration
// ENSURE YOU CHANGE 'your_password' TO YOUR ACTUAL MARIADB PASSWORD
$db_host = 'localhost';
$db_user = 'root';
$db_pass = 'sunshine'; 
$db_name = 'vip_bank_db';

// Create connection
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

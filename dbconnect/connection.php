<?php
$host     = "localhost";
$port     = 3306;
$user     = "root";
$password = "";
$dbname   = "sms";
// Create connection
$connection = mysqli_connect($host, $user, $password, $dbname);
// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
} 
?>


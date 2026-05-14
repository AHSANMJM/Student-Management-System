<?php include('../dbconnect/connection.php'); ?>
<?php

	$ids = $_POST['username'];

	$delete = $connection->query("DELETE FROM users WHERE username = '$ids'");
	
	
?>

 <?php //(db - users ) users_id  username password   ?>
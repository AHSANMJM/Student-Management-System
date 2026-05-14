<?php
	 include('../dbconnect/connection.php');

	$ids = $_POST['teacher_id'];

	$delete = $connection->query("DELETE FROM teacher WHERE teacher_id = '$ids'");
	
	
?>


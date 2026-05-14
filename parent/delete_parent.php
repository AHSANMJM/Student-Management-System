<?php include('../dbconnect/connection.php'); ?>
<?php

	$ids = $_POST['id'];

	$delete = $connection->query("DELETE FROM parent WHERE id = '$ids'");
	
	
?>


<?php include('../dbconnect/connection.php'); ?>
<?php

	$ids = $_POST['branch_id'];

	$delete = $connection->query("DELETE FROM branch WHERE branch_id = '$ids'");
	
	
?>

 <?php //(db - branch ) branch_id  branch_name branch_place   ?>
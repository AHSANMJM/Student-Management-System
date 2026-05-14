<?php include('../dbconnect/connection.php'); ?>
<?php
	$ids = $_POST['id'];

	$delete = $connection->query("DELETE FROM courseprojects WHERE id = '$ids'");
	
	
?>

 <?php //(db - courseprojects ) course_id  project_id duration   ?>
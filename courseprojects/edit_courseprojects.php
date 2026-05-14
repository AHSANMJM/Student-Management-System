<?php include('../dbconnect/connection.php'); ?>

<?php 

	$ids = $_GET['id'];

	$course_id  = $_POST['course_id'];
	$project_id  = $_POST['project_id'];
	$duration  = $_POST['duration'];

	// echo "<pre>";
	// print_r($_POST);
	// exit();
	$update = $connection->query("UPDATE courseprojects SET course_id='$course_id', project_id='$project_id', duration='$duration' WHERE id = '$ids'");
	header('location:index.php');
	
	
?>
 <?php //(db - courseprojects ) course_id  project_id duration   ?>
											
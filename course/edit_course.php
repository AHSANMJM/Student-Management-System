<?php include('../dbconnect/connection.php'); ?>
<?php 

	$ids = $_GET['course_id'];

	$course_name  = $_POST['course_name'];
	$course_type  = $_POST['course_type'];
	$fee  = $_POST['fee'];

	// echo "<pre>";
	// print_r($_POST);
	// exit();
	$update = $connection->query("UPDATE course SET course_name = '$course_name', course_type='$course_type', fee='$fee' WHERE course_id = '$ids'");
	header('location:index.php');
?>

											
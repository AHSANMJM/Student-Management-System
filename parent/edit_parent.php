<?php include('../dbconnect/connection.php'); ?>
<?php 

	$ids = $_GET['id'];
	
	$parent_fname  = $_POST['parent_fname'];
	$parent_lname  = $_POST['parent_lname'];
	$parent_address  = $_POST['parent_address'];
	$parent_phone  = $_POST['parent_phone'];
	$parent_email  = $_POST['parent_email'];
	$student_id  = $_POST['student_id'];

	// echo "<pre>";
	// print_r($_POST);
	// exit();
	$update = $connection->query("UPDATE parent SET parent_fname = '$parent_fname', parent_lname = '$parent_lname', parent_address='$parent_address', parent_phone='$parent_phone', parent_email='$parent_email' , student_id='$student_id' WHERE id = '$ids'");
	header('location:index.php');
	
	
?>

											
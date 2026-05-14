<?php 
	 include('../dbconnect/connection.php');

	$ids = $_GET['teacher_id'];

	$teacher_fname  = $_POST['teacher_fname'];
	$teacher_lname  = $_POST['teacher_lname'];
	$teacher_address  = $_POST['teacher_address'];
	$teacher_phone  = $_POST['teacher_phone'];
	$teacher_email  = $_POST['teacher_email'];

	// echo "<pre>";
	// print_r($_POST);
	// exit();
	$update = $connection->query("UPDATE teacher SET teacher_fname = '$teacher_fname', teacher_lname='$teacher_lname', teacher_address='$teacher_address', teacher_phone='$teacher_phone' , teacher_email='$teacher_email' WHERE teacher_id = '$ids'");
	header('location:index.php');
	
	
?>

											
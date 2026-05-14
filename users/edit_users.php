<?php include('../dbconnect/connection.php'); ?>
<?php 

	//$ids = $_GET['users_id'];

	$username  = $_GET['username'];
	$password  = md5($_POST['password']);
	$role  = $_POST['role'];

	// echo "<pre>";
	// print_r($_POST);
	// exit();
	$update = $connection->query("UPDATE users SET password='$password', role='$role' WHERE username = '$username'");
	header('location:index.php');
	
	
?>
 <?php //(db - users ) users_id  username users_place   ?>
											
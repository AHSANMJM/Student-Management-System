<?php include('../dbconnect/connection.php'); ?>
<?php 

	$ids = $_GET['branch_id'];

	$branch_name  = $_POST['branch_name'];
	$branch_place  = $_POST['branch_place'];

	// echo "<pre>";
	// print_r($_POST);
	// exit();
	$update = $connection->query("UPDATE branch SET branch_name='$branch_name', branch_place='$branch_place' WHERE branch_id = '$ids'");
	header('location:index.php');
	
	
?>
 <?php //(db - branch ) branch_id  branch_name branch_place   ?>
											
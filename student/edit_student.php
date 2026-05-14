<?php include('../dbconnect/connection.php'); ?>
<?php 

	$ids = $_GET['student_id'];

	$first_name  = $_POST['first_name'];
	$last_name  = $_POST['last_name'];
	$gender  = $_POST['gender'];
	$birthday  = $_POST['birthday'];
	$address  = $_POST['address'];
	$city  = $_POST['city'];
	$phone_no  = $_POST['phone_no'];
	$email_id  = $_POST['email_id'];
	$parent_fname  = $_POST['parent_fname'];
	$blood_group  = $_POST['blood_group'];
	$batch  = $_POST['batch'];
	$branch_id  = $_POST['branch_id'];
	$course_id  = $_POST['course_id'];

	$update = $connection->query("UPDATE students SET first_name = '$first_name', last_name='$last_name', gender='$gender', birthday='$birthday', address='$address', city='$city', phone_no='$phone_no', email_id='$email_id', parent_fname='$parent_fname', blood_group='$blood_group', batch='$batch', branch_id='$branch_id', course_id='$course_id' WHERE student_id = '$ids'");
	header('location:index.php');
	
	
?>

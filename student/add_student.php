<?php include('../dbconnect/connection.php'); ?>

<?php
	
	$student = array(
			"student_id"=>$_POST['student_id'],
			"first_name"=>$_POST['first_name'],
			"last_name"=>$_POST['last_name'],
			"gender"=>$_POST['gender'],
			"birthday"=>$_POST['birthday'],
			"address"=>$_POST['address'],
			"city"=>$_POST['city'],
			"phone_no"=>$_POST['phone_no'],
			"email_id"=>$_POST['email_id'],
			"parent_fname"=>$_POST['parent_fname'],
			"blood_group"=>$_POST['blood_group'],
			"batch"=>$_POST['batch'],
			"branch_id"=>$_POST['branch_id'],
			"course_id"=>$_POST['course_id'],
			);

		$student = $connection->query("INSERT INTO students (student_id, first_name, last_name, gender, birthday, address, city, phone_no, email_id, parent_fname, blood_group, batch, branch_id, course_id) VALUES ('".$student['student_id']."', '".$student['first_name']."', '".$student['last_name']."', '".$student['gender']."', '".$student['birthday']."', '".$student['address']."', '".$student['city']."', '".$student['phone_no']."', '".$student['email_id']."', '".$student['parent_fname']."', '".$student['blood_group']."', '".$student['batch']."', '".$student['branch_id']."', '".$student['course_id']."')");
		echo json_encode($student, true);
?>


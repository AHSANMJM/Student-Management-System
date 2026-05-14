<?php include('../dbconnect/connection.php'); ?>
<?php

	$course = array(
			"course_id"=>$_POST['course_id'],
			"course_name"=>$_POST['course_name'],
			"course_type"=>$_POST['course_type'],
			"fee"=>$_POST['fee']
			);

		
		$course = $connection->query("INSERT INTO course(course_id, course_name, course_type, fee) VALUES ('".$course['course_id']."', '".$course['course_name']."', '".$course['course_type']."', '".$course['fee']."')");
		echo json_encode($course, true);




?>


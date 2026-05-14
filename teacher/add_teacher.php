<?php
	 include('../dbconnect/connection.php');
	
	$teacher = array(
			"teacher_id"=>$_POST['teacher_id'],
			"teacher_fname"=>$_POST['teacher_fname'],
			"teacher_lname"=>$_POST['teacher_lname'],
			"teacher_address"=>$_POST['teacher_address'],
			"teacher_phone"=>$_POST['teacher_phone'],
			"teacher_email"=>$_POST['teacher_email']
			);

		
		$teacher = $connection->query("INSERT INTO teacher (teacher_id, teacher_fname, teacher_lname, teacher_address, teacher_phone, teacher_email) VALUES ('".$teacher['teacher_id']."', '".$teacher['teacher_fname']."', '".$teacher['teacher_lname']."', '".$teacher['teacher_address']."',  '".$teacher['teacher_phone']."', '".$teacher['teacher_email']."')");
		echo json_encode($teacher, true);
?>

 
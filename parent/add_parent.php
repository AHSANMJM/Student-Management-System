<?php include('../dbconnect/connection.php'); ?>
<?php

	$parent = array(
			"parent_fname"=>$_POST['parent_fname'],
			"parent_lname"=>$_POST['parent_lname'],
			"parent_address"=>$_POST['parent_address'],
			"parent_phone"=>$_POST['parent_phone'],
			"parent_email"=>$_POST['parent_email'],
			"student_id"=>$_POST['student_id']
			);

		
		$parent = $connection->query("INSERT INTO parent (parent_fname, parent_lname, parent_address, parent_phone, parent_email, student_id) VALUES ('".$parent['parent_fname']."', '".$parent['parent_lname']."', '".$parent['parent_address']."', '".$parent['parent_phone']."',  '".$parent['parent_email']."', '".$parent['student_id']."')");
		echo json_encode($parent, true);
?>

 
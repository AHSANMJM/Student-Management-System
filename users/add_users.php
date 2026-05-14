<?php include('../dbconnect/connection.php'); ?>
<?php

	$users = array(
			"username"=>$_POST['username'],
			"password"=>md5($_POST['password']),
			"role"=>$_POST['role']
			);

		
		$users = $connection->query("INSERT INTO users (username, password, role) VALUES ('".$users['username']."', '".$users['password']."', '".$users['role']."')");
		echo json_encode($users, true);

?>


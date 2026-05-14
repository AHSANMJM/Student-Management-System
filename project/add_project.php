<?php
	include('../dbconnect/connection.php');

	
	$project = array(
			"project_id"=>$_POST['project_id'],
			"project_name"=>$_POST['project_name']
			);

		
		$project = $connection->query("INSERT INTO project(project_id, project_name) VALUES ('".$project['project_id']."', '".$project['project_name']."')");
		echo json_encode($project, true);




?>


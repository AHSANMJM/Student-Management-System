<?php include('../dbconnect/connection.php'); ?>
<?php

	$courseprojects = array(
			"course_id"=>$_POST['course_id'],
			"project_id"=>$_POST['project_id'],
			"duration"=>$_POST['duration']
			);

		
		$courseprojects = $connection->query("INSERT INTO courseprojects (course_id, project_id, duration) VALUES ('".$courseprojects['course_id']."', '".$courseprojects['project_id']."', '".$courseprojects['duration']."')");
		echo json_encode($courseprojects, true);

?>

<?php //(db - courseprojects ) course_id  project_id duration   ?>
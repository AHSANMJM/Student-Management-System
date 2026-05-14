<?php include('../dbconnect/connection.php'); ?>
<?php

	$ids = $_POST['course_id'];

	$delete = $connection->query("DELETE FROM course WHERE course_id = '$ids'");
?>
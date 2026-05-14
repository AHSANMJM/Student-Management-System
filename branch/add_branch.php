<?php include('../dbconnect/connection.php'); ?>
<?php

	$branch = array(
			"branch_id"=>$_POST['branch_id'],
			"branch_name"=>$_POST['branch_name'],
			"branch_place"=>$_POST['branch_place']
			);

		
		$branch = $connection->query("INSERT INTO branch (branch_id, branch_name, branch_place) VALUES ('".$branch['branch_id']."', '".$branch['branch_name']."', '".$branch['branch_place']."')");
		echo json_encode($branch, true);

?>


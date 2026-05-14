<?php include('../dbconnect/connection.php'); ?>
<?php
	
	$ids = $_POST['student_id'];
	$sql = $connection->query("SELECT id FROM students where student_id='$student_id'"); 
	 while($row = $sql->fetch_array()) { 
		$ids = $row['id'];
	 }
	 $delete = $connection->query("DELETE FROM students WHERE id  = '$ids'");
?>

<?php //  student_id, first_name, last_name, street, city, birthday ?>
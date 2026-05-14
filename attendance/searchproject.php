<?php include('../dbconnect/connection.php'); ?>
<?php

$course = $_GET["course"];

if($course!="")
{
    echo "<select>";
    $query = mysqli_query($connection,"SELECT project_id FROM courseprojects WHERE course_id='$course'");
        while($row=mysqli_fetch_array($query))
        {
            echo "<option value='".$row['project_id']."'> ".$row['project_id']."</option> ";
        }
    echo "</select>";	
}  
         


?>
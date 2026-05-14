<?php include('../dbconnect/connection.php'); ?>
<?php include('../inc/menu.php'); ?>
<meta charset="utf-8"/>
<link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/vendor/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../assets/vendor/linearicons/style.css">
  <link rel="stylesheet" href="../assets/vendor/chartist/css/chartist-custom.css">

  <link rel="stylesheet" href="../assets/css/main.css">

<script src="../assets/vendor/jquery/jquery.min.js"></script>
<script type="text/javascript" src="../assets/vendor/jquery/jquery.dataTables.min.js"></script>
<script src="../assets/vendor/bootstrap/js/bootstrap.min.js"></script>
  

<div class="modal-content">
    <div class="modal-header">
        
			<h4 class="modal-title">Student Attendance</h4>
        </div>
        <div class="modal-body">
		
		<form action="" method="POST" enctype="multipart/form-data" id="attendance_form">
			
			<table border='0' width='100%'>
				<tr>
					<td>
						<center> <label>Batch</label> </center>
					</td>
					<td> &nbsp; &nbsp; &nbsp; </td>
					<td>
						<center>  <label>Course ID</label>  </center>
					</td>
					<td> &nbsp; &nbsp; &nbsp; </td>
					<td>
						<center> <label>project ID</label>	</center>
					</td>
					<td> &nbsp; &nbsp; &nbsp; </td>
					<td>
						<center> <label>Date</label>	</center>
					</td>
				</tr>	
				<tr>
					<td>
					  <div class="form-group">
						<select name='batch' id='batch' class='form-control'>
						  <option value="<?php echo @$batch; ?>"> <?php echo @$batch; ?> </option>
						  <option value="2015"> 2015 </option> 
						  <option value="2016"> 2016 </option> 
						  <option value="2017"> 2017 </option> 
						  <option value="2018"> 2018 </option> 
						  <option value="2019"> 2019 </option> 
						  <option value="2020"> 2020 </option> 
						  <option value="2021"> 2021 </option> 
						  <option value="2022"> 2022 </option> 
						  <option value="2023"> 2023 </option> 
						  <option value="2024"> 2024 </option> 
						  <option value="2025"> 2025 </option> 
						  <option value="2026"> 2026 </option> 
						  <option value="2027"> 2027 </option> 
						  <option value="2028"> 2028 </option> 
						  <option value="2029"> 2029 </option> 
						  <option value="2030"> 2030 </option> 
						 </select> 
						 </div>
					</td>
					<td> &nbsp; </td>
					<td>
						<div class="form-group">
							<select name='course_id' id='course_id' class='form-control' onchange="change_course()">
								<option>  </option>
								<?php
								$query = mysqli_query($connection,"SELECT course_id FROM course");
								while($row=mysqli_fetch_array($query))
								{
									echo "<option value='".$row['course_id']."'> ".$row['course_id']."</option> ";
								}
								?> 
							</select>
						</div>
					</td>
					<td> &nbsp; </td>
					<td> 
						<div class="form-group">
						<select id="project"  class='form-control' name="project_id" onchange="document.getElementById('selected_text').value=this.options[this.selectedIndex].text"> 
						</select>

						<script type="text/javascript">
						  function change_course(){
							  var xmlhttp = new XMLHttpRequest();
							  xmlhttp.open("GET", "searchproject.php?course="+document.getElementById("course_id").value,false);
							  xmlhttp.send(null);
							  document.getElementById("project").innerHTML=xmlhttp.responseText;
							}
						</script>
						</div>
					</td>
					<td> &nbsp; </td>
					<td>
						<div class="form-group">
							<input type="date" name="attDate" id="attDate" class="form-control">
						</div>		
					</td>
					<td> &nbsp; </td>
					<td>
						<div class="form-group">
							<input type="submit" name="ok" value="OK" class="btn btn-primary" />
						</div>
					</td>
				</tr>
			</table>
 
<hr>
			<table border="0">  
				<tr>
					<td colspan="2">
						
					</td>
				</tr>
				
				<?php
				if(isset($_POST['ok']))
					{
					@$course_id = $_POST['course_id'];
					@$batch = $_POST['batch'];
					@$project_id = $_POST['project_id'];
					@$attdate = $_POST['attDate'];
					
					echo "<tr><td>"; 
					echo "<h4> Batch: $batch </h4>";
					echo "</td> <td>";
					echo "<h4>&nbsp;&nbsp;  Course ID: $course_id </h4>";
					echo "</td><td>";
					echo "<h4>&nbsp;&nbsp; Project ID: $project_id </h4>";
					echo "</td><td>";
					echo "<h4>&nbsp;&nbsp; Date: $attdate </h4>";
					echo "</td></tr></table> ";
					
					echo '
					<table><td>
					<tr>
					<td colspan="3">
						<div class="modal-footer"></div>
					</td>
				</tr>
				<tr>
					<th width="30%">
						<label>Student ID</label>
					</th>
					<th width="30%"> 
						<center>	
						<label>Attendance</label>
						</center>
					</th>
				</tr>
				<tr>
					<td colspan="2">
						<div class="modal-footer"></div>
					</td>
				</tr>
				
				<tr>';
					}
				?>
				
					<tbody>
					
<?php
@$course_id = $_POST['course_id'];
@$batch = $_POST['batch'];
@$date = $_POST['attDate'];
@$project_id = $_POST['project_id'];
					
if(isset($_POST['ok']))
{

	
	echo "<input type='hidden' name='getbatch' id='getbatch' class='form-control' value='$batch'>
	<input type='hidden' name='getcourseid' id='getcourseid' class='form-control' value='$course_id'>
	<input type='hidden' name='getprojectid' id='getprojectid' class='form-control' value='$project_id'>
	<input type='hidden' name='getdate' id='getdate' class='form-control' value='$date'>";
	
	$query1  = "SELECT * FROM attendance WHERE course_id='".$course_id."' AND batch='".$batch."' AND project_id='".$project_id."'";
	$result2 = mysqli_query($connection, $query1);
	$rowu = mysqli_fetch_array($result2); 
	$corpIDs = explode(",",$rowu['attendance']);
	
	$fQuery1 = mysqli_query($connection, "SELECT id FROM attendance WHERE batch='".$batch."' AND project_id='".$project_id."'");	
	$frow1 = mysqli_fetch_array($fQuery1);	
	$ids = $frow1['id'];	
	//echo $ids;
	echo "<input type='hidden' value='$ids' name='getID'>";				
	$query = mysqli_query($connection,"SELECT * FROM students WHERE batch=$batch && course_id='$course_id' ORDER BY student_id ASC");
	$i=0;
	$fQuery = mysqli_query($connection, "SELECT * FROM attendance");	
	$frow = mysqli_fetch_array($fQuery);
	if($frow['batch']=$batch && $frow['project_id']==$project_id){
	while($row=mysqli_fetch_array($query))
{ ?>
<tr>
	<td>
	<div class="form-group">
		<?php echo $row['student_id']; ?>
	</div>	
	</td>
	<td>
	<center>	
		<div class="form-group">
		<input type="checkbox" name="present[]"value="<?php echo $row['id'];?>" <?php 
		for($i=0; $i<sizeof($corpIDs); $i++){
		if($row['id']==$corpIDs[$i]){echo "checked";} 
		}
		?>>
		</div>
	</center>
	</td>
</tr>

<?php } ?> 
</tbody>
	</table>
			<?php
			if(isset($_POST['ok']))
					{ ?>
			<div id="result"></div>
			<div class="modal-footer">
			<input type="submit" name="update" class="btn btn-primary" " data-dismiss="modal" value="Update"/>
					</div><?php }?>

<?php	
	}else{
	while($row=mysqli_fetch_array($query))
	{ ?>
	<tr>
		<td>
		<div class="form-group">
		<?php 
			echo $row['student_id'];
		?>
		</div>	
		</td>
		<td>
		<center>	
		<div class="form-group">
		<input type="checkbox" name="present[]"value="<?php echo $row['id'];?>">
		<span class="checkmark"></span>
		</div>
		</center>
		</td>
	</tr>
		<?php } ?>
		
		</tbody>
	</table>
			<?php
			if(isset($_POST['ok']))
					{ ?>
			<div id="result"></div>
			<div class="modal-footer">
			<input type="submit" name="add" class="btn btn-primary" " data-dismiss="modal" value="Submit"/>
			</div>
					<?php }
}
					
}
		?>	
		
		</form>

      </div>
</div>	  

        

<?php

	@$course = $_GET["course"];
	@$present = $_POST['present'];
	@$project_id = $_POST['project_id'];
	@$getbatch = $_POST['getbatch'];
	@$getcourseid = $_POST['getcourseid'];
	@$getprojectid = $_POST['getprojectid'];
	@$getdate = $_POST['getdate'];


	
	if(isset($_POST['add']))
	{
		//echo $getbatch;
		//echo $getcourseid;
		//echo $getprojectid;
		//echo $getdate;

	for($i=0;$i<=sizeof($present); $i++){
		$arr[$i] = @$present[$i];
	}
	$data = array();

	foreach(@$arr as $team)
		$data[] = $team;

	$data = implode(",", $data);
	//echo $data;

	$sql = "INSERT INTO attendance(date, batch, course_id, project_id, attendance) VALUES ('$getdate', '$getbatch','$getcourseid','$getprojectid','$data')";

	mysqli_query($connection,$sql);
	}
	

	
if(isset($_POST['update']))
{
	$ids = $_POST['getID'];
	//$frow['batch']=$batch && $frow['project_id']==$project_id

for($i=0;$i<=sizeof($present); $i++){
		$arr[$i] = @$present[$i];
	}
	$data = array();

	foreach(@$arr as $team)
		$data[] = $team;

	$data = implode(",", $data);
	//echo $data;

	$sql = "UPDATE attendance SET attendance= '$data' WHERE id = $ids";

	mysqli_query($connection,$sql);
}
	
	
?>
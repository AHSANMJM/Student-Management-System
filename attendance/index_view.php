<?php include('../inc/menu.php'); ?>
<?php include('../dbconnect/connection.php'); ?>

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
  
 
<div class="main">
	<div class="main-content">
		<div class="col-md-12">
		<!-- BASIC TABLE -->
			<div class="panel">
				<div class="panel-heading">
					<h3 class="panel-title"><h3> Attendance Details</h3></h3>
				</div>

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
					
					<td> &nbsp; </td>
					<td>
						<div class="form-group">
							<input type="submit" name="ok" value="OK" class="btn btn-primary" />
						</div>
					</td>
				</tr>
			</table>
			</form>
 <hr>
				
				
				
				
<?php
if(isset($_POST['ok']))
{
	@$course_id = $_POST['course_id'];
	@$project_id = $_POST['project_id'];
	@$batch = $_POST['batch'];
	@$attdate = $_POST['attDate'];

	//echo $batch;
$query  = "SELECT * FROM attendance WHERE course_id='".$course_id."' AND batch='".$batch."' AND project_id='".$project_id."'";
$result2 = mysqli_query($connection, $query);
$rowu = mysqli_fetch_array($result2); 
$corpIDs = explode(",",$rowu['attendance']);
//$acorps = implode(',', $corpIDs); 

//echo sizeof($corpIDs);
//echo $corpIDs[1];


	echo "
		<table border='0'>
		<tr>
		<th><div class='form-group'>
			Student ID </div>
		</th>
		
	";
$pQuery = "SELECT * FROM courseprojects WHERE course_id='ICT01' AND project_id='PICTE01' ";
$presult= mysqli_query($connection,$pQuery);
while($prow = mysqli_fetch_array($presult)){
echo "<th> <div class='form-group'>";
	echo "&nbsp;". $prow['project_id']."&nbsp;";
echo "</div></th>";	
	
}


for($i=0; $i<sizeof($corpIDs); $i++){
$q=("select * from students WHERE id = '".$corpIDs[$i]."' ORDER BY id");
//$q=("SELECT * FROM students WHERE course_id='ICT01' ORDER BY id");

$result = mysqli_query($connection, $q);
while($g=mysqli_fetch_array($result)){
	echo "<tr> <td>";
	echo "<div class='form-group'>";
 echo "&nbsp;". $g['student_id']."&nbsp;";
 echo "</div>";
 echo "</td>";
 echo "<td> <center>";
 echo "<div class='form-group'>";
 if($g['id']==$corpIDs[$i]){
 echo "<span class='glyphicon glyphicon-ok'></span>";}
 else
	 echo " Not Submitted";
 echo "</div></center></td>";
 echo "<td> </td>";
 echo "</tr>";
}
}
echo "</table>";


	
}


	
?>



<script type="text/javascript">
    $(document).ready(function(){
		setInterval(function(){
        $('#table_content').load('fetch_attendance_for_view.php');
      }, 200);
    });
</script>
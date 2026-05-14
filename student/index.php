<?php include('../inc/menu.php'); ?>
<?php include('../dbconnect/connection.php'); ?>
<?
if(@$_SESSION['username']!=true || @$_SESSION['username']== "")
{
	header('location: ../index.php');
}

 $username= $_SESSION['username'];
 
 echo $username;
?>

<meta charset="utf-8"/>
<link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/vendor/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../assets/vendor/linearicons/style.css">
  <link rel="stylesheet" href="../assets/vendor/chartist/css/chartist-custom.css">

  <link rel="stylesheet" href="../assets/css/main.css">
 
 
 
<div class="main">  
      <!-- MAIN CONTENT -->
      <div class="main-content">
        <div class="col-md-12">
       
        <div id="result"></div>
      

		
              <!-- BASIC TABLE -->
              <div class="panel">
                <div class="panel-heading">
                  <h3 class="panel-title"><h3>Welcome, Manage Student</h3></h3>

                </div>
                <div class="col-sm-5">
                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add_new_student" >Add New</button>
                  
                </div>
                <br><br>
                
                <div id="table_content" class="panel-body"><br/><br/>

                </div>
              </div>
              <!-- END BASIC TABLE -->
            </div>
             
            </div>
            </div>
         <!-- add new student -->
  <div aria-hidden="true"  class="modal fade add_new_student" id="add_new_student" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add New student</h4>
        </div>
<?php //  student_id, first_name, last_name, street, city, birthday ?>
        <div class="modal-body">
          <form action="" method="" enctype="multipart/form-data" id="student_form">
						
             <div class="form-group">
                <label> Student ID </label>
                <input type="text" name="student_id" id="student_id" class="form-control" placeholder="Student ID"></input>
              </div>
			  
            <div class="form-group">
                <label> First Name </label>
                <input type="text" name="first_name" id="first_name" class="form-control" placeholder="First Name"></input>		
              </div>
			  
             <div class="form-group">
                <label> Last Name </label>
                <input type="text" name="last_name" id="last_name" class="form-control" placeholder="Last Name"></input>
              </div>

			   <div class="form-group">
                <label>Gender</label>
				<select name='gender' id='gender' class='form-control'>
				<option>  </option>
				<option value="Male"> Male </option>
				<option value="Female"> Female </option>
				</select>
              </div>
			  
            <div class="form-group">
			<label> Date of Birth </label>
				<input type="date" name="birthday" id="birthday" class="form-control">
			</div>
			
             <div class="form-group">
                <label> address </label>
                <input type="text" name="address" id="address" class="form-control" placeholder="address"></input>
              </div>
			  
            <div class="form-group">
                <label> city </label>
                <input type="text" name="city" id="city" class="form-control" placeholder="city"></input>		
              </div>
			  
             <div class="form-group">
                <label> phone_no </label>
                <input type="text" name="phone_no" id="phone_no" class="form-control" placeholder="phone_no"></input>
              </div>
			  
            <div class="form-group">
                <label> email_id </label>
                <input type="text" name="email_id" id="email_id" class="form-control" placeholder="email_id"></input>		
              </div>
			  			
             <div class="form-group">
                <label> parent_fname </label>
                <input type="text" name="parent_fname" id="parent_fname" class="form-control" placeholder="parent_fname"></input>
              </div>

			  <div class="form-group">
                <label> blood_group </label>
				<select name='blood_group' id='blood_group' class='form-control'>
				<option>  </option>
				<option value="A+"> A+ </option>
				<option value="A-"> A- </option>
				<option value="B+"> B+ </option>
				<option value="B-"> B- </option>
				<option value="AB+"> AB+ </option>
				<option value="AB-"> AB- </option>
				<option value="O+"> O+ </option>
				<option value="O-"> O- </option>
				
				</select>
              </div>
			  
			  <div class="form-group">
                <label> batch </label>
                <input type="text" name="batch" id="batch" class="form-control" placeholder="batch"></input>		
              </div>
			  			  
			  <div class="form-group">
                <label> branch_id </label>
				<select name='branch_id' id='branch_id' class='form-control' >
				<option> </option>
				<?php
				$query = mysqli_query($connection,"SELECT branch_id FROM branch");
				while($row=mysqli_fetch_array($query))
				{
					echo "<option value='".$row['branch_id']."'> ".$row['branch_id']."</option> ";
					}
				?> 
				</select>
              </div>
			  
			  <div class="form-group">
                <label> course_id </label>
				<select name='course_id' id='course_id' class='form-control' >
				<option> </option>
				<?php
				$query = mysqli_query($connection,"SELECT course_id FROM course");
				while($row=mysqli_fetch_array($query))
				{
					echo "<option value='".$row['course_id']."'> ".$row['course_id']."</option> ";
					}
				?> 
				</select>
              </div>
			  
              <div id="result"></div>
              <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           <button type="button" class="btn btn-primary" id="add_student" name="add_student">Add</button>
        </div>
          </form>
        </div>
        
      </div>
      
    </div>
  </div>


   <!-- delete students -->
  <?php 
    $students = $connection->query("SELECT * FROM students");
    while($row = $students->fetch_array()) { ?>

  <div aria-hidden="true" class="modal fade delete_student" id="delete_student<?php echo $row['id']?>" role="dialog">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Are you sure ?</h4>
        </div>
        <div class="modal-body">
          <p>Want to delete this student ID: <?php echo $row['student_id']?></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-danger" id="delete_student" data-id="<?php echo $row['id']?>">Delete</button>
        </div>
      </div>
    </div>
  </div>

 <?php }
 
  ?>
  
  
  <!-- update student  -->
<?php 
  $select_update = $connection->query("SELECT * FROM students");
  while($fetch = $select_update->fetch_array()) {

?>
  <div class="modal fade" id="edit_student<?php echo $fetch['id']?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Edit Room</h4>
        </div>
        <div class="modal-body">
          <form action="edit_student.php?student_id=<?php echo $fetch['student_id'];?>" method="post" enctype="multipart/form-data" id="form_room">

            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" id="first_name" class="form-control" placeholder="First Name" value="<?php echo $fetch['first_name'];?>" ></input>		
              </div>
			  
             <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" id="last_name" class="form-control" placeholder="Last Name" value="<?php echo $fetch['last_name'];?>" ></input>
              </div>
			  
            <div class="form-group">
                <label>Gender</label>
				<select name='gender' id='gender' class='form-control'>
				<option value="<?php echo $fetch['gender'];?>"> <?php echo $fetch['gender'];?> </option>
				<option value="Male"> Male </option>
				<option value="Female"> Female </option>
				</select>
              </div>
			  
            <div class="form-group">
			<label> Date of Birth </label>
				<input type="date" name="birthday" id="birthday" class="form-control" value="<?php echo $fetch['birthday'];?>" >
			</div>
			
             <div class="form-group">
                <label> address </label>
                <input type="text" name="address" id="address" class="form-control" placeholder="address" value="<?php echo $fetch['first_name'];?>" ></input>
              </div>
			  
            <div class="form-group">
                <label> city </label>
                <input type="text" name="city" id="city" class="form-control" placeholder="city" value="<?php echo $fetch['city'];?>" ></input>		
              </div>
			  
             <div class="form-group">
                <label> phone_no </label>
                <input type="text" name="phone_no" id="phone_no" class="form-control" placeholder="phone_no" value="<?php echo $fetch['phone_no'];?>" ></input>
              </div>
			  
            <div class="form-group">
                <label> email_id </label>
                <input type="text" name="email_id" id="email_id" class="form-control" placeholder="email_id" value="<?php echo $fetch['email_id'];?>" ></input>		
              </div>
			  			
             <div class="form-group">
                <label> parent_fname </label>
                <input type="text" name="parent_fname" id="parent_fname" class="form-control" placeholder="parent_fname" value="<?php echo $fetch['parent_fname'];?>" ></input>
              </div>

			  <div class="form-group">
                <label> blood_group </label>
				<select name='blood_group' id='blood_group' class='form-control'>
				<option value="<?php echo $fetch['blood_group'];?>"> <?php echo $fetch['blood_group'];?> </option>
				<option value="A+"> A+ </option>
				<option value="A-"> A- </option>
				<option value="B+"> B+ </option>
				<option value="B-"> B- </option>
				<option value="AB+"> AB+ </option>
				<option value="AB-"> AB- </option>
				<option value="O+"> O+ </option>
				<option value="O-"> O- </option>
				
				</select>
              </div>
			  
			  <div class="form-group">
                <label> batch </label>
                <input type="text" name="batch" id="batch" class="form-control" placeholder="batch" value="<?php echo $fetch['batch'];?>" ></input>		
              </div>
			  			  
			  <div class="form-group">
                <label> branch_id </label>
				<select name='branch_id' id='branch_id' class='form-control' >
				<option value="<?php echo $fetch['branch_id'];?>"> <?php echo $fetch['branch_id'];?> </option>
				<?php
				$query = mysqli_query($connection,"SELECT branch_id FROM branch");
				while($row=mysqli_fetch_array($query))
				{
					echo "<option value='".$row['branch_id']."'> ".$row['branch_id']."</option> ";
					}
				?> 
				</select>
              </div>
			  
			  <div class="form-group">
                <label> course_id </label>
				<select name='course_id' id='course_id' class='form-control' >
				<option value="<?php echo $fetch['course_id'];?>"> <?php echo $fetch['course_id'];?> </option>
				<?php
				$query = mysqli_query($connection,"SELECT course_id FROM course");
				while($row=mysqli_fetch_array($query))
				{
					echo "<option value='".$row['course_id']."'> ".$row['course_id']."</option> ";
					}
				?> 
				</select>
              </div>
             
              <div id="result"></div>
              <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           <button type="submit" class="btn btn-warning" id="edit_student" name="edit_student">Save</button>
        </div>
          </form>
        </div>
        
      </div>
      
    </div>
  </div>

<?php } ?>
<div class="clearfix"></div>
    <footer>
      <div class="container-fluid">
      
      </div>
    </footer>
  </div>
  <!-- END WRAPPER -->
  <!-- Javascript -->
  
<script src="../assets/vendor/jquery/jquery.min.js"></script>
<script type="text/javascript" src="../assets/vendor/jquery/jquery.dataTables.min.js"></script>
<script src="../assets/vendor/bootstrap/js/bootstrap.min.js"></script>
  

  <script type="text/javascript">
    $(document).ready(function(){
      $('#add_student').click(function(){
        var student_id = $('#student_id').val();
        var first_name = $('#first_name').val();
        var last_name = $('#last_name').val();
        var gender = $('#gender').val();
		var birthday = $('#birthday').val();
		var address = $('#address').val();
        var city = $('#city').val();
        var phone_no = $('#phone_no').val();
        var email_id = $('#email_id').val();
		var parent_fname = $('#parent_fname').val();
		var blood_group = $('#blood_group').val();
        var batch = $('#batch').val();
        var branch_id = $('#branch_id').val();
        var course_id = $('#course_id').val();
		
        // alert(students);
        $.ajax({
          url:"add_student.php",
          type:"POST",
          data:{student_id:student_id, first_name:first_name, last_name:last_name, gender:gender, birthday:birthday, address:address, city:city, phone_no:phone_no, email_id:email_id, parent_fname:parent_fname, blood_group:blood_group, batch:batch, branch_id:branch_id, course_id:course_id},
          dataType:"JSON",
          success:function(data){
            $('.add_new_student').modal('hide');
            
          }
        });

        $('#student_form').trigger('reset');
      });

      setInterval(function(){
        $('#table_content').load('fetch_student.php');
      }, 200);
    });


    $(document).on('click', '#delete_student', function(){
      var ids = $(this).data('id');
      // alert(ids);
      $.ajax({
        url:"delete_student.php",
        type:"post",
        data:"student_id="+ids,
        success:function(data){
          $('.delete_student').modal('hide');
        }
      });
    });
  </script>
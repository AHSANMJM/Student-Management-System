<?php include('../inc/menu.php'); ?>
<?php include('../dbconnect/connection.php'); ?>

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
                  <h3 class="panel-title"><h3>Welcome, Manage courseprojects</h3></h3>

                </div>
                <div class="col-sm-5">
                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add_new_courseprojects" >Add New</button>
                  
                </div>
                <br><br>
                
                <div id="table_content" class="panel-body"><br/><br/>

                </div>
              </div>
              <!-- END BASIC TABLE -->
            </div>
             
            </div>
            </div>
         <!-- add new courseprojects -->
  <div aria-hidden="true"  class="modal fade add_new_courseprojects" id="add_new_courseprojects" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add New courseprojects</h4>
        </div>
		
        <div class="modal-body">
          <form action="" method="" enctype="multipart/form-data" id="courseprojects_form">
		  
			<div class="form-group">
                <label>Course ID</label>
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
			  
			   <div class="form-group">
                <label>project ID </label>
				<select name='project_id' id='project_id' class='form-control'>
				<option>  </option>
				<?php
				$query = mysqli_query($connection,"SELECT project_id FROM project");
				while($row=mysqli_fetch_array($query))
				{
					echo "<option value='".$row['project_id']."'> ".$row['project_id']."</option> ";
					}
				?> 
				</select>
              </div>
			  
             <div class="form-group">
                <label>Duration</label>
                <input type="text" name="duration" id="duration" class="form-control" placeholder="Duration"></input>
              </div>

            <div id="result"></div>
              <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           <button type="button" class="btn btn-primary" id="add_courseprojects" name="add_courseprojects">Add</button>
        </div>
          </form>
        </div>
        
      </div>
      
    </div>
  </div>


   <!-- delete courseprojects -->
  <?php 
    $courseprojects = $connection->query("SELECT * FROM courseprojects");
    while($row = $courseprojects->fetch_array()) { ?>


  <div aria-hidden="true" class="modal fade delete_courseprojects" id="delete_courseprojects<?php echo $row['id']?>" role="dialog">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Are you sure ?</h4>
        </div>
        <div class="modal-body">
          <p>Want to delete this courseprojects ?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-danger" id="delete_courseprojects" data-id="<?php echo $row['id']?>">Delete</button>
        </div>
      </div>
    </div>
  </div>

 <?php }
 
  ?>
  
  
  <!-- update room  -->
<?php 
  $select_update = $connection->query("SELECT * FROM courseprojects");
  while($fetch = $select_update->fetch_array()) {

?>
  <div class="modal fade" id="edit_courseprojects<?php echo $fetch['id']?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Edit Room</h4>
        </div>
        <div class="modal-body">
          <form action="edit_courseprojects.php?id=<?php echo $fetch['id'];?>" method="post" enctype="multipart/form-data" id="form_courseprojects">

			<div class="form-group">
                <label>Course ID</label>
				<select name='course_id'  id='course_id'  class='form-control' >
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
			  
			  <div class="form-group">
                <label>project ID</label>
				<select name='project_id' id='project_id'  class='form-control' >
				<option value="<?php echo $fetch['project_id'];?>"> <?php echo $fetch['project_id'];?> </option>
				<?php
				$query = mysqli_query($connection,"SELECT project_id FROM project");
				while($row=mysqli_fetch_array($query))
				{
					echo "<option value='".$row['project_id']."'> ".$row['project_id']."</option> ";
					}
				?>
				</select>
              </div>
             
			 <div class="form-group">
                <label>Duration</label>
                <input type="text" name="duration" id="duration" class="form-control" placeholder="Duration" value="<?php echo $fetch['duration'];?>"></input>
              </div>
			  
              <div id="result"></div>
              <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           <button type="submit" class="btn btn-warning" id="edit_courseprojects" name="edit_courseprojects">Save</button>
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
        <p class="copyright">&copy; 2023 All Rights Reserved.</p>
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
      $('#add_courseprojects').click(function(){
        var course_id = $('#course_id').val();
        var project_id = $('#project_id').val();
        var duration = $('#duration').val();
       
        // alert(courseprojects);
        $.ajax({
          url:"add_courseprojects.php",
          type:"POST",
          data:{course_id:course_id, project_id:project_id, duration:duration},
          dataType:"JSON",
          success:function(data){
            $('.add_new_courseprojects').modal('hide');
            
          }
        });

        $('#courseprojects_form').trigger('reset');
      });

      setInterval(function(){
        $('#table_content').load('fetch_courseprojects.php');
      }, 200);
    });


    $(document).on('click', '#delete_courseprojects', function(){
      var ids = $(this).data('id');
      // alert(ids);
      $.ajax({
        url:"delete_courseprojects.php",
        type:"post",
        data:"id="+ids,
        success:function(data){
          $('.delete_courseprojects').modal('hide');
        }
      });
    });
  </script>
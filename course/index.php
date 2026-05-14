<?php include('../dbconnect/connection.php'); ?>

<?php include('../inc/menu.php'); ?>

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
        <p id="course_success">
          <?php
          if(isset($_SESSION['course_success'])){
            echo $_SESSION['course_success'];
            session_unset($_SESSION['course_success']);
          }
          ?>

        </p>
        <div id="result"></div>
      
        
              <!-- BASIC TABLE -->
              <div class="panel">
                <div class="panel-heading">
                  <h3 class="panel-title"><h3>Welcome, Manage Grade</h3></h3>

                </div>
                <div class="col-sm-5">
                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add_new_course" >Add New</button>
                  
                </div>
                <br><br>
                
                <div id="table_content" class="panel-body"><br/><br/>

                </div>
              </div>
              <!-- END BASIC TABLE -->
            </div>
             
            </div>
            </div>
         <!-- add new course -->
  <div aria-hidden="true"  class="modal fade add_new_course" id="add_new_course" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add New Grade</h4>
        </div>
        <div class="modal-body">
          <form action="" method="" enctype="multipart/form-data" id="course_form">
             <div class="form-group">
                <label>Grade ID</label>
                <input type="text" name="course_id" id="course_id" class="form-control" placeholder="Enter course ID"></input>
              </div>

             
               <div class="form-group">
                <label>Grade </label>
				<select name='course_type' id='course_type' class='form-control'>
				<option value=""> -SELECT GRADE- </option>
				<option value="Grade 6"> Grade 6</option>
				<option value="Grade 7"> Grade 7 </option>
				<option value="Grade 8"> Grade 8 </option>
				<option value="Grade 9"> Grade 9</option>
				<option value="Grade 10"> Grade 10 </option>
				<option value="Grade 11"> Grade 11 </option>
				</select>
              </div>

               <div class="form-group">
                <label>Grade Type</label>
                <select name="course_name" id="course_name" class="form-control">
				<option value=""> -SELECT GRADE TYPE- </option>
				<option value="A"> A</option>
				<option value="B"> B</option>
				<option value="C"> C</option>
				<option value="D"> D</option>
				</select>				
              </div>
              <div id="result"></div>
              <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           <button type="button" class="btn btn-primary" id="add_course" name="add_course">Add</button>
        </div>
          </form>
        </div>
        
      </div>
      
    </div>
  </div>


   <!-- delete courses -->
  <?php 
    $courses = $connection->query("SELECT * FROM course");
    while($row = $courses->fetch_array()) { ?>


  <div aria-hidden="true" class="modal fade delete_course" id="delete_course<?php echo $row['course_id']?>" role="dialog">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Are you sure ?</h4>
        </div>
        <div class="modal-body">
          <p>Want to delete this Course ?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-danger" id="delete_course" data-id="<?php echo $row['course_id']?>">Delete</button>
        </div>
      </div>
    </div>
  </div>

 <?php }
 
  ?>
  
  
  <!-- update course  -->
<?php 
  $select_update = $connection->query("SELECT * FROM course");
  while($fetch = $select_update->fetch_array()) {

?>
  <div class="modal fade" id="edit_course<?php echo $fetch['course_id']?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Edit course</h4>
        </div>
        <div class="modal-body">
          <form action="edit_course.php?course_id=<?php echo $fetch['course_id'];?>" method="post" enctype="multipart/form-data" id="form_course">

             <div class="form-group">
                <label>course Name</label>
                <input type="text" name="course_name" id="course_name" class="form-control" value="<?php echo $fetch['course_name'];?>" ></input>
              
              </div>
			  
			  <div class="form-group">
                <label>Course Type</label>
				<select name='course_type'  id='course_type'  class='form-control' >
				<option value="<?php echo $fetch['course_type'];?>"> <?php echo $fetch['course_type'];?> </option>
				<option value="Level I"> Level I </option>
				<option value="Level II"> Level II </option>
				<option value="Level III"> Level III </option>
				</select>
              </div>
			  
			  <div class="form-group">
                <label>course Fee</label>
                <input type="text" name="fee" id="fee" class="form-control" value="<?php echo $fetch['fee'];?>"></input>				
              </div>
              <div id="result"></div>
              <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           <button type="submit" class="btn btn-warning" id="edit_course" name="edit_course">Save</button>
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
      $('#add_course').click(function(){
        var course_id = $('#course_id').val();
        var course_name = $('#course_name').val();
        var course_type = $('#course_type').val();
        var fee = $('#fee').val();
       

        // alert(courses);
        $.ajax({
          url:"add_course.php",
          type:"POST",
          data:{course_id:course_id, course_name:course_name, course_type:course_type, fee:fee},
          dataType:"JSON",
          success:function(data){
            $('.add_new_course').modal('hide');
            
          }
        });

        $('#course_form').trigger('reset');
      });

      setInterval(function(){
        $('#table_content').load('fetch_course.php');
      }, 200);
    });


    $(document).on('click', '#delete_course', function(){
      var ids = $(this).data('id');
      // alert(ids);
      $.ajax({
        url:"delete_course.php",
        type:"post",
        data:"course_id="+ids,
        success:function(data){
          $('.delete_course').modal('hide');
        }
      });
    });
  </script>
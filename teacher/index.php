<?php
  include('../dbconnect/connection.php');
?>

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
        <p id="teacher_success">
          <?php
          if(isset($_SESSION['teacher_success'])){
            echo $_SESSION['teacher_success'];
            session_unset($_SESSION['teacher_success']);
          }
          ?>

        </p>
        <div id="result"></div>
      
        
              <!-- BASIC TABLE -->
              <div class="panel">
                <div class="panel-heading">
                  <h3 class="panel-title"><h3>Welcome, Manage teacher</h3></h3>

                </div>
                <div class="col-sm-5">
                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add_new_teacher" >Add New</button>
                  
                </div>
                <br><br>
                
                <div id="table_content" class="panel-body"><br/><br/>

                </div>
              </div>
              <!-- END BASIC TABLE -->
            </div>
             
            </div>
            </div>
         <!-- add new teacher -->
  <div aria-hidden="true"  class="modal fade add_new_teacher" id="add_new_teacher" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add New teacher</h4>
        </div>

        <div class="modal-body">
          <form action="" method="" enctype="multipart/form-data" id="teacher_form">
						
             <div class="form-group">
                <label>Teacher ID</label>
                <input type="text" name="teacher_id" id="teacher_id" class="form-control" placeholder="Teacher ID"></input>
              </div>
			  
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="teacher_fname" id="teacher_fname" class="form-control" placeholder="First Name"></input>		
              </div>
			  
             <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="teacher_lname" id="teacher_lname" class="form-control" placeholder="Last Name"></input>
              </div>
			  
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="teacher_address" id="teacher_address" class="form-control" placeholder="Address"></input>		
              </div>
			  
             <div class="form-group">
                <label>Phone</label>
                <input type="text" name="teacher_phone" id="teacher_phone" class="form-control" placeholder="Phone"></input>
              </div>
			  
            <div class="form-group">
			<label>E-mail</label>
				<input type="text" name="teacher_email" id="teacher_email" class="form-control" placeholder="E-mail">
			</div>

              <div id="result"></div>
              <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           <button type="button" class="btn btn-primary" id="add_teacher" name="add_teacher">Add</button>
        </div>
          </form>
        </div>
        
      </div>
      
    </div>
  </div>


   <!-- delete teachers -->
  <?php 
    $teachers = $connection->query("SELECT * FROM teacher");
    while($row = $teachers->fetch_array()) { ?>

  <div aria-hidden="true" class="modal fade delete_teacher" id="delete_teacher<?php echo $row['teacher_id']?>" role="dialog">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Are you sure ?</h4>
        </div>
        <div class="modal-body">
          <p>Want to delete this teacher ?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-danger" id="delete_teacher" data-id="<?php echo $row['teacher_id']?>">Delete</button>
        </div>
      </div>
    </div>
  </div>

 <?php }
 
  ?>
  
  
  <!-- update teacher  -->
<?php 
  $select_update = $connection->query("SELECT * FROM teacher");
  while($fetch = $select_update->fetch_array()) {

?>
  <div class="modal fade" id="edit_teacher<?php echo $fetch['teacher_id']?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Edit teacher</h4>
        </div>
        <div class="modal-body">
          <form action="edit_teacher.php?teacher_id=<?php echo $fetch['teacher_id'];?>" method="post" enctype="multipart/form-data" id="form_teacher">

            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="teacher_fname" id="teacher_fname" class="form-control" placeholder="First Name" value="<?php echo $fetch['teacher_fname'];?>" ></input>		
              </div>
			  
             <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="teacher_lname" id="teacher_lname" class="form-control" placeholder="Last Name"  value="<?php echo $fetch['teacher_lname'];?>" ></input>
              </div>
			  
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="teacher_address" id="teacher_address" class="form-control" placeholder="Address"  value="<?php echo $fetch['teacher_address'];?>" ></input>		
              </div>
			  
             <div class="form-group">
                <label>Phone</label>
                <input type="text" name="teacher_phone" id="teacher_phone" class="form-control" placeholder="Phone" value="<?php echo $fetch['teacher_phone'];?>" ></input>
              </div>
			  
            <div class="form-group">
			<label>E-mail</label>
				<input type="text" name="teacher_email" id="teacher_email" class="form-control"  placeholder="E-mail" value="<?php echo $fetch['teacher_email'];?>" >
			</div>
             
              <div id="result"></div>
              <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           <button type="submit" class="btn btn-warning" id="edit_teacher" name="edit_teacher">Save</button>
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
  
<?php  // teacher_id,  teacher_fname, teacher_lname, teacher_address, teacher_phone, teacher_email ?>	
  <script type="text/javascript">
    $(document).ready(function(){
      $('#add_teacher').click(function(){
        var teacher_id = $('#teacher_id').val();
        var teacher_fname = $('#teacher_fname').val();
        var teacher_lname = $('#teacher_lname').val();
        var teacher_address = $('#teacher_address').val();
        var teacher_phone = $('#teacher_phone').val();
		var teacher_email = $('#teacher_email').val();

        // alert(teachers);
        $.ajax({
          url:"add_teacher.php",
          type:"POST",
          data:{teacher_id:teacher_id, teacher_fname:teacher_fname, teacher_lname:teacher_lname, teacher_address:teacher_address, teacher_phone:teacher_phone, teacher_email:teacher_email},
          dataType:"JSON",
          success:function(data){
            $('.add_new_teacher').modal('hide');
            
          }
        });

        $('#teacher_form').trigger('reset');
      });

      setInterval(function(){
        $('#table_content').load('fetch_teacher.php');
      }, 200);
    });


    $(document).on('click', '#delete_teacher', function(){
      var ids = $(this).data('id');
      // alert(ids);
      $.ajax({
        url:"delete_teacher.php",
        type:"post",
        data:"teacher_id="+ids,
        success:function(data){
          $('.delete_teacher').modal('hide');
        }
      });
    });
  </script>
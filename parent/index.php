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
        <p id="parent_success">
          <?php
          if(isset($_SESSION['parent_success'])){
            echo $_SESSION['parent_success'];
            session_unset($_SESSION['parent_success']);
          }
          ?>

        </p>
        <div id="result"></div>
      
        
              <!-- BASIC TABLE -->
              <div class="panel">
                <div class="panel-heading">
                  <h3 class="panel-title"><h3>Welcome, Manage parent</h3></h3>

                </div>
                <div class="col-sm-5">
                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add_new_parent" >Add New</button>
                  
                </div>
                <br><br>
                
                <div id="table_content" class="panel-body"><br/><br/>

                </div>
              </div>
              <!-- END BASIC TABLE -->
            </div>
             
            </div>
            </div>
         <!-- add new parent -->
  <div aria-hidden="true"  class="modal fade add_new_parent" id="add_new_parent" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add New parent</h4>
        </div>

        <div class="modal-body">
          <form action="" method="" enctype="multipart/form-data" id="parent_form">
			
			  <div class="form-group">
                <label>parent First Name</label>
                <input type="text" name="parent_fname" id="parent_fname" class="form-control" placeholder="Parent First Name"></input>
              </div>
			  
            <div class="form-group">
                <label>Parent Last Name</label>
                <input type="text" name="parent_lname" id="parent_lname" class="form-control" placeholder="Parent Last Name"></input>		
              </div>
			  
             <div class="form-group">
                <label>Address</label>
                <input type="text" name="parent_address" id="parent_address" class="form-control" placeholder="Address"></input>
              </div>
			  
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="parent_phone" id="parent_phone" class="form-control" placeholder="Phone"></input>		
              </div>
			  
             <div class="form-group">
                <label>E-mail</label>
                <input type="text" name="parent_email" id="parent_email" class="form-control" placeholder="E-mail"></input>
              </div>
			  
            <div class="form-group">
			<label>Srudent ID</label>
				<input type="text" name="student_id" id="student_id" class="form-control" placeholder="Srudent ID">
			</div>

              <div id="result"></div>
              <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           <button type="button" class="btn btn-primary" id="add_parent" name="add_parent">Add</button>
        </div>
          </form>
        </div>
        
      </div>
      
    </div>
  </div>


   <!-- delete parent -->
  <?php 
    $parent = $connection->query("SELECT * FROM parent");
    while($row = $parent->fetch_array()) { ?>

  <div aria-hidden="true" class="modal fade delete_parent" id="delete_parent<?php echo $row['id']?>" role="dialog">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Are you sure ?</h4>
        </div>
        <div class="modal-body">
          <p>Want to delete this parent ?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-danger" id="delete_parent" data-id="<?php echo $row['id']?>">Delete</button>
        </div>
      </div>
    </div>
  </div>

 <?php }
 
  ?>
  
  
  <!-- update parent  -->
<?php 
  $select_update = $connection->query("SELECT * FROM parent");
  while($fetch = $select_update->fetch_array()) {

?>
  <div class="modal fade" id="edit_parent<?php echo $fetch['id']?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Edit Room</h4>
        </div>
        <div class="modal-body">
          <form action="edit_parent.php?id=<?php echo $fetch['id'];?>" method="post" enctype="multipart/form-data" id="form_room">
		  
		  <div class="form-group">
                <label>Parent First Name</label>
                <input type="text" name="parent_fname" id="parent_fname" class="form-control" placeholder="Parent First Name" value="<?php echo $fetch['parent_fname'];?>" ></input>		
              </div>

            <div class="form-group">
                <label>Parent Last Name</label>
                <input type="text" name="parent_lname" id="parent_lname" class="form-control" placeholder="Parent Last Name" value="<?php echo $fetch['parent_lname'];?>" ></input>		
              </div>
			  
             <div class="form-group">
                <label>Address</label>
                <input type="text" name="parent_address" id="parent_address" class="form-control" placeholder="Address"  value="<?php echo $fetch['parent_address'];?>" ></input>
              </div>
			  
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="parent_phone" id="parent_phone" class="form-control" placeholder="Phone"  value="<?php echo $fetch['parent_phone'];?>" ></input>		
              </div>
			  
             <div class="form-group">
                <label>E-mail</label>
                <input type="text" name="parent_email" id="parent_email" class="form-control" placeholder="Total parent" value="<?php echo $fetch['parent_email'];?>" ></input>
              </div>
			  
            <div class="form-group">
			<label>Student ID</label>
				<input type="text" name="student_id" id="student_id" class="form-control" placeholder="Srudent ID" value="<?php echo $fetch['student_id'];?>" >
			</div>
             
              <div id="result"></div>
              <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           <button type="submit" class="btn btn-warning" id="edit_parent" name="edit_parent">Save</button>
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
  
<?php  // parent_fname,  parent_lname, parent_address, parent_phone, parent_email, student_id ?>	
  <script type="text/javascript">
    $(document).ready(function(){
      $('#add_parent').click(function(){
        var parent_fname = $('#parent_fname').val();
        var parent_lname = $('#parent_lname').val();
        var parent_address = $('#parent_address').val();
        var parent_phone = $('#parent_phone').val();
        var parent_email = $('#parent_email').val();
		var student_id = $('#student_id').val();

        // alert(parent);
        $.ajax({
          url:"add_parent.php",
          type:"POST",
          data:{parent_fname:parent_fname, parent_lname:parent_lname, parent_address:parent_address, parent_phone:parent_phone, parent_email:parent_email, student_id:student_id},
          dataType:"JSON",
          success:function(data){
            $('.add_new_parent').modal('hide');
            
          }
        });

        $('#parent_form').trigger('reset');
      });

      setInterval(function(){
        $('#table_content').load('fetch_parent.php');
      }, 200);
    });


    $(document).on('click', '#delete_parent', function(){
      var ids = $(this).data('id');
      // alert(ids);
      $.ajax({
        url:"delete_parent.php",
        type:"post",
        data:"id="+ids,
        success:function(data){
          $('.delete_parent').modal('hide');
        }
      });
    });
  </script>
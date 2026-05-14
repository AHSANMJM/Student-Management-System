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

        <div id="result"></div>
      
        
              <!-- BASIC TABLE -->
              <div class="panel">
                <div class="panel-heading">
                  <h3 class="panel-title"><h3>Welcome, Manage users</h3></h3>

                </div>
                <div class="col-sm-5">
                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add_new_users" >Add New</button>
                  
                </div>
                <br><br>
                
                <div id="table_content" class="panel-body"><br/><br/>

                </div>
              </div>
              <!-- END BASIC TABLE -->
            </div>
             
            </div>
            </div>
         <!-- add new users -->
  <div aria-hidden="true"  class="modal fade add_new_users" id="add_new_users" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add New users</h4>
        </div>
		
        <div class="modal-body">
          <form action="" method="" enctype="multipart/form-data" id="users_form">
			  
            
             <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" id="username" class="form-control" placeholder="username"></input>
              </div>

             <div class="form-group">
                <label>Password</label>
                <input type="text" name="password" id="password" class="form-control" placeholder="password"></input>
              </div>

            <div class="form-group">
				<label>Role</label>
				<select name='role' id='role' class='form-control'>
					<option value="user"> User </option> 
					<option value="admin"> Admin</option>
				</select> 
			</div>
            
			<div id="result"></div>
              <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           <button type="button" class="btn btn-primary" id="add_users" name="add_users">Add</button>
        </div>
          </form>
        </div>
        
      </div>
      
    </div>
  </div>


   <!-- delete brands -->
  <?php 
    $brands = $connection->query("SELECT * FROM users");
    while($row = $brands->fetch_array()) { ?>


  <div aria-hidden="true" class="modal fade delete_users" id="delete_users<?php echo $row['username']?>" role="dialog">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Are you sure ?</h4>
        </div>
        <div class="modal-body">
          <p>Want to delete this users ?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-danger" id="delete_users" data-id="<?php echo $row['username']?>">Delete</button>
        </div>
      </div>
    </div>
  </div>

 <?php }
 
  ?>
  
  
  <!-- update users  -->
<?php 
  $select_update = $connection->query("SELECT * FROM users");
  while($fetch = $select_update->fetch_array()) {

?>
  <div class="modal fade" id="edit_users<?php echo $fetch['username']?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Edit users</h4>
        </div>
        <div class="modal-body">
          <form action="edit_users.php?username=<?php echo $fetch['username'];?>" method="post" enctype="multipart/form-data" id="form_users">

		  
		  <div class="form-group">
                <label>username</label>
                <input type="text" name="username" id="username" class="form-control" value="<?php echo $fetch['username'];?>" readonly></input>
              </div>

             <div class="form-group">
                <label>Password</label>
                <input type="text" name="password" id="password" class="form-control" placeholder="users place"value="<?php echo $fetch['password'];?>"></input>
              </div>
			  
		  <div class="form-group">
		  <label>Role</label>
				<select name='role' id='role' class='form-control'>
					<option value="<?php echo $fetch['role']; ?>"> <?php echo $fetch['role']; ?> </option>
					<option value="admin"> Admin </option> 
					<option value="user"> User </option> 
				</select> 
			</div>
		            
              <div id="result"></div>
              <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           <button type="submit" class="btn btn-warning" id="edit_users" name="edit_users">Save</button>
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
      $('#add_users').click(function(){
        var username = $('#username').val();
        var password = $('#password').val();
		var role = $('#role').val();
       
        // alert(brands);
        $.ajax({
          url:"add_users.php",
          type:"POST",
          data:{username:username, password:password, role:role},
          dataType:"JSON",
          success:function(data){
            $('.add_new_users').modal('hide');
            
          }
        });

        $('#users_form').trigger('reset');
      });

      setInterval(function(){
        $('#table_content').load('fetch_users.php');
      }, 200);
    });


    $(document).on('click', '#delete_users', function(){
      var ids = $(this).data('id');
      // alert(ids);
      $.ajax({
        url:"delete_users.php",
        type:"post",
        data:"username="+ids,
        success:function(data){
          $('.delete_users').modal('hide');
        }
      });
    });
  </script>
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
                  <h3 class="panel-title"><h3>Welcome, Manage branch</h3></h3>

                </div>
                <div class="col-sm-5">
                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add_new_branch" >Add New</button>
                  
                </div>
                <br><br>
                
                <div id="table_content" class="panel-body"><br/><br/>

                </div>
              </div>
              <!-- END BASIC TABLE -->
            </div>
             
            </div>
            </div>
         <!-- add new branch -->
  <div aria-hidden="true"  class="modal fade add_new_branch" id="add_new_branch" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add New branch</h4>
        </div>
		
        <div class="modal-body">
          <form action="" method="" enctype="multipart/form-data" id="branch_form">
			  
             <div class="form-group">
                <label>branch ID</label>
                <input type="text" name="branch_id" id="branch_id" class="form-control" placeholder="branch ID"></input>
              </div>

             <div class="form-group">
                <label>branch name</label>
                <input type="text" name="branch_name" id="branch_name" class="form-control" placeholder="branch name"></input>
              </div>

             <div class="form-group">
                <label>branch place</label>
                <input type="text" name="branch_place" id="branch_place" class="form-control" placeholder="branch place"></input>
              </div>

             
              <div id="result"></div>
              <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           <button type="button" class="btn btn-primary" id="add_branch" name="add_branch">Add</button>
        </div>
          </form>
        </div>
        
      </div>
      
    </div>
  </div>


   <!-- delete brands -->
  <?php 
    $brands = $connection->query("SELECT * FROM branch");
    while($row = $brands->fetch_array()) { ?>


  <div aria-hidden="true" class="modal fade delete_branch" id="delete_branch<?php echo $row['branch_id']?>" role="dialog">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Are you sure ?</h4>
        </div>
        <div class="modal-body">
          <p>Want to delete this branch ?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-danger" id="delete_branch" data-id="<?php echo $row['branch_id']?>">Delete</button>
        </div>
      </div>
    </div>
  </div>

 <?php }
 
  ?>
  
  
  <!-- update branch  -->
<?php 
  $select_update = $connection->query("SELECT * FROM branch");
  while($fetch = $select_update->fetch_array()) {

?>
  <div class="modal fade" id="edit_branch<?php echo $fetch['branch_id']?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Edit branch</h4>
        </div>
        <div class="modal-body">
          <form action="edit_branch.php?branch_id=<?php echo $fetch['branch_id'];?>" method="post" enctype="multipart/form-data" id="form_branch">

		  
		  <div class="form-group">
                <label>branch name</label>
                <input type="text" name="branch_name" id="branch_name" class="form-control" value="<?php echo $fetch['branch_name'];?>"></input>
              </div>

             <div class="form-group">
                <label>branch place</label>
                <input type="text" name="branch_place" id="branch_place" class="form-control" placeholder="branch place"value="<?php echo $fetch['branch_place'];?>"></input>
              </div>
		  
		            
              <div id="result"></div>
              <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           <button type="submit" class="btn btn-warning" id="edit_branch" name="edit_branch">Save</button>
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
      $('#add_branch').click(function(){
        var branch_id = $('#branch_id').val();
        var branch_name = $('#branch_name').val();
        var branch_place = $('#branch_place').val();
       
        // alert(brands);
        $.ajax({
          url:"add_branch.php",
          type:"POST",
          data:{branch_id:branch_id, branch_name:branch_name, branch_place:branch_place},
          dataType:"JSON",
          success:function(data){
            $('.add_new_branch').modal('hide');
            
          }
        });

        $('#branch_form').trigger('reset');
      });

      setInterval(function(){
        $('#table_content').load('fetch_branch.php');
      }, 200);
    });


    $(document).on('click', '#delete_branch', function(){
      var ids = $(this).data('id');
      // alert(ids);
      $.ajax({
        url:"delete_branch.php",
        type:"post",
        data:"branch_id="+ids,
        success:function(data){
          $('.delete_branch').modal('hide');
        }
      });
    });
  </script>
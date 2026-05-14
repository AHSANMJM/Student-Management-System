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
					<h3 class="panel-title"><h3> Teacher Details</h3></h3>
				</div>
				
				<div id="table_content" class="panel-body"><br/><br/></div>
			</div>
        <!-- END BASIC TABLE -->
        </div>         
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function(){
		setInterval(function(){
        $('#table_content').load('fetch_teacher_for_view.php');
      }, 200);
    });
</script>
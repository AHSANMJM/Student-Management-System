<?php include('../dbconnect/connection.php'); ?>
<?php session_start(); ?>

<?php  $username = @$_SESSION['txt_username']; ?>

<?php

//echo $username;

if($username!=true){
  //echo "false";
  header('Location: ../index.php');
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
  <title>Student Management System</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
  <script src="../assets/vendor/bootstrap/jquery/jquery.min.js"></script>
  <script src="../assets/vendor/bootstrap/js/bootstrap.min.js"></script>
  
</head>
<body>

<nav class="navbar navbar-inverse">
  <div class="container-fluid">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>                        
      </button>
      <a class="navbar-brand" href="">Student Management System</a>
    </div>
	
	
	
<?php

$users = $connection->query("SELECT * FROM users WHERE username='$username'");
	while($row=$users->fetch_array()){
		//echo $row['role'];	


if ($row['role'] == 'admin')
{	

echo '			
	<div class="collapse navbar-collapse" id="myNavbar">
      <ul class="nav navbar-nav">
        <li class="dropdown">
          <a class="dropdown-toggle" data-toggle="dropdown" href="#">STUDENT <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="../student/index_view.php">View Students</a></li>
            <li><a href="../student/index.php">Manage Students</a></li>
            <li><a href="../parent/index_view.php">View Parents</a></li>
            <li><a href="../parent/index.php">Manage Parents</a></li>
			<li><a href="../attendance/index.php">Manage Attendance</a></li>
			<li><a href="../attendance/index_view.php">View Attendance</a></li>
          </ul>
        </li>
       <li class="dropdown">
          <a class="dropdown-toggle" data-toggle="dropdown" href="#">TEACHERS <span class="caret"></span></a>
          <ul class="dropdown-menu">
		   <li><a href="../teacher/index_view.php">View Teachers</a></li>
            <li><a href="../teacher/index.php">Manage Teachers</a></li>
			
          </ul>
        </li>
        <li class="dropdown">
          <a class="dropdown-toggle" data-toggle="dropdown" href="#">COURSES <span class="caret"></span></a>
          <ul class="dropdown-menu">
		   <li><a href="../course/index_view.php">View Courses</a></li>
            <li><a href="../course/index.php">Manage Courses</a></li>
			<li><a href="../project/index_view.php">View projects</a></li>
			<li><a href="../project/index.php">Manage projects</a></li>
			<li><a href="../courseprojects/index.php">Manage Course projects</a></li>
          </ul>
        </li>
		<li class="dropdown">
		<a class="dropdown-toggle" data-toggle="dropdown" href="#">BRANCH <span class="caret"></span></a>
		<ul class="dropdown-menu">
        <li><a href="../branch/index_view.php">View Branch</a></li>
		<li><a href="../branch/index.php">Manage Branch</a></li>
		</ul>
		</li>
	<li class="dropdown">
		<a class="dropdown-toggle" data-toggle="dropdown" href="#">ADMIN PANEL <span class="caret"></span></a>
		<ul class="dropdown-menu">
        <li><a href="../users/index.php">Manage Users</a></li>
		</ul>
	</li>
      </ul>
	  ';
}
else if($row['role'] == 'user')
{
echo '			
	<div class="collapse navbar-collapse" id="myNavbar">
      <ul class="nav navbar-nav">
        <li class="dropdown">
          <a class="dropdown-toggle" data-toggle="dropdown" href="#">STUDENTS <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="../student/index_view.php">View Students</a></li>
			  <li><a href="../parent/index_view.php">View Parents</a></li>
			  <li><a href="../attendance/index_view.php">View Attendance</a></li>
          </ul>
        </li>
       <li class="dropdown">
          <a class="dropdown-toggle" data-toggle="dropdown" href="#">TEACHERS <span class="caret"></span></a>
          <ul class="dropdown-menu">
           <li><a href="../teacher/index_view.php">View Teachers</a></li>
          </ul>
        </li>
        <li class="dropdown">
          <a class="dropdown-toggle" data-toggle="dropdown" href="#">COURSES <span class="caret"></span></a>
          <ul class="dropdown-menu">
             <li><a href="../course/index_view.php">View Courses</a></li>
			<li><a href="../project/index_view.php">View projects</a></li>
          </ul>
        </li>
		<li class="dropdown">
<a class="dropdown-toggle" data-toggle="dropdown" href="#">BRANCH <span class="caret"></span></a>
    <ul class="dropdown-menu">
        <li><a href="../branch/index_view.php">View Branch</a></li>
	</ul>
</li>
      </ul>
	  ';	
}
else
{header('location: ../logout/index.php');}
	}
?>
	  
      <ul class="nav navbar-nav navbar-right">
    <!--    <li><a href="#"><span class="glyphicon glyphicon-user"></span> Sign Up</a></li>	-->
        <li>
		
		<a href="#"><?php echo $username; ?> </a>
		</li>
		<li>
		
		<a href="../logout/index.php"><span class="glyphicon glyphicon-log-in"></span> Logout</a>
		</li>
      </ul>
    </div>
  </div>
</nav>
</body>
</html>

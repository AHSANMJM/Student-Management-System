<?php include('dbconnect/connection.php'); ?>
<?php
session_start();

@$username = strip_tags(@$_POST['txt_username']);
@$password = strip_tags(@$_POST['txt_password']);

//$password = md5($password);

$signin = @$_POST['btn_submit'];

if ($signin)
{
    if($username && $password)
    {
        $sun = $connection->query("SELECT * FROM users WHERE username='$username'");
        $md5password_login = md5($password);
        
        $numrows = mysqli_num_rows($sun);
        
        if ($numrows != 0)
        {
            while($row = $sun->fetch_array())
            {
                $dbusername = $row['username'];
                $dbpassword = $row['password'];
            }
            
            if($username == $dbusername && $md5password_login == $dbpassword)
            {
                $_SESSION['txt_username'] = $username;
                header('Location: student/index_view.php');
            }
            else
            {
                $error = "INCORRECT PASSWORD<br>";
            }
        }
        else
        {
            $error = "User doesn't exist";
        }
    }
    else
    {
        $error = "please enter username and password";
    }
}

if(@$_SESSION['txt_username']){
    header('Location: student/index_view.php');
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
<style>
.hit-the-floor {
    color: #fff;
    font-size: 6em;
    font-weight: bold;
    font-family: Helvetica;
    text-shadow: 0 1px 0 #ccc, 0 2px 0 #c9c9c9, 0 3px 0 #bbb, 0 4px 0 #b9b9b9, 0 5px 0 #aaa, 0 6px 1px rgba(0,0,0,.1), 0 0 5px rgba(0,0,0,.1), 0 1px 3px rgba(0,0,0,.3), 0 3px 5px rgba(0,0,0,.2), 0 5px 10px rgba(0,0,0,.25), 0 10px 10px rgba(0,0,0,.2), 0 20px 20px rgba(0,0,0,.15);
}

body {
    margin: 0;
    padding: 0;
    background-image: url('bg/pexels-max-fischer-5212326.jpg'); /* Relative path */
    background-size: cover; /* This ensures the image covers the entire body */
    background-position: center; /* This centers the image in the body */
    background-repeat: no-repeat; /* This prevents the image from repeating */
    height: 100vh; /* Ensures the body takes the full height of the viewport */
	
}

.hit-the-floor {
    text-align: center;
    margin-top: 100px;
}
input[type="text"], [type="password"] {
    background-color: #FFFFFF;
    border: 1px solid #E2E2E2;
    font-size: 15px;
    padding: 5px;
    width: 260px;
    height: 30px;
    margin-top: 3px;
    margin-bottom: 3px;
    outline: none;
    border-radius: 5px;
    box-shadow: 0 0 5px #DDD inset;
}
input[type="text"]:hover, [type="password"]:hover {
    border: 1px solid #006FC4;
}
#btn_submit {
    border: 1px solid #F1B80E;
    font-size: 20px;
    color: #000000;
    padding: 5px;
    margin-bottom: 3px;
    margin-top: 3px;
    border-radius: 7px;
    width: 200px;
    background-image: -webkit-linear-gradient(270deg, rgba(255,237,117,1.00) 0%, rgba(255,182,0,1.00) 100%);
    background-image: -moz-linear-gradient(270deg, rgba(255,237,117,1.00) 0%, rgba(255,182,0,1.00) 100%);
    background-image: -o-linear-gradient(270deg, rgba(255,237,117,1.00) 0%, rgba(255,182,0,1.00) 100%);
    background-image: linear-gradient(180deg, rgba(255,237,117,1.00) 0%, rgba(255,182,0,1.00) 100%);
}
.login{
	overflow:hidden
}
</style>
</head>
<body>

    <section class="login">
        <div class="hit-the-floor"> Welcome <br>
		 To <br> 
		 Student Management System </div>
        <br><br><br>
        <center>    
            <form id="form1" name="form1" method="post" action="#">    
                <table border="0"> 
                    <tr>
                        <td>
                            <input type="text" name="txt_username" placeholder="Username"/>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="password" name="txt_password" placeholder="Password"/>
                        </td>
                    </tr>    
                    <tr>
                        <td colspan="2">
                            <center>
                                <input type="submit" name="btn_submit" id="btn_submit" value="Login">    
                            </center>
                        </td>
                    </tr>    
                    <tr>
                        <td colspan="2">
                            <center>
                                <?php echo "<font color='red'>". @$error ."</font>"; ?>
                            </center>
                        </td>
                    </tr>    
                </table>
            </form>
        </center>
    </section>

</body>
</html>

<?php
session_start();
require("conn.php");
require("config.php");
require("password.php");

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>create account</title>
	<link rel="stylesheet" type="text/css" href="styles.css">
		<link rel="stylesheet" type="text/css" href="mobile.css">

</head>


<body>
	<?php
	$errors = array(); // Initialize an error array.
        $success = array();
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {

                                     $password3=$_POST['passwd3'];
                                if (!empty($_POST['passwd3'])) {
                                    $password3= mysqli_real_escape_string($conn, $_POST['passwd3']);
                                    } else {
                                    $password3 = FALSE;
                                   $errors[]=' You forgot to enter your password again.';
                                    } 
                                     
                                     
                                        //admin
                                        if($password3==$pass){
                                        	 	$_SESSION['id']=mt_rand(1000,9999);
                                        	 
             echo"
        <style>
#success{
   background-color:white;
    margin:auto;
    color:green;
    text-align:center;
    font-weight:bolder;
    width:350px;
}


        </style>
        <div id='success'>
    
<p>Authentication  successful</p>
        <br>
        </div>";
        header('Refresh:3;url=admin.php');
                                        }
                                        else{
                                        	   echo"
        <style>
#success{
   background-color:white;
    margin:auto;
    color:red;
    text-align:center;
    font-weight:bolder;
    width:350px;
}


        </style>
        <div id='success'>
    
<p>Please confirm your Authentication password and try again</p>
        <br>
        </div>";
        header('Refresh:3;url=auth.php');
	 
                                        }
                                    }
	?>
		<div class="form">

			<form action="auth.php" method="post">
						 <div style="background-color:blue;"><br><center>        <img style="  border-radius: 50px;
" src="img/reg.jfif" width="80px" height="80px">
<p style="color:white;font-size:25px;margin-top:-10px">Adminstrator Authentication</p>
</center>
</div>
	<input type="password" placeholder="System Password"  id="textbox" name="passwd3" autofocus required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,12}"
title="One number, one upper, one lower, one special,
with 8 to 12 characters"
minlength="8" maxlength="12"><br>
	<input type="submit" id="button" value="Save">
	<input type="reset" style="float:right;"  id="button2" value="Clear"><br><br>

</form>

</body>
</div>
</html>
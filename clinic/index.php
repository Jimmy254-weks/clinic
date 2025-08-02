<?php
                session_start();
require("conn.php");
require('processlogin.php');

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>clinic website</title>
	<link rel="stylesheet" type="text/css" href="styles.css">
	<link rel="stylesheet" type="text/css" href="mobile.css">
</head>


<body>
<?php
         if(isset($errors) && $errors!=array()){
            $errorstring ="";
            foreach ($errors as $msg) { // Print each error.
           
            $errorstring .= "$msg<br>\n";

            }
              echo"
        <style>
#error{
        background-color:white;
    margin:auto;
    color:red;
    text-align:center;
    font-weight:bolder;
    width:350px;
}
p{
    margin-top:20px;
}

        </style>
        <div id='error'>
    
          <p>$errorstring</p>
        <br>
        </div>";
            
        }
     
        ?>
       
       
      
       
		<div class="form">
			<form method="post" style="border:2px solid white;">
 <div style="background-color:blue;"><br><center>        <img style="  border-radius: 50px;
" src="img/reg.jfif" width="80px" height="80px">
<p style="color:white;font-size:25px;margin-top:-10px">Login</p>
<?php
         if(isset($success) && $success!=array()){
            $successtring ="";
            foreach ($success as $msg) { 
           
            $successtring .= "$msg<br>\n";

            }
              echo"
        <style>
#success{
        background-color:white;
    margin:auto;
    color:green;
    text-align:center;
    font-weight:bolder;
}
p{
    margin-top:20px;
}

        </style>
        <div id='success'>
    
          <p>$successtring</p>
        <br>
        </div>";
            
        }
     
        ?>
</center>
</div>
                
                 <br>
<select name="role" required style="padding: 10px;width:94%;margin-left: 10px;margin-right: 10px;">
    <option value="">-Select Role-</option>
    <option>Clerk</option>
        <option>Doctor</option>
    <option>Lab Technician</option>
    <option>Patient</option>
    <option>Phamacist</option>
    <option>Receptionist</option>
    <option>Adminstrator</option>

</select><br>
	<input type="email" placeholder="Email" id="textbox" name="email" autofocus><br>
	<input type="password" placeholder="Password"  id="textbox" name="passwd1" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,12}"
title="One number, one upper, one lower, one special,
with 8 to 12 characters"
minlength="8" maxlength="12"><br>
	<input type="submit" id="button" value="Login">
	<input type="reset" style="float:right;"  id="button2" value="Clear">
      
    <br><br>
	<a style="text-decoration: none;color: black;float: right;margin-right: 10px;" href="forgotpassword.php">Reset Password</a><br><br><br>
	<a style="text-decoration: none;color: black;float: right;margin-right: 10px;" href="signup.php">Create Account</a>
<br><br><br><br>
</form>
</body>
</div>

</html>
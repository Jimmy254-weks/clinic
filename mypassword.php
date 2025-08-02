<?php
session_start();

require("config.php");
require("conn.php");

if ($_SESSION['role']==null) {
  header("location:index.php");
            $_SESSION['role']="";
            exit();
}
require("processmypassword.php");

?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>change password</title>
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
   
        }
#error{
   background-color:white;
    margin:auto;
    color:red;
    text-align:center;
    font-weight:bolder;
    margin:50px;
}
p{
    margin-top:20px;
}

        </style>
        <div id='error'>
    
          <p>$errorstring</p>
        <br>
        </div>";
                                        header("refresh:3;url=mypassword.php");
   
        }
     
        ?>
        <style type="text/css">
                  a{
  font-size: 14px;
  text-align: center;
}
        </style>
       
    <div class="form">
     
      <form method="post" action="mypassword.php" style="border:2px solid white;">
 <div style="background-color:blue;"><br><center>        <img style="  border-radius: 50px;
" src="img/reg.jfif" width="80px" height="80px">
<p style="color:white;font-size:25px;margin-top:-10px">Change Password</p>
</center>
</div>
  <input type="password" placeholder="Old Password..."  id="textbox" name="passwd1" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,12}"
title="One number, one upper, one lower, one special,
with 8 to 12 characters"
minlength="8" maxlength="12" autofocus><br>
  <input type="password" placeholder="New Password..."  id="textbox" name="passwd2" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,12}"
title="One number, one upper, one lower, one special,
with 8 to 12 characters"
minlength="8" maxlength="12"><br>
    <input type="password" placeholder="Verify Password... "  id="textbox" name="passwd3" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,12}"
title="One number, one upper, one lower, one special,
with 8 to 12 characters"
minlength="8" maxlength="12"><br><br>


  <input type="submit" id="button" value="Change Password">
 <?php
    if($_SESSION['role']=="Adminstrator"){
echo("<a id=button2   href=adminhome.php>Go Back</a>");}
elseif($_SESSION['role']=="Doctor"){
echo("<a id=button2 href=doctor.php>Go Back</a>");}
elseif($_SESSION['role']=="Receptionist"){
echo("<a id=button2 href=reception.php>Go Back</a>");}
elseif($_SESSION['role']=="Lab Technician"){
echo("<a id=button2  href=labtech.php>Go Back</a>");}
elseif($_SESSION['role']=="Patient"){
echo("<a id=button2 href=home.php>Go Back</a>");}
elseif($_SESSION['role']=="Clerk"){
echo("<a id=button2 href=clerk.php>Go Back</a>");}
elseif($_SESSION['role']=="Phamacist"){
echo("<a id=button2 href=Phamacist.php>Go Back</a>");}
    ?>


  <br><br>
</form>
    

</div>

</body>
</div>
</html>

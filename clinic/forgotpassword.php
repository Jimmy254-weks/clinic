<?php
require("config.php");
require("conn.php");
require("processforgotpassword.php");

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
            
        }
     
        ?>
       
    <div class="form">
     
      <form method="post" action="forgotpassword.php" style="border:2px solid white;">
 <div style="background-color:blue;"><br><center>        <img style="  border-radius: 50px;
" src="img/reg.jfif" width="80px" height="80px">
<p style="color:white;font-size:25px;margin-top:-10px">Reset Password</p>
</center>
</div>
  <select name="role" required autofocus style="padding: 10px;width:94%;margin-left: 10px;margin-right: 10px;">
    <option value="">-Select Role-</option>
    <option>Clerk</option>
        <option>Doctor</option>
    <option>Lab Technician</option>
    <option>Patient</option>
    <option>Phamacist</option>
    <option>Receptionist</option>
    <option>Adminstrator</option>

</select><br>
<input type="email" placeholder="Email" id="textbox" name="email" autofocus required><br>
  <input type="password" placeholder="New Password..."  id="textbox" name="passwd2" required autofocus pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,12}"
title="One number, one upper, one lower, one special,
with 8 to 12 characters"
minlength="8" maxlength="12"><br>
    <input type="password" placeholder="Verify Password... "  id="textbox" name="passwd3" required autofocus pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,12}"
title="One number, one upper, one lower, one special,
with 8 to 12 characters"
minlength="8" maxlength="12"><br>
<input type="password" placeholder="Secret Answer..." id="textbox" name="secret" required autofocus><br>
<br>


  <input type="submit" id="button" value="Reset Password">
<a style="font-size: 15px;text-align: center;" href="index.php" id="button2">Go Back</a>
  <br><br>
</form>
    

</div>

</body>
</div>
</html>

                        

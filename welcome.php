<?php
                session_start();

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
require("processsignup.php");
  ?>
    <div class="form">

      <form action="signup.php" method="post">

        <div style="background-color:aqua;"><br><center>        <img style="  border-radius: 50px;
" src="img/reg.jfif" width="80px" height="80px">
<p style="color:black;font-size:25px;margin-top:-10px">Create Account</p>
</center>
</div>
 
        <select name="role" required style="padding: 10px;width:94%;border-radius: 2px;border: 1px solid teal;margin-left: 10px;margin-right: 10px;">
  <option value="">-Select Role-</option>
  <option>Clerk</option>
    <option>Doctor</option>
  <option>Lab Technician</option>
  <option>Patient</option>
  <option>Phamacist</option>
  <option>Receptionist</option>

</select><br>

                 <input type="name" placeholder="Enter your firstname" id="textbox" name="fname" maxlength="30" size="30" autofocus pattern="[a-zA-Z][a-zA-Z\s]*" title=
"Alphabetic and space only max of 30 characters"  
 required ><br>
 
                      <input type="name" placeholder="Enter your lastname" id="textbox"  name="lname" maxlength="30" size="30" required pattern="[a-zA-Z][a-zA-Z\s]*" title=
"Alphabetic and space only max of 30 characters" ><br>
  <input type="email" placeholder="Email..." id="textbox" name="email" autofocus><br>
  <input type="password" placeholder="Password..."  id="textbox" name="passwd1" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,12}"
title="One number, one upper, one lower, one special,
with 8 to 12 characters"
minlength="8" maxlength="12"><br>
    <input type="password" placeholder="Confirm Password... "  id="textbox" name="passwd2" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,12}"
title="One number, one upper, one lower, one special,
with 8 to 12 characters"
minlength="8" maxlength="12"><br><br>
<select name="secret" required style="padding: 10px;width:94%;border-radius: 2px;border: 1px solid teal;margin-left: 10px;margin-right: 10px;">
  <option value="">-Select Question-</option>
  <option>What is your date of birth and state </option>
    <option>What is your unit name and mobile number</option>
  <option>What is your county code and house type</option>

</select><br>
  <input type="password" placeholder="Secret Answer..." id="textbox" name="secret" required><br><br>

  <input type="submit" id="button" value="Signup">
  <input type="reset" style="float:right;"  id="button2" value="Clear">
  <br><br>
  <a style="text-decoration: none;color: black;float: right;margin-right: 10px;" href="index.php">Login</a>
  <br><br><br>
</form>


</div>

</body>
</html>
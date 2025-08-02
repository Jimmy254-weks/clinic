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


       
		  <style>
       form{
  background-color:white;
  min-height: 200px;
  margin:auto;
  border: 2px solid white;
}
label,#text{
  width:290px;
  display: inline-block;
  margin: 10px;
  padding: 5px;
}
label{
  margin-top: -10px;
  text-align: justify;
  margin-left: -5px;

}
select,#text1{
  width: 280px;
  border: 1px solid teal;
  border-radius: 2px;
  padding: 10px;
}
a{
  font-size: 14px;
}
</style>
<br>
<form action="signup.php" method="post">
    <div style="background-color:blue;"><br><center>        <img style="  border-radius: 50px;
" src="img/reg.jfif" width="80px" height="80px">
<p style="color:white;font-size:25px;margin-top:-10px">Create Account</p>
 <?php
require("processsignup.php");
  ?>
  <?php
         if(isset($errors) && $errors!=array()){
            $errorstring ="";
            foreach ($errors as $msg) { // Print each error.
           
            $errorstring .= "$msg<br>\n";

            }
              echo"
        <style>
#error{
    margin:auto;
    color:red;
    text-align:center;
    font-weight:bolder;
    background-color:white;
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
</center>

</div>
<div id="text">
  <label>Role</label>
  <select name="role" style="padding:10px" required>
    <option value="">-Select Role-</option>
  <option>Clerk</option>
    <option>Doctor</option>
  <option>Lab Technician</option>
  <option>Patient</option>
  <option>Phamacist</option>
  <option>Receptionist</option>

              </select>

</div>

  <div id="text">
    <label>First Name</label>
      <input type="name" id="text1" name="fname" maxlength="30" size="30" autofocus pattern="[a-zA-Z][a-zA-Z\s]*" title=
"Alphabetic and space only max of 30 characters" placeholder="First Name..." autofocus required>

  </div>
<div id="text">
  <label>Last Name</label>
    <input type="name" id="text1" name="lname" maxlength="30" size="30" autofocus pattern="[a-zA-Z][a-zA-Z\s]*" title=
"Alphabetic and space only max of 30 characters"  placeholder="Last Name.." required>
</div>
<div id="text">
  <label>Email</label>
  <input type="name" id="text1" name="email" placeholder="Email...">
</div>
<div id="text">
    <label>Password</label>
      <input type="password"  id="text1" name="passwd1" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,12}"
title="One number, one upper, one lower, one special,
with 8 to 12 characters"
minlength="8" maxlength="12" placeholder="Password...">

  </div>
  <div id="text">
    <label>Confirm Password</label>
      <input type="password"  id="text1" name="passwd2" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,12}"
title="One number, one upper, one lower, one special,
with 8 to 12 characters"
minlength="8" maxlength="12" placeholder="Password...">

  </div>
<div id="text">
  <label>Secret</label>
  <select  style="padding:10px" required>
   <option value="">-Select Question-</option>
  <option>What is your date of birth and state </option>
    <option>What is your unit name and mobile number</option>
  <option>What is your county code and house type</option>
              </select>

</div>
<div id="text">
  <label>Answer</label>
  <input type="password" id="text1" name="secret" placeholder="Secret Answer..." required>
</div>


<div style="background-color:skyblue;height: fit-content;">

  <input type="submit" style="margin-left: 20px;float: left;" id="button" value="Save">
    <input type="reset" style="margin-left: 20px;float: left;" id="button2" value="Clear">

<br><br><br>
</div>
<p style="margin-left:20px;font-size:20px;color:teal;">Already Have Account?<a style="font-size:20px" href="index.php">Login</a></p>
</form>
</body>
</html>
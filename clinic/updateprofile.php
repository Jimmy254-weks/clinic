<?php
session_start();
require("config.php");
require("conn.php");
if ($_SESSION['role']==null) {
  header("location:logout.php"); 
            $_SESSION['role']="";
            exit();

}

?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="styles.css">

  <title></title>
</head>
<body style="background-color:skyblue;">


  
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
  width: 290px;
  border: 1px solid teal;
  border-radius: 2px;
  padding: 10px;
}
a{
  font-size: 14px;
  text-align: center;
}
</style>
<br>
<form action="updateprofile.php" method="post">
    <h1 style="color:white;text-align: center;margin:auto;background-color: blue;">Update My Details</h1>
<?php
require("processupdateprofile.php");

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
    font-weight:bolder;
    border-radius:2px;
    text-align:center;
}
p{
 
    text-align:center;

}
        </style>
        <div id='error'>
    
          <p><br>$errorstring</p>
        <br>
        </div>";
            
        }

        ?>
  <div id="text">
    <label>First Name</label>
      <input type="name" id="text1" name="fn" placeholder="First Name..." autofocus required>

  </div>
<div id="text">
  <label>Last Name</label>
    <input type="name" id="text1" name="ln" placeholder="Last Name.." required>
</div>
<div id="text">
  <label>Email</label>
  <input type="name" id="text1" name="email" value="<?php echo$_SESSION['email']?>">
</div>
<div id="text">
    <label>Date Of Birth</label>
      <input type="date"  id="text1" name="dob" required>

  </div>
<div id="text">
  <label>Gender</label>
  <select name="gender" style="padding:10px" required>
    <option value="">-Select Your Gender-</option>
                <option>Male</option>
                <option>Female</option>
              </select>

</div>
<div id="text">
  <label>Mobile Number</label>
  <input type="number" id="text1" name="mobile" placeholder="Mobile Number..." required>
</div>
<div id="text">
  <label>Location</label>
  <input type="name" id="text1" name="location" placeholder="Location..." required>
</div>
<div id="text">
  <label>City</label>
  <input type="name" id="text1" name="city" placeholder="City..." required>
</div><br>
<div style="background-color:skyblue;">

  <input type="submit" style="margin-left: 20px;float: left;" id="button" value="Save">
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
</div>
</form>
  
</body>
</html>

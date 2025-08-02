<?php 
session_start();
if($_SESSION['role']!="Doctor")
{ 
header("Location: index.php");
 exit();
}
else{
	
}

require("config.php");
require("conn.php");
require("check_login.php");
require("functions.php");


?>
<?php
$q="SELECT * FROM personal_details WHERE email='$_SESSION[email]'";
$result=mysqli_query($conn,$q);
while ($row=mysqli_fetch_array($result)) {
  $firstname=$row['firstname'];
    $lastname=$row['lastname'];
  $email=$row['email'];
  $gender=$row['gender'];
  $date_of_birth=$row['date_of_birth'];
  $mobile=$row['mobile_number'];
  $location=$row['location'];
  $city=$row['city'];

}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="stylesheet" type="text/css" href="sidebar.css">

	<title></title>
</head>
<body>
<div id="mySidebar" class="sidebar">
   <button class="closebtn" onclick="closeNav()">&times;</button>
  <center>
  	<figcaption style="background-color:white;text-align: center;margin-top: -30px"><img src="img/doc.jpg" height="70px" width="70px"  ></figcaption><figure style="margin-top:-50px"><?php echo$_SESSION['role'];?><br><?php echo$_SESSION['email'];?></figure>
  </center>
 <style type="text/css">
    #pd{
      margin:10px;
    }
  </style>
   <p id="pd"><a href="doctordashboard.php">My Dashboard</a></p>
               <p id="pd"><a  href="doctor.php">Home</a></p>
                 <p id="pd"><a href="appointment.php">Appointments</a></p>
                                 <p id="pd"><a href="patientqueue.php">Attend to Patients</a></p>
   <p id="pd"><a href="patient.php">Patients</a></p>
     <p id="pd"><a href="consultations.php">Consultations</a></p>
         <p id="pd"><a href="cases.php">Diseases</a></p>
   <p id="pd"><a href="labresults.php">Lab Results</a></p>
   <p id="pd"><a href="medicines.php">Medicines</a></p>
     <p id="pd"><a href="bill.php">Bills</a></p>
	</div>


<div id="main">
 <div class="header">
 		  <button class="openbtn"  onclick ="openNav()" onmouseover="closeNav()">&#9776;</button> 
 	<center> <img src="img/d.jpg" height="100px" width="100px"></center>

<h1 style="margin-top:-40px;text-align: center;"><?php
echo$config_pannel5;
?></h1>
</div>
<div class="navbar">
	
<ol>
						
						<li><a href="doctornotice.php" class="notification">
  <span>Notifications</span>
  <span class="badge"><?php echo$_SESSION['h'];?></span>
</a></li>
													<li><a href="doctormessage.php">Messages</a></li>
<li><a id="active" href="doctorprofile.php">My Details</a></li> 
 <li><a  href="changedoctorpassword.php">Change Password</a></li>
 <li><a   href="logout.php">Logout</a></li>
</ol>
</div>
<div class="article" style="margin-top:-11px">	
  
<style>
      form{
  background-color:white;
  min-height: 200px;
  margin: 50px;
  border: 2px solid white;
}
label,#text{
  width:250px;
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
  width: 230px;
  border: 1px solid teal;
  border-radius: 2px;
  padding: 10px;
}

</style>
<br>
    <h1 style="color:white;text-align: center;margin:auto;background-color: blue;"> My Details</h1>

  <div id="text">
    <label>First Name</label>
      <input type="name" id="text1" name="fn" value="<?php echo$firstname?>">

  </div>
<div id="text">
  <label>Last Name</label>
    <input type="name" id="text1" name="ln" value="<?php echo$lastname?>">
</div>
<div id="text">
  <label>Email</label>
  <input type="name" id="text1" name="email" value="<?php echo$email?>">
</div>
<div id="text">
    <label>Date Of Birth</label>
      <input type="name"  id="text1" value="<?php echo$date_of_birth?>">

  </div>
<div id="text">
  <label>Gender</label>
        <input type="name"  id="text1" value="<?php echo$gender?>">

  </div>
<div id="text">
  <label>Mobile Number</label>
  <input type="number" id="text1" name="mobile" value="<?php echo$mobile?>">
</div>
<div id="text">
  <label>Location</label>
  <input type="name" id="text1" name="location" value="<?php echo$location?>">
</div>
<div id="text">
  <label>City</label>
  <input type="name" id="text1" name="city" value="<?php echo$city?>">
</div><br><hr>
<p> <a href="updateprofile.php">Update My Details</a> </p>
</form>
  


	





</div>

  <div class="footer">
	<h1>
		&copy<?php
echo$config_copyright;
?>
	</h1>
	
	
</div>
</div>
<script type="text/javascript">
/* Set the width of the sidebar to 250px and the left margin of the page content to 250px */
function openNav() {
  document.getElementById("mySidebar").style.width = "250px";
  document.getElementById("main").style.marginLeft = "250px";
}

/* Set the width of the sidebar to 0 and the left margin of the page content to 0 */
function closeNav() {
  document.getElementById("mySidebar").style.width = "0";
  document.getElementById("main").style.marginLeft = "0";
}
</script>
</body>
</html>

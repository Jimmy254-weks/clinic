<?php 
session_start();
if($_SESSION['role']!="Patient")
{ 
header("Location: index.php");
 exit();
}
else{
	
}

require("config.php");
require("conn.php");
require("check_login.php");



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
  	<figcaption style="background-color:white;text-align: center;margin-top: -30px"><img src="img/Ua.png" height="70px" width="70px"  ></figcaption><figure style="margin-top:-50px"><?php echo$_SESSION['role'];?><br><?php echo$_SESSION['email'];?></figure>
  </center>


  <p><a href="patientdashboard.php">Dashboard</a></p>
  						<p><a id="active" href="home.php">Home</a></p>
	<p  ><a href="book.php">Book Appointment</a></p>
	<p><a href="consult.php">Consultations</a></p>
	<p><a href="medicine.php">Medicines</a></p>
		<p><a href="lab.php">Lab Results</a></p>
	<p><a href="payment.php">Payment Details</a></p>
	<p><a href="disease.php">Diagnosis Records</a></p>
	</div>


<div id="main">
 <div class="header">
 		  <button class="openbtn"  onclick ="openNav()" onmouseover="closeNav()">&#9776;</button> 
 	<center> <img src="img/d.jpg" height="100px" width="100px"></center>

<h1 style="margin-top:-40px;text-align: center;"><?php
echo$config_mod;
?></h1>
</div>
<div class="navbar">
	
<ol>
						
						<li><a href="patientnotice.php" class="notification">
  <span>Notifications</span>
  <span class="badge"><?php echo$_SESSION['h'];?></span>
</a></li>
													<li><a href="patientmessage.php">Messages</a></li>
<li><a  href="myprofile.php">My Details</a></li> 
 <li><a  href="changepassword.php">Change Password</a></li>
 <li><a href="logout.php">Logout</a></li>
</ol>
</div>
<div class="article" style="margin-top:-11px">	
	<div style="background-color:skyblue;color: blue;font-size: 20px;padding: 10px;">
	 <center> <a href="patientcheckout.php">View my Booking  Status</a>|
	 	<a href="patientnumber.php">View my allocated queue number</a>|
	 	<a href="patientvisits.php">View my  clinic visit records </a>



	 </center>
</div>

	<style type="text/css">
		.home{
			min-height: 300px;
			background-color:skyblue;
			width: 419.5px;
			color: teal;
			margin: 5px;
			float:left;
			text-align: center;
		}
		#cont{
			font-size: 20px;
			color: blue;
			margin: auto;
			text-align: center;
		}
		.id,th,td{
			font-size: 15px;
		}
	</style>
	<div class="home">
		<h1 style="background-color:blue;color:white;margin-top: 0;">ABOUT US</h1>
		<p id="cont">We are an upcoming healthcare clinic that offers medical services at affordable cost</p>
		<h1>How to find us</h1>
		<p  id="cont">Come to our main offices located in Rongai opposite Equity Bank</p >
		<h1>OR</h1>
						<p  id="cont">Call Us On <?php echo$config_adminno?></p >
	</div>
<div class="home">
	<h1 style="background-color:blue;color:white;margin-top: 0;">CONTACT US</h1>
	<br><br>
		<p id="cont">Mobile:<?php echo$config_adminno?></p>
	<p id="cont">Email:<?php echo$config_adminemail?> </p>

</div>
<div class="home">
	<h1 style="background-color:blue;color:white;margin-top: 0;">Book APPOINTMENT</h1>
	<h1> Our Working Days</h1>
	<table>
		<tr>
			<th>Day</th>
						<th>Open Hours</th>
			<th>Closing Hours</th>
			<th>Book</th>

		</tr>
		<tr>
			<td>Mon-Fri</td>
						<td>8:00 AM</td>
			<td>5.00 PM</td>
			<td><a class="id" href="book.php">Book Now</a></td>

		</tr>
		<tr>
			<td>Sat</td>
						<td>10:00 AM</td>
			<td>5.00 PM</td>
<td><a class="id" href="book.php">Book Now</a></td>

		</tr>
		<tr>
			<td>Sun</td>
						<td>1:00 PM</td>
			<td>5.00 PM</td>
<td><a class="id" href="book.php">Book Now</a></td>

		</tr>
	</table>
</div>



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

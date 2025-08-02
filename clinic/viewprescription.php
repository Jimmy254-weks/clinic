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
  <a style="text-decoration:none" href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
  <center><p style="background-color:black;color: white;font-size:20px;margin-top:-20px">
  <img src="img/doc.jpg" height="70px" width="70px" style="border-radius: 100px;margin-top: -30px;"><?php echo$_SESSION['role'];?><br><?php echo$_SESSION['email'];?></p></center>


  <p><a href="doctordashboard.php">My Dashboard</a></p>
  						<p><a style="background-color: aqua;" href="doctors.php">Home</a></p>
  							<p><a href="Approveappoints.php">Approve Appontments</a></p>
	<p><a href="addpatient.php">Add Patients</a></p>
		<p><a href="addconsultation.php">Add Consultations</a></p>
	<p><a href="viewlabdetails.php">View Lab Results</a></p>
	<p><a href="adddmedicine.php">Add Medicine</a></p>
	<p><a href="viewprescription.php">View Prescription</a></p>
		<p><a href="billpatient.php">Bill Patient</a></p>

	</div>


<div id="main">
 <div class="header"><center>
  <img src="img/d.jpg" height="100px" width="100px" style="border-radius: 100px;margin-top: -30px;"></center>
  <button class="openbtn"  onclick="openNav()">&#9776;</button> 
<h1 style="margin-top:-40px;text-align: center;"><?php
echo$config_pannel;
?></h1>
</div>
<div class="navbar">
	
<ol>
						
						<li><a href="doctornotice.php" class="notification">
  <span>Notifications</span>
  <span class="badge">3</span>
</a></li>
													<li><a href="doctormessage.php">Messages</a></li>
<li><a  href="doctorprofile.php">My Details</a></li> 
 <li><a  href="changedoctorpassword.php">Change Password</a></li>
 <li style="float: right;margin-top:10px"><a   href="logout.php">Logout</a></li>
</ol>
</div>
<div class="article" style="margin-top:-11px">	
			<form action="admin.php" method="post" style="background-color:white;width: 340px;margin: auto;margin-top:100px;margin-bottom:100px;">
				<h1 style="background-color:aqua;">Search Records</h1>

					<input type="name" placeholder="Enter name or email or title" id="textbox" name="secret" required><br><br>

<select  required style="padding: 10px;width:94%;border-radius: 5px;margin-left: 10px;margin-right: 10px;">
		<option value="">-Select Category-</option>
	<option>Doctors</option>
		<option>Patients</option>
	<option>Lab Technicians</option>
<option>Clerks</option>
		<option>Receptionists</option>
	<option>Pharmacists</option>
</select><br>

	
	<input type="submit" id="button" value="Search">
	<input type="reset" style="float:right;"  id="button2" value="Clear">
	<br><br>
</form>
<br>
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

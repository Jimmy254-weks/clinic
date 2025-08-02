<?php 
session_start();
if($_SESSION['role']!="Receptionist")
{ 
header("Location: index.php");
 exit();
}
else{
	
}

require("config.php");
require("conn.php");
require("check_login.php");
header("Location:mypassword.php");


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
  <img src="img/re.jpg" height="70px" width="70px" style="border-radius: 100px;margin-top: -30px;"><?php echo$_SESSION['role'];?><br><?php echo$_SESSION['email'];?></p></center>


  <p><a href="receptiondashboard.php">Dashboard</a></p>
  						<p><a style="background-color: aqua;" href="reception.php">Home</a></p>
	<p><a href="viewdoctors.php">Doctors </a></p>
	<p><a href="viewpatients.php">Patients </a></p>
	<p><a href="viewappointments.php">Appointments</a></p>
		<p><a href="viewqueue.php">Queue</a></p>
	<p><a href="vistors.php">Visit Records</a></p>
	</div>


<div id="main">
 <div class="header"><center>
  <img src="img/d.jpg" height="100px" width="100px" style="border-radius: 100px;margin-top: -30px;"></center>
  <button class="openbtn"  onclick="openNav()">&#9776;</button> 
<h1 style="margin-top:-40px;text-align: center;"><?php
echo$config_pannel1;
?></h1>
</div>
<div class="navbar">
	
<ol>
						
						<li><a href="receptionnotice.php" class="notification">
  <span>Notifications</span>
  <span class="badge"><?php echo$_SESSION['h'];?></span>
</a></li>
													<li><a href="receptionmessage.php">Messages</a></li>
<li><a  href="receptionprofile.php">My Details</a></li> 
 <li><a  href="changereceptionpassword.php">Change Password</a></li>
 <li style="float: right;margin-top:10px"><a   href="logout.php">Logout</a></li>
</ol>
</div>
<div class="article" style="margin-top:-11px">	
			
</div>

  <div class="footer">
	<h1 >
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

<?php 
session_start();
if($_SESSION['role']!="Lab Technician")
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
<body onload="findAge();">
<div id="mySidebar" class="sidebar">
   <button class="closebtn" onclick="closeNav()">&times;</button>
  <center>
  	<figcaption style="background-color:white;text-align: center;margin-top: -30px"><img src="img/lab.jpg" height="70px" width="70px"  ></figcaption><figure style="margin-top:-50px"><?php echo$_SESSION['role'];?><br><?php echo$_SESSION['email'];?></figure>
  </center>



  <p><a href="labtechdashboard.php">My Dashboard</a></p>
  						<p><a id="active" href="labtech.php">Home</a></p>
  							  							<p><a href="patientsqueue.php">Attend to Patients</a></p>
	<p><a href="labdetails.php">Lab Results</a></p>
		<p><a  href="bill1.php">Bills</a></p>
	</div>


<div id="main">
 <div class="header">
 		  <button class="openbtn"  onclick ="openNav()" onmouseover="closeNav()">&#9776;</button> 
 	<center> <img src="img/d.jpg" height="100px" width="100px"></center>

<h1 style="margin-top:-40px;text-align: center;"><?php
echo$config_pannel2;
?></h1>
</div>
<div class="navbar">
	
<ol>
						
						<li><a href="labtechnotice.php" class="notification">
  <span>Notifications</span>
  <span class="badge"><?php echo$_SESSION['h'];?></span>
</a></li>
													<li><a href="labtechmessage.php">Messages</a></li>
<li><a  href="labtechprofile.php">My Details</a></li> 
 <li><a  href="changelabtechpassword.php">Change Password</a></li>
 <li><a   href="logout.php">Logout</a></li>
</ol>
</div>
<div class="article" style="margin-top:-11px">	
<style type="text/css">
	#sect{
		width: 29%;
	}
	#sect1{
		width: 69%;
	}
	#sect1,#sect{
		height: 470px;
		background-color: skyblue;
		margin: 5px;
		float: left;
		border-radius: 2px;
	}
			#label{
    text-align: center;
    color: teal;
		}
		#p{
			color: blue;
		}
		#p,#label{
			font-size: 17px;
			display: inline-block;
		}
		#button{
			display: inline-block;
		}
		#mod{
			display: inline-block;
			margin: 5px;
				}
</style>
<div id="sect">
	<center>
		<img style="margin:10px" src="img/login.jfif" height="70px" width="70px">
	</center>
	<div style="background-color:white;border: 5px solid skyblue;">
		<center>
			<h1 style="background-color:blue;color: white;margin-top: -30px;">Patient</h1>
<p id="label">First Name</p>
	<p id="p"><?php echo$_SESSION['firstname'];?></p><br>
		<p id="label">Last Name</p>
		<p id="p"><?php echo$_SESSION['lastname'];?></p><br>
	<p id="label">Email</p>
	<p id="p"><?php echo$_SESSION['email1'];?></p><br>
	<p id="label">Gender</p>
	<p id="p"><?php echo$_SESSION['gender'];?></p><br>
		<p id="label">Date of Birth</p>
		<p id="p"><?php echo$_SESSION['dob'];?></p><br>
	<p id="label">Location</p>
	<p id="p"><?php echo$_SESSION['location'];?></p><br>

		</center>
	</div>
			<div id="result" ></div>
	<script type="text/javascript">
		function findAge() {
	var date = "<?php echo$_SESSION['dob'];?>";
		var today = new Date();
		var birthday = new Date(date);
		var year = 0;
		if (today.getMonth() < birthday.getMonth()) {
			year = 1;
		} else if ((today.getMonth() == birthday.getMonth()) && today.getDate() < birthday.getDate()) {
			year = 1;
		}
		var age = today.getFullYear() - birthday.getFullYear() - year;
		
		if(age < 0){
			age = 0;
		}
		document.getElementById('result').innerHTML = "<center><h1 style=background-color:blue;color:white;margin-top:-20px>Current Age "+age+"yrs</h1></center>";
	}
	</script>

</div>
	<div id="sect1" style="overflow: auto;">
  <div id="mod"><?php require('pattest.html')?></div>
    <div id="mod"><?php require('patbills.html')?></div>


   <hr>
         <div class="det"><?php require('patientlab.php')?>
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

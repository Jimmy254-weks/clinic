<?php 
session_start();
if($_SESSION['role']!="Adminstrator")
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
    <figcaption style="background-color:white;text-align: center;margin-top: -30px"><img src="img/admin.jfif" height="70px" width="70px"  ></figcaption><figure style="margin-top:-50px"><?php echo$_SESSION['role'];?><br><?php echo$_SESSION['email'];?></figure>
  </center>


  <p><a  href="admindashboard.php">Dashboard</a></p>
              <p><a href="adminhome.php">Home</a></p>
  <p><a href="doctors.php">Doctors </a></p>
  <p><a href="patients.php">Patients </a></p>
  <p><a id="active"  href="receptionsists.php">Receptionists</a></p>
    <p><a href="labtechnicians.php">Lab Technicians</a></p>
  <p><a href="clerks.php">Clerks</a></p>
  <p><a href="Pharmacists.php">Pharmacists</a></p>
  </div>


<div id="main">
 <div class="header">
      <button class="openbtn" onclick ="openNav()"  onmouseover="closeNav()">&#9776;</button> 
  <center> <img src="img/d.jpg" height="100px" width="100px"></center>

<h1 style="margin-top:-40px;text-align: center;"><?php
echo$config_pannel;
?></h1>
</div>
<div class="navbar">
  
<ol>
            
        <li><a href="adminnotice.php" class="notification">
  <span>Notifications</span>
  <span class="badge"><?php echo$_SESSION['h'];?></span>
</a></li>
                          <li><a href="adminmessage.php">Messages</a></li>
<li><a  href="adminprofile.php">My Details</a></li> 
 <li><a  href="changeadminpassword.php">Change Password</a></li>
 <li><a   href="logout.php">Logout</a></li>
</ol>
</div>
<div class="article" style="margin-top:-11px">  
  
<center>
    <?php 

require('reschedule.php');

 ?>
</center>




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

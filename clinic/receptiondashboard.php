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
    <figcaption style="background-color:white;text-align: center;margin-top: -30px"><img src="img/re.jpg" height="70px" width="70px"  ></figcaption><figure style="margin-top:-50px"><?php echo$_SESSION['role'];?><br><?php echo$_SESSION['email'];?></figure>
  </center>


  <p><a id="active" href="receptiondashboard.php">Dashboard</a></p>
              <p><a  href="reception.php">Home</a></p>
  <p><a href="viewdoctors.php">Doctors </a></p>
  <p><a href="viewpatients.php">Patients </a></p>
  <p><a href="viewappointments.php">Appointments</a></p>
    <p><a href="viewqueue.php">Queue</a></p>
  <p><a href="vistors.php">Visit Records</a></p>
  </div>


<div id="main">
 <div class="header"><button class="openbtn"  onclick ="openNav()" onmouseover="closeNav()">&#9776;</button> 
  <center> <img src="img/d.jpg" height="100px" width="100px"></center> 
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
 <li><a   href="logout.php">Logout</a></li>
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

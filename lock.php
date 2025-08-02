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
  <img src="img/admin.jfif" height="70px" width="70px" style="border-radius: 100px;margin-top: -30px;"><?php echo$_SESSION['role'];?><br><?php echo$_SESSION['email'];?></p></center>


  <p><a href="admindashboard.php">Dashboard</a></p>
  						<p><a href="adminhome.php">Home</a></p>
	<p><a href="doctors.php">Doctors </a></p>
	<p><a href="patients.php">Patients </a></p>
	<p><a href="receptionsists.php">Receptionists</a></p>
		<p><a href="labtechnicians.php">Lab Technicians</a></p>
	<p><a href="clerks.php">Clerks</a></p>
	<p><a href="Pharmacists.php">Pharmacists</a></p>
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
						
						<li><a href="notice6.php" class="notification">
  <span>Notifications</span>
  <span class="badge">3</span>
</a></li>
													<li><a href="message6.php">Messages</li>
<li><a  href="adminprofile.php">My Details</a></li> 
 <li><a  href="changeadminpassword.php">Change Password</a></li>
 <li style="float: right;margin-top:10px"><a   href="logout.php">Logout</a></li>
</ol>
</div>
<div class="article" style="margin-top:-11px">	
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$role=$_POST['role'];
$email=$_POST['email']; 
if($role=="Adminstrator"){
	echo "<script>alert('The Adminstrator account cannot be deactivated please try again later')</script>";
            echo "<script>window.location = 'adminhome.php'</script>"; 
            exit();
}
$query="SELECT role FROM locked WHERE email=?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "s", $email);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {
	echo "<script>alert('The Account you are trying to deactivate is already deactivated please try again later')</script>";
            echo "<script>window.location = 'adminhome.php'</script>"; 

            
}
else{
$q="INSERT INTO locked(email,role,locked_date)VALUES('$email','$role',NOW())";
$result=mysqli_query($conn,$q);
if ($result==1) {

  echo "<script>alert('Account deactivation successful')</script>";
            echo "<script>window.location = 'adminhome.php'</script>";

$q="DELETE FROM receptionists WHERE email='$email'";
$result=mysqli_query($conn,$q);
if ($result==1) {
}


}
}
}
?>
	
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

<?php
session_start();

require("config.php");
require("conn.php");
require("functions.php");
$email=$_SESSION['email'];
$id=$_SESSION['user_level'];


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
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
<p style="background-color:white;font-size:20px;margin-top:-20px"><?php echo$_SESSION['email'];?></p>

  <p><a href="dashboard.php">Dashboard</a></p>
  						<p><a href="home.php">Home</a></p>

	<p><a href="book.php">Book Appointment</a></p>
	<p><a href="consult.php">Consultations</a></p>
	<p><a href="medicine.php">Medicines</a></p>
		<p><a href="lab.php">Lab Results</a></p>
	<p><a href="payment.php">Payment Details</a></p>
	<p><a href="disease.php">Disease Records</a></p>
	</div>


<div id="main">
 <div class="header"><center>
  <img src="img/d.jpg" height="100px" width="100px" style="border-radius: 100px;margin-top: -30px;"></center>
  <button class="openbtn"  onclick="openNav()">&#9776;</button> 
<h1 style="margin-top:-40px;text-align: center;"><?php
echo$config_mod;
?></h1>
</div>
<div class="navbar">
	
<ol>
						
						<li><a href="notice.php" class="notification">
  <span>Notifications</span>
  <span class="badge">3</span>
</a></li>
													<li><a href="message.php">Messages</li>
<li><a  href="myprofile.php">My Details</a></li> 
 <li><a  href="changepassword.php">Change Password</a></li>
 <li style="float: right;"><a   href="logout.php">Logout</a></li>
</ol>
</div>
<div class="article" style="margin-top:-11px">	
<?php
$query="SELECT profile_id,firstname,lastname,gender,mobile_number,address,location,post_date,date_of_birth from personal_details WHERE email='$_SESSION[email]'";
$result = mysqli_query ($conn, $query); // Run the query.
      if (mysqli_num_rows($result)>0) { // If it ran OK, display the records
      // Fetch and print all the records
      while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
       $prof = htmlspecialchars($row['profile_id'], ENT_QUOTES);
       $firstname = htmlspecialchars($row['firstname'], ENT_QUOTES);
       $lastname = htmlspecialchars($row['lastname'], ENT_QUOTES);
       $gender = htmlspecialchars($row['gender'], ENT_QUOTES);
       $mobile_number = htmlspecialchars($row['mobile_number'], ENT_QUOTES);
       $address = htmlspecialchars($row['address'], ENT_QUOTES);
       $location = htmlspecialchars($row['location'], ENT_QUOTES);
       $date_of_birth = htmlspecialchars($row['date_of_birth'], ENT_QUOTES);
       $post_date = htmlspecialchars($row['post_date'], ENT_QUOTES);
       }
       mysqli_free_result ($result); // Free up the resources.
      }

  ?>
  <div style="margin-top:10px;">
  <center>				<img style="	border-radius: 50px;
" src="img/reg.jfif" width="100px" height="100px"><br>
<h1 style="font-size: 25px;color:teal;margin-top:-8px">My Details</h1>
</center>
  <div style="margin-top:10px;background-color:white;width:400px;margin:auto;">

<h1 style="font-size: 25px;color:purple">First Name:<?php echo$firstname; ?></h1>
<h1 style="font-size: 25px;color:purple">Last Name:<?php echo$lastname; ?></h1>
<h1 style="font-size: 25px;color:purple">Email:<?php echo$_SESSION['email']; ?></h1>
<h1 style="font-size: 25px;color:purple">Gender:<?php echo$gender; ?></h1>
<h1 style="font-size: 25px;color:purple">Mobile Number:<?php echo$mobile_number; ?></h1>
<h1 style="font-size: 25px;color:purple">Address:<?php echo$address; ?></h1>
<h1 style="font-size: 25px;color:purple">Location:<?php echo$location; ?></h1>
<h1 style="font-size: 25px;color:purple">Date Of Birth:<?php echo$date_of_birth; ?></h1>
</div>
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

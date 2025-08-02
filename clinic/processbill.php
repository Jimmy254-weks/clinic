<?php 
session_start();
if($_SESSION['role']!="Clerk")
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
  	<figcaption style="background-color:white;text-align: center;margin-top: -30px"><img src="img/acc.jpg" height="70px" width="70px"  ></figcaption><figure style="margin-top:-50px"><?php echo$_SESSION['role'];?><br><?php echo$_SESSION['email'];?></figure>
  </center>



  <p><a  href="clerkdashboard.php">My Dashboard</a></p>
  						<p><a href="clerk.php">Home</a></p>
  							  							<p><a href="billsqueue.php">Attend to Patients</a></p>
	<p><a id="active" href="payments.php">Payment Records</a></p>
	</div>


<div id="main">
 <div class="header">
 		  <button class="openbtn"  onclick ="openNav()" onmouseover="closeNav()">&#9776;</button> 
 	<center> <img src="img/d.jpg" height="100px" width="100px"></center>

<h1 style="margin-top:-40px;text-align: center;"><?php
echo$config_pannel4;
?></h1>
</div>
<div class="navbar">
	
<ol>
						
						<li><a   href="clerknotice.php" class="notification">
  <span>Notifications</span>
  <span class="badge"><?php echo$_SESSION['h'];?></span>
</a></li>
													<li><ahref="clerkmessage.php">Messages</a></li>
<li><a  href="clerkprofile.php">My Details</a></li> 
 <li><a   href="changeclerkpassword.php">Change Password</a></li>
 <li><a   href="logout.php">Logout</a></li>
</ol>
</div>
<div class="article" style="margin-top:-11px">	
	<?php 
if($_SERVER['REQUEST_METHOD']=='POST'){
	$payment=mysqli_real_escape_string($conn,$_POST['payment']);
$amount=mysqli_real_escape_string($conn,$_POST['amount']);
$date=mysqli_real_escape_string($conn,$_POST['date']);
if (empty($errors)) {
	 $query="INSERT INTO payments_records(patient_id,payment_method,total_amount,date,processed_date)VALUES('$_SESSION[patient_id]','$payment','$amount','$date',NOW())";
    $result=mysqli_query($conn,$query);
    if ($result==1) {
    }
    $query="INSERT INTO payments(patient_id,payment_method,total_amount,date,processed_date)VALUES('$_SESSION[patient_id]','$payment','$amount','$date',NOW())";
    $result=mysqli_query($conn,$query);
    if ($result==1) {
        echo "<div style='background-color:white;
    margin:auto;
    color:green;
    text-align:center;
    font-result:bolder;
    margin:50px;'>";
                                         echo'Patient payment details updated successfully';
                                                            echo "</div>";
                                                                header("refresh:3;url=billsqueue.php");


    }
 else{
    header("refresh:5;url=billsqueue.php");
    }
  }
  $query="SELECT * FROM patients WHERE patient_id='$_SESSION[patient_id]'";
      $result=mysqli_query($conn,$query);
      while ($row=mysqli_fetch_array($result)) {
          $email1=$row['email'];
      }
            $query="DELETE FROM bills WHERE patient_id='$_SESSION[patient_id]'";
            $result=mysqli_query($conn,$query);
            if ($result==1) {
                
            }

      $message='Thank you for paying your bills <a style=text-decoration:underline href="payment.php">Click Here to view your payment details</a><br>';
      $query="INSERT INTO messages(sender,receiver,message,status,post_date)VALUES('$_SESSION[email]','$_SESSION[email1]','$message','Pending',NOW())";
      $result=mysqli_query($conn,$query);
      if ($result==1) {
                                             unset($_SESSION['id']);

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

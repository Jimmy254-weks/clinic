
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
                             <p id="pd"><a id="active" href="appointment.php">Appointments</a></p>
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
<li><a  href="doctorprofile.php">My Details</a></li> 
 <li><a  href="changedoctorpassword.php">Change Password</a></li>
 <li><a   href="logout.php">Logout</a></li>
</ol>
</div>
<div class="article" style="margin-top:-11px">	
	
<?php
$query="SELECT * FROM appointments WHERE patient_id='$_SESSION[id]'";
$result=mysqli_query($conn,$query);
while($row=mysqli_fetch_array($result)){
	$status=$row['status'];
}
if ($status=="Pending") {
 echo"
        <style>
#success{
   background-color:white;
    margin:auto;
    color:red;
    text-align:center;
    font-weight:bolder;
    margin-top:50px;
    
}


        </style>
        <div id='success'>
    
          <p>You can not cancel the appointment request</p 
         <p> It is already  cancelled please try again</p>
        <br>
        </div>";
                                           header("refresh:4;url=appointment.php"); 
                                     unset($_SESSION['id']);
}
else{
    $query = "UPDATE appointments SET status='Pending' WHERE patient_id=? ";
                                    $q = mysqli_stmt_init($conn);
                                    mysqli_stmt_prepare($q, $query);
                                    mysqli_stmt_bind_param($q, 's', $_SESSION['id']);
                                    mysqli_stmt_execute($q);
                                    if (mysqli_stmt_affected_rows($q) == 1) { 
                                 
}
  $q="DELETE FROM schedules WHERE patient_id='$_SESSION[id]'";
$result=mysqli_query($conn,$q);
if ($result==1) {
	 echo"
        <style>
#success{
   background-color:white;
    margin:auto;
    color:green;
    text-align:center;
    font-weight:bolder;
    margin-top:50px;
}


        </style>
        <div id='success'>
    
          <p>Doctor appointment  request has been cancelled successfully</p>
        <br>
        </div>";
                                           header("refresh:3;url=appointment.php"); 
                                   
                              

         }
         $query="SELECT * FROM patients WHERE patient_id='$_SESSION[id]'";
      $result=mysqli_query($conn,$query);
      while ($row=mysqli_fetch_array($result)) {
          $email1=$row['email'];


      }
      $query="INSERT INTO messages(sender,receiver,message,status,post_date)VALUES('$_SESSION[email]','$email1','Dear applicant your appointment request has been cancelled we apologize for what has happenned we are trying to reschedule your appointment once approved you will get a notification','Pending',NOW())";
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

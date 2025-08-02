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
<body>
<div id="mySidebar" class="sidebar">
   <button class="closebtn" onclick="closeNav()">&times;</button>
  <center>
  	<figcaption style="background-color:white;text-align: center;margin-top: -30px"><img src="img/lab.jpg" height="70px" width="70px"  ></figcaption><figure style="margin-top:-50px"><?php echo$_SESSION['role'];?><br><?php echo$_SESSION['email'];?></figure>
  </center>



  <p><a id="active" href="labtechdashboard.php">My Dashboard</a></p>
  						<p><a  href="labtech.php">Home</a></p>
  							  							<p><a href="patientsqueue.php">Attend to Patients</a></p>
	<p><a href="patient1.php">Patients</a></p>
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

 <?php
 $errors=array();
if($_SERVER['REQUEST_METHOD']=='POST'){
	$id=mysqli_real_escape_string($conn,$_POST['id']);
	if ($id==1) {
$test=mysqli_real_escape_string($conn,$_POST['test']);
$res=mysqli_real_escape_string($conn,$_POST['status']);
if (empty($errors)) {
    $query="INSERT INTO patients_labdetails(patient_id,test_name,results,processed_date)VALUES('$_SESSION[patient_id]','$test','$res',NOW())";
    $result=mysqli_query($conn,$query);
    if ($result==1) {
        echo "<div style='background-color:white;
    margin:auto;
    color:green;
    text-align:center;
    font-result:bolder;
    margin:50px;'>";
                                         echo'Patient lab details updated successfully';
                                                            echo "</div>";
                                                                header("refresh:3;url=attend1.php");


    }
}
 else{
    header("refresh:5;url=attend1.php");
    }
  }
if ($id==2) {
	$amount=mysqli_real_escape_string($conn,$_POST['amount']);
$service=mysqli_real_escape_string($conn,$_POST['service']);

 $query="INSERT INTO bills(patient_id,amount,type_of_service,processed_date)VALUES('$_SESSION[patient_id]','$amount','$service',NOW())";
    $result=mysqli_query($conn,$query);
    if ($result==1) {
        echo "<div style='background-color:white;
    margin:auto;
    color:green;
    text-align:center;
    font-result:bolder;
    margin:50px;'>";
                                         echo'Patient bill details updated successfully';
                                                            echo "</div>";
                                                                header("refresh:3;url=attend1.php");


    }
    $query="INSERT INTO bill_records(patient_id,amount,type_of_service,processed_date)VALUES('$_SESSION[patient_id]','$amount','$service',NOW())";
    $result=mysqli_query($conn,$query);
    if ($result==1) {
    }


}




}






        ?> 
        <?php
         if(isset($errors) && $errors!=array()){
            $errorstring ="";
            foreach ($errors as $msg) { // Print each error.
           
            $errorstring .= "$msg<br>\n";

            }
              echo"
        <style>
#error{
   background-color:white;
    margin:auto;
    color:red;
    text-align:center;
    font-result:bolder;
    margin:50px;
}
p{
    margin-top:20px;
}

        </style>
        <div id='error'>
    
          <p>$errorstring</p>
        <br>
        </div>";
        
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

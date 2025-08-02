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



  <p><a href="doctordashboard.php">My Dashboard</a></p>
  						<p><a id="active" href="doctor.php">Home</a></p>
  							<p><a href="appointment.php">Appointments</a></p>
  							  							<p><a href="patientqueue.php">Attend to Patients</a></p>
	<p><a href="patient.php">Patients</a></p>
		<p><a href="consultations.php">Consultations</a></p>
	<p><a href="labdetails.php">Lab Results</a></p>
	<p><a href="medicines.php">Medicines</a></p>
		<p><a href="bill.php">Bills</a></p>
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
 $errors=array();
if($_SERVER['REQUEST_METHOD']=='POST'){
	$id=mysqli_real_escape_string($conn,$_POST['id']);
	if ($id==1) {
$age=mysqli_real_escape_string($conn,$_POST['age']);
$weight=mysqli_real_escape_string($conn,$_POST['weight']);
$height=mysqli_real_escape_string($conn,$_POST['height']);
$blood=mysqli_real_escape_string($conn,$_POST['blood']);
if (empty($errors)) {
    $query="INSERT INTO patient_details(patient_id,age,weight,height,blood_pressure,processed_date)VALUES('$_SESSION[patient_id]','$age','$weight','$height','$blood',NOW())";
    $result=mysqli_query($conn,$query);
    if ($result==1) {
        echo "<div style='background-color:white;
    margin:auto;
    color:green;
    text-align:center;
    font-weight:bolder;
    margin:50px;'>";
                                         echo'Patient details updated successfully';
                                                            echo "</div>";
                                                                header("refresh:3;url=attend.php");


    }
}
 else{
    header("refresh:5;url=attend.php");
    }
  }
if ($id==2) {
	$diagnosis=mysqli_real_escape_string($conn,$_POST['diagnosis']);
$treatment=mysqli_real_escape_string($conn,$_POST['treat']);
$date=mysqli_real_escape_string($conn,$_POST['date']);
$weight=mysqli_real_escape_string($conn,$_POST['weight']);
$height=mysqli_real_escape_string($conn,$_POST['height']);
$blood=mysqli_real_escape_string($conn,$_POST['blood']);
 $query="INSERT INTO consultations(diagnosis,treatment,patient_id,consultation_date,weight,height,blood_pressure,processed_date)VALUES('$diagnosis','$treatment','$_SESSION[patient_id]','$date','$weight','$height','$blood',NOW())";
    $result=mysqli_query($conn,$query);
    if ($result==1) {
        echo "<div style='background-color:white;
    margin:auto;
    color:green;
    text-align:center;
    font-weight:bolder;
    margin:50px;'>";
                                         echo'Patient consultation details updated successfully';
                                                            echo "</div>";
                                                                header("refresh:3;url=attend.php");


    }


}
if ($id==3) {
    $medicine=mysqli_real_escape_string($conn,$_POST['medicine']);
$purpose=mysqli_real_escape_string($conn,$_POST['purpose']);
$date=mysqli_real_escape_string($conn,$_POST['date']);
$dosage=mysqli_real_escape_string($conn,$_POST['dose']);
 $query="INSERT INTO medicines(patient_id,medicine_name,purpose,dosage,date,processed_date)VALUES('$_SESSION[patient_id]','$medicine','$purpose','$dosage','$date',NOW())";
    $result=mysqli_query($conn,$query);
    if ($result==1) {
        echo "<div style='background-color:white;
    margin:auto;
    color:green;
    text-align:center;
    font-weight:bolder;
    margin:50px;'>";
                                         echo'Patient medicine details updated successfully';
                                                            echo "</div>";
                                                                header("refresh:3;url=attend.php");


    }
    $query="INSERT INTO medicines_records(patient_id,medicine_name,purpose,dosage,date,processed_date)VALUES('$_SESSION[patient_id]','$medicine','$purpose','$dosage','$date',NOW())";
    $result=mysqli_query($conn,$query);
    if ($result==1) {
    }


}
if ($id==4) {
    $days=mysqli_real_escape_string($conn,$_POST['days']);
$total=mysqli_real_escape_string($conn,$_POST['total']);
$instructions=mysqli_real_escape_string($conn,$_POST['instruct']);
$date=mysqli_real_escape_string($conn,$_POST['date']);
 $query="INSERT INTO prescriptions(patient_id,duration,total,instructions,date,processed_date)VALUES('$_SESSION[patient_id]','$days','$total','$instructions','$date',NOW())";
    $result=mysqli_query($conn,$query);
    if ($result==1) {
        echo "<div style='background-color:white;
    margin:auto;
    color:green;
    text-align:center;
    font-weight:bolder;
    margin:50px;'>";
                                         echo'medicine prescription details updated successfully';
                                                            echo "</div>";
                                                                header("refresh:3;url=attend.php");


    }


}
if ($id==5) {
$mobile=mysqli_real_escape_string($conn,$_POST['mobile']);
$date=mysqli_real_escape_string($conn,$_POST['date']);
$time=mysqli_real_escape_string($conn,$_POST['time']);
$query="DELETE  FROM schedules WHERE patient_id='$_SESSION[patient_id]'";
$result=mysqli_query($conn,$query);
if ($result==1) {
    
}
 $q="INSERT  INTO schedules(doctor_id,patient_id,doctor_contact,scheduled_date,scheduled_time,room_number,processed_date)VALUES('$_SESSION[doctor_id]','$_SESSION[patient_id]','$mobile','$date','$time','$_SESSION[room]',NOW())";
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
    
          <p>Doctor appointment request successful</p>
        <br>
        </div>";
                                           header("refresh:3;url=attend.php"); 

                                             unset($_SESSION['room']);
                                             unset($_SESSION['doctor_id']);


         }

         }
          if ($id==6) {

             $amount=mysqli_real_escape_string($conn,$_POST['amount']);
$service=mysqli_real_escape_string($conn,$_POST['service']);
 $query="INSERT INTO bills(patient_id,amount,type_of_service,processed_date)VALUES('$_SESSION[patient_id]','$amount','$service',NOW())";
    $result=mysqli_query($conn,$query);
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
    
          <p>Patient bill details updated successfully</p>
        <br>
        </div>";
                                           header("refresh:3;url=attend.php"); 


    }
$query="INSERT INTO bill_records(patient_id,amount,type_of_service,processed_date)VALUES('$_SESSION[patient_id]','$amount','$service',NOW())";
    $result=mysqli_query($conn,$query);
    if ($result==1) {
    }

}
if ($id==7) {

             $case=mysqli_real_escape_string($conn,$_POST['case']);
$description=mysqli_real_escape_string($conn,$_POST['desc']);
$date=mysqli_real_escape_string($conn,$_POST['date']);
 $query="INSERT INTO disease_cases(patient_id,case_name,case_description,date,processed_date)VALUES('$_SESSION[patient_id]','$case','$description','$date',NOW())";
    $result=mysqli_query($conn,$query);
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
    
          <p>Patient case details updated successfully</p>
        <br>
        </div>";
                                           header("refresh:3;url=attend.php"); 


    }
}

         $query="SELECT * FROM patients WHERE patient_id='$_SESSION[patient_id]'";
      $result=mysqli_query($conn,$query);
      while ($row=mysqli_fetch_array($result)) {
          $email1=$row['email'];
      }
            $query="UPDATE appointments SET status='Approved' WHERE patient_id='$_SESSION[patient_id]'";
            $result=mysqli_query($conn,$query);
            if ($result==1) {
                
            }

      $message='Thank you for visiting our clinic  <a style=text-decoration:underline href="patientcheckout.php">Click Here to view your next schedule</a><br>';
      $query="INSERT INTO messages(sender,receiver,message,status,post_date)VALUES('$_SESSION[email]','$email1','$message','Pending',NOW())";
      $result=mysqli_query($conn,$query);
      if ($result==1) {
                                            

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
    font-weight:bolder;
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

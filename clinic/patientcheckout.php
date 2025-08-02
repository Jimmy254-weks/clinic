<?php 
session_start();
if($_SESSION['role']!="Patient")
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
  	<figcaption style="background-color:white;text-align: center;margin-top: -30px"><img src="img/Ua.png" height="70px" width="70px"  ></figcaption><figure style="margin-top:-50px"><?php echo$_SESSION['role'];?><br><?php echo$_SESSION['email'];?></figure>
  </center>


  <p><a href="patientdashboard.php">Dashboard</a></p>
  						<p><a id="active" href="home.php">Home</a></p>
	<p  ><a href="book.php">Book Appointment</a></p>
	<p><a href="consult.php">Consultations</a></p>
	<p><a href="medicine.php">Medicines</a></p>
		<p><a href="lab.php">Lab Results</a></p>
	<p><a href="payment.php">Payment Details</a></p>
	<p><a href="disease.php">Diagnosis Records</a></p>
	</div>


<div id="main">
 <div class="header">
 		  <button class="openbtn"  onclick ="openNav()" onmouseover="closeNav()">&#9776;</button> 
 	<center> <img src="img/d.jpg" height="100px" width="100px"></center>

<h1 style="margin-top:-40px;text-align: center;"><?php
echo$config_mod;
?></h1>
</div>
<div class="navbar">
	
<ol>
						
						<li><a href="patientnotice.php" class="notification">
  <span>Notifications</span>
  <span class="badge"><?php echo$_SESSION['h'];?></span>
</a></li>
													<li><a href="patientmessage.php">Messages</a></li>
<li><a  href="myprofile.php">My Details</a></li> 
 <li><a  href="changepassword.php">Change Password</a></li>
 <li><a href="logout.php">Logout</a></li>
</ol>
</div>
<div class="article" style="margin-top:-11px">	

  <center>  
  <?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$date=mysqli_real_escape_string($conn,$_POST['date']);
$time=mysqli_real_escape_string($conn,$_POST['time']);
                           $query = "SELECT scheduled_date FROM re_schedules WHERE patient_id= ?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "i", $_SESSION['pat']);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {

                	echo "<div style='background-color:white;
    margin:auto;
    color:red;
    text-align:center;
    font-weight:bolder;
    margin:50px;'>";
                                 echo'You can only resechedule doctor appointment once<br>';
                                         echo'The patient with that details already exists in our database please try again';
                                                         	echo "</div>";
                                                         	                                           header("refresh:5;url=patientcheckout.php"); 


                            }
                        
else{
 $q="INSERT  INTO re_schedules(doctor_id,patient_id,scheduled_date,scheduled_time,processed_date)VALUES('$_SESSION[doc]','$_SESSION[pat]','$date','$time',NOW())";
                                     $result=mysqli_query($conn,$q);
                                     if ($result==1) {

           echo"
      
    
          <p style= 'background-color:white;
    margin:auto;
    color:green;
    text-align:center;
    font-weight:bolder;
    margin-top:50px;'>Doctor re-appointment request successful</p>
        ";
                                           header("refresh:3;url=home.php"); 
                                           unset($_SESSION['doc']);
                                                                                      unset($_SESSION['pat']);


                                   
                              

                                       
                                     
                                   
                              

         }

}
}

  ?>

    <?php      

        // Connect to the database

        $conn = mysqli_connect('localhost', 'root', '');  

        if (! $conn) {  

            die("Connection failed" . mysqli_connect_error());  

            }  

                else {  

            mysqli_select_db($conn, 'myclinic');  

        }       

        // variable to store number of rows per page

        $limit = 3;    

        // update the active page number

        if (isset($_GET["page"])) {    

            $page_number  = $_GET["page"];    

        }    

        else {    

          $page_number=1;    

        }       

        // get the initial page number 

        $initial_page = ($page_number-1) * $limit;       

        // get data of selected rows per page 

        $getQuery = "SELECT doctors.doctor_id,doctors.email,doctors.firstname,doctors.lastname,patients.patient_id,schedules.doctor_contact,schedules.scheduled_date,schedules.scheduled_time,schedules.room_number,schedules.processed_date,appointments.status FROM doctors,patients,appointments,schedules WHERE patients.patient_id=schedules.patient_id AND patients.email=? AND appointments.status='Approved'  LIMIT $initial_page, $limit"; 
         $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $getQuery);
                                   mysqli_stmt_bind_param($q, 's', $_SESSION['email']);
                                    // execute query
                                    mysqli_stmt_execute($q);
                                   $result = mysqli_stmt_get_result($q);
                                     

          

    ?>     

    <div class="container">   

      <br>   

 <div style="background-color:skyblue;color: blue;margin: 10px;">   

        <h1 style="background-color:blue;color: white;">My Schedules</h1> 

        <table class="table table-striped table-condensed    

                                          table-bordered">   

          <thead>   

            <tr>      

              <th>Doctor Name</th>
 <th>Doctor Email</th>
 <th>Doctor Contact</th>
 <th>Scheduled Date</th>
 <th>Scheduled Time</th>
  <th>Room Number</th>
  <th>Status</th>
  <th>Processed Date</th>
  <th>Schedule Appointment</th>
 
            </tr>   

          </thead>   

          <tbody>   

    <?php     

           $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                                   if ((mysqli_num_rows($result)>0))
                                    { 
                                      $_SESSION['doc']=$row['doctor_id'];
                                       $_SESSION['pat']=$row['patient_id'];
          
               
            ?>     


            <tr>     
                          <td><?php $fn=$row['firstname'];$ln=$row['lastname'];echo"$fn"."$ln"; ?></td>              
            <td><?php echo $row["email"]; ?></td>              
                        <td><?php echo $row["doctor_contact"]; ?></td>                           
                      <td><?php echo $row["scheduled_date"]; ?></td>              
            <td><?php echo $row["scheduled_time"]; ?></td>              
            <td><?php echo $row["room_number"]; ?></td>
                                    <td><?php echo $row["status"]; ?></td>              
              
            <td><?php echo $row["processed_date"]; ?></td> 

            <td><?php require("mod.html");
?>
       </td>

                                                      

            </tr>     

            <?php     

                };    

            ?>     

          </tbody>   

        </table>    

     <div class="Items" style="display: inline-block;">    

      <?php  

        $getQuery = "SELECT COUNT(*),doctors.doctor_id,doctors.email,doctors.firstname,doctors.lastname,patients.patient_id,schedules.patient_id,schedules.doctor_id,schedules.doctor_contact,schedules.scheduled_date,schedules.scheduled_time,schedules.room_number,schedules.processed_date,appointments.status FROM doctors,patients,appointments,schedules WHERE patients.patient_id=schedules.patient_id AND patients.email='$_SESSION[email]' AND appointments.status='Approved'";     

        $result = mysqli_query($conn, $getQuery);     

        $row = mysqli_fetch_row($result);     

        $total_rows = $row[0]; 
        if($total_rows==0){
        echo"<h1 style=text-align:center;color:red;background-color:white>No schedule(s) Detail(s) Found</h1><hr><br>";

}

    echo "</br>";            

        // get the required number of pages

        $total_pages = ceil($total_rows / $limit);     

        $pageURL = "";             

        if($page_number>=2){   

            echo "<a href='patientcheckout.php?page=".($page_number-1)."'>  Prev </a>";   

        }                          

        for ($i=1; $i<=$total_pages; $i++) {   

          if ($i == $page_number) {   

              $pageURL .= "<a style=color:white;background-color:black  href='patientcheckout.php?page="  

                                                .$i."'>".$i." </a>";   

          }               

          else  {   

              $pageURL .= "<a href='patientcheckout.php?page=".$i."'>   

                                                ".$i." </a>";     

          }   

        };     

        echo $pageURL;    

        if($page_number<$total_pages){   

            echo "<a href='patientcheckout.php?page=".($page_number+1)."'>  Next </a>";   

        }     

      ?>    

      </div>    

      <input style="width: 50px;" type="number" min="1" max="<?php echo $total_pages?>"   

      placeholder="<?php echo $page_number."/".$total_pages; ?>" required>   

      <button style="background-color:black;color:white;width: 50px;padding:10px;margin-bottom: 50px" onClick="go2Page();">Go</button>    

    </div>   

  </div>  

</center>   

  <script>   

    function go2Page()   

    {   

        var page = document.getElementById("page").value;   

        page = ((page><?php echo $total_pages; ?>)?<?php echo $total_pages; ?>:((page<1)?1:page));   

        window.location.href = 'patientcheckout.php?page='+page;   

    }   

  </script>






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

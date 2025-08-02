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
  						 <p id="pd"><a href="doctor.php">Home</a></p>
  							 <p id="pd"><a href="appointment.php">Appointments</a></p>
  							  							 <p id="pd"><a href="patientqueue.php">Attend to Patients</a></p>
	 <p id="pd"><a href="patient.php">Patients</a></p>
		 <p id="pd"><a href="consultations.php">Consultations</a></p>
				 <p id="pd"><a href="cases.php">Diseases</a></p>
	 <p id="pd"><a href="labresults.php">Lab Results</a></p>
	 <p id="pd"><a id="active" href="medicines.php">Medicines</a></p>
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
	<!--patient medicines details-->
<center>
 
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

        $limit = 1;    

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

        $getQuery = "SELECT patients.patient_id, patients.firstname,patients.lastname,patients.email,appointments.date_of_birth,appointments.gender,appointments.mobile_number,appointments.location,appointments.service,medicines.medicine_name,medicines.purpose,medicines.dosage,medicines.date,medicines.processed_date FROM patients,appointments,medicines WHERE medicines.patient_id=patients.patient_id LIMIT $initial_page, $limit";     

        $result = mysqli_query ($conn, $getQuery);    

    ?>     

    <div class="container">   

      <br>   

        <div style="background-color:skyblue;color: blue;margin: 10px;width: fit-content;">   

        <h1 style="color:white;background-color: blue;">Patient(s) Medicine(s) Detail(s)</h1>


        <table class="table table-striped table-condensed    

                                          table-bordered">   

          <thead>   

            <tr>      

              <th>First Name</th>
  <th>Last Name</th>
 <th>Email</th>
 <th>Date Of Birth</th>
 <th>Gender</th>
 <th>Mobile Number</th>
  <th>Location</th>
  <th>Service</th>
  <th>Medicine Name</th>
 <th>Purpose</th>
    <th>Dosage</th>
<th>Date</th>
<th>Processed Date</th>

            </tr>   

          </thead>   

          <tbody>   

    <?php     

            while ($row = mysqli_fetch_array($result)) {    
               

            ?>     


            <tr>     
                          <td><?php echo $row["firstname"]; ?></td>              
            <td><?php echo $row["lastname"]; ?></td>              
            <td><?php echo $row["email"]; ?></td>              
            <td><?php echo $row["date_of_birth"]; ?></td>   
            <td><?php echo $row["gender"]; ?></td>  
                        <td><?php echo $row["mobile_number"]; ?></td>              
            <td><?php echo $row["location"]; ?></td>    
                        <td><?php echo $row["service"]; ?></td>              
                                                             <td><?php echo $row["medicine_name"]; ?></td>  
                        <td><?php echo $row["purpose"]; ?></td>  
                                                <td><?php echo $row["dosage"]; ?></td>              
                        <td><?php echo $row["date"]; ?></td>              
                                                <td><?php echo $row["processed_date"]; ?></td>              
            
            
          


                                                      

            </tr>     

            <?php     

                };    

            ?>     

          </tbody>   

        </table>    

     <div class="Items" style="display: inline-block;">    

      <?php  

        $getQuery = "SELECT COUNT(*),patients.patient_id, patients.firstname,patients.lastname,patients.email,appointments.date_of_birth,appointments.gender,appointments.mobile_number,appointments.location,appointments.service,medicines.medicine_name,medicines.purpose,medicines.dosage,medicines.date,medicines.processed_date FROM patients,appointments,medicines WHERE medicines.patient_id=patients.patient_id";     

        $result = mysqli_query($conn, $getQuery);     

        $row = mysqli_fetch_row($result);     

        $total_rows = $row[0]; 
        if($total_rows==0){
        echo"<h1 style=text-align:center;color:red;background-color:white>No Patient(s) Detail(s) Found</h1><hr><br>";

}

    echo "</br>";            

        // get the required number of pages

        $total_pages = ceil($total_rows / $limit);     

        $pageURL = "";             

        if($page_number>=2){   

            echo "<a href='medicines.php?page=".($page_number-1)."'>  Prev </a>";   

        }                          

        for ($i=1; $i<=$total_pages; $i++) {   

          if ($i == $page_number) {   

              $pageURL .= "<a style=color:white;background-color:black  href='medicines.php?page="  

                                                .$i."'>".$i." </a>";   

          }               

          else  {   

              $pageURL .= "<a href='medicines.php?page=".$i."'>   

                                                ".$i." </a>";     

          }   

        };     

        echo $pageURL;    

        if($page_number<$total_pages){   

            echo "<a href='medicines.php?page=".($page_number+1)."'>  Next </a>";   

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

        window.location.href = 'medicines.php?page='+page;   

    }   

  </script>
</center>	
	<!--patient medicines  prescrptions details-->
<center>
 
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

        $limit = 1;    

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

        $getQuery = "SELECT patients.patient_id, patients.firstname,patients.lastname,patients.email,appointments.date_of_birth,appointments.gender,appointments.mobile_number,appointments.location,appointments.service,prescriptions.duration,prescriptions.total,prescriptions.instructions,prescriptions.date,prescriptions.processed_date FROM patients,appointments,prescriptions LIMIT $initial_page, $limit";     

        $result = mysqli_query ($conn, $getQuery);    

    ?>     

    <div class="container">   

      <br>   

        <div style="background-color:skyblue;color: blue;margin: 10px;">   

        <h1 style="color:white;background-color: blue;">Patient(s) Medicine(s) Prescription(s)</h1>


        <table class="table table-striped table-condensed    

                                          table-bordered">   

          <thead>   

            <tr>      

              <th>First Name</th>
  <th>Last Name</th>
 <th>Email</th>
 <th>Date Of Birth</th>
 <th>Gender</th>
 <th>Mobile Number</th>
  <th>Location</th>
  <th>Service</th>
  <th>Duration</th>
      <th>Total Tablets|Capsules Per Day</th>
 <th>Instructions</th>
<th>Date</th>
<th>Processed Date</th>

            </tr>   

          </thead>   

          <tbody>   

    <?php     

            while ($row = mysqli_fetch_array($result)) {    
               

            ?>     


            <tr>     
                          <td><?php echo $row["firstname"]; ?></td>              
            <td><?php echo $row["lastname"]; ?></td>              
            <td><?php echo $row["email"]; ?></td>              
            <td><?php echo $row["date_of_birth"]; ?></td>   
            <td><?php echo $row["gender"]; ?></td>  
                        <td><?php echo $row["mobile_number"]; ?></td>              
            <td><?php echo $row["location"]; ?></td>    
                        <td><?php echo $row["service"]; ?></td>              
                                                             <td><?php echo $row["duration"]; ?></td>  
                        <td><?php echo $row["total"]; ?></td>  
                                                <td><?php echo $row["instructions"]; ?></td>              
                        <td><?php echo $row["date"]; ?></td>              
                                                <td><?php echo $row["processed_date"]; ?></td>              
            
            
          


                                                      

            </tr>     

            <?php     

                };    

            ?>     

          </tbody>   

        </table>    

     <div class="Items" style="display: inline-block;">    

      <?php  

        $getQuery = "SELECT COUNT(*), patients.patient_id, patients.firstname,patients.lastname,patients.email,appointments.date_of_birth,appointments.gender,appointments.mobile_number,appointments.location,appointments.service,prescriptions.duration,prescriptions.total,prescriptions.instructions,prescriptions.date,prescriptions.processed_date FROM patients,appointments,prescriptions ";     

        $result = mysqli_query($conn, $getQuery);     

        $row = mysqli_fetch_row($result);     

        $total_rows = $row[0]; 
        if($total_rows==0){
        echo"<h1 style=text-align:center;color:red;background-color:white>No Patient(s) Detail(s) Found</h1><hr><br>";

}

    echo "</br>";            

        // get the required number of pages

        $total_pages = ceil($total_rows / $limit);     

        $pageURL = "";             

        if($page_number>=2){   

            echo "<a href='medicines.php?page=".($page_number-1)."'>  Prev </a>";   

        }                          

        for ($i=1; $i<=$total_pages; $i++) {   

          if ($i == $page_number) {   

              $pageURL .= "<a style=color:white;background-color:black  href='medicines.php?page="  

                                                .$i."'>".$i." </a>";   

          }               

          else  {   

              $pageURL .= "<a href='medicines.php?page=".$i."'>   

                                                ".$i." </a>";     

          }   

        };     

        echo $pageURL;    

        if($page_number<$total_pages){   

            echo "<a href='medicines.php?page=".($page_number+1)."'>  Next </a>";   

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

        window.location.href = 'medicines.php?page='+page;   

    }   

  </script>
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

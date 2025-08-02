 <?php
if($_SERVER['REQUEST_METHOD']=="POST"){
    $query = "UPDATE schedules SET scheduled_date='$_SESSION[date]',scheduled_time='$_SESSION[time]',processed_date=NOW() WHERE patient_id=? ";
                                    $q = mysqli_stmt_init($conn);
                                    mysqli_stmt_prepare($q, $query);
                                    
                                    mysqli_stmt_bind_param($q, 's',  $_SESSION['id']);
                                   
                                    mysqli_stmt_execute($q);
                                    if (mysqli_stmt_affected_rows($q) == 1) {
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
                                           header("refresh:3;url=patientqueue.php"); 
                                   
                                  
}
 $q="DELETE FROM re_schedules WHERE patient_id='$_SESSION[id]'";
$result=mysqli_query($conn,$q);
if ($result==1) {
  
         }
  $message='Thank you your  Doctor reschedule request has been approved <a style=text-decoration:underline href="patientcheckout.php">Click Here to View Booking  Status</a><br>';
      $query="INSERT INTO messages(sender,receiver,message,status,post_date)VALUES('$_SESSION[email]','$_SESSION[email1]','$message','Pending',NOW())";
      $result=mysqli_query($conn,$query);
      if ($result==1) {
                                             unset($_SESSION['id']);

                                            unset($_SESSION['email1']);

                                            unset($_SESSION['date']);
                                             unset($_SESSION['time']);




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

        $getQuery = "SELECT doctors.doctor_id,doctors.email, patients.patient_id, patients.firstname,patients.lastname,patients.email,appointments.date_of_birth,appointments.gender,appointments.mobile_number,appointments.location,appointments.service,appointments.status,re_schedules.scheduled_date,re_schedules.scheduled_time,re_schedules.processed_date FROM doctors, patients,appointments,re_schedules WHERE appointments.patient_id=re_schedules.patient_id AND appointments.doctor_id=re_schedules.doctor_id AND doctors.email='$_SESSION[email]' AND appointments.status='Approved' LIMIT $initial_page, $limit";     

        $result = mysqli_query ($conn, $getQuery);    

    ?>     

    <div class="container">   

      <br>   

        <div style="background-color:skyblue;color: blue;margin: 10px;">   

        <h1 style="color:white;background-color: blue;">Patient(s) Re-Schedule List</h1>


        <table class="table table-striped table-condensed    

                                          table-bordered">   

          <thead>   

            <tr>      

              <th>First Name</th>
  <th>Last Name</th>
 <th>Email</th>
 <th>Mobile Number</th>
  <th>Service</th>
 <th>Patient Schedule Date</th>
 <th>Patient Schedule Time</th>
<th>Processed Date</th>
<th>Approve Appointment</th>

            </tr>   

          </thead>   

          <tbody>   

    <?php     

            while ($row = mysqli_fetch_array($result)) {    
                  // Table head
            	$_SESSION['id']=$row['patient_id'];
               $_SESSION['email1']=$row['email'];
              $_SESSION['date']=$row['scheduled_date'];
              $_SESSION['time']=$row['scheduled_time'];



            ?>     


            <tr>     
                          <td><?php echo $row["firstname"]; ?></td>              
            <td><?php echo $row["lastname"]; ?></td>              
            <td><?php echo $row["email"]; ?></td>              
        
                        <td><?php echo $row["mobile_number"]; ?></td>                 
                        <td><?php echo $row["service"]; ?></td>              
                                  <td><?php echo $row["scheduled_date"]; ?></td>              
            <td><?php echo $row["scheduled_time"]; ?></td>              
                        <td><?php echo $row["processed_date"]; ?></td>              
            <td><form method="post">
               <button id="button">Approve</button>
            </form>
       </td>



                                                      

            </tr>     

            <?php     

                };    

            ?>     

          </tbody>   

        </table>    

     <div class="Items" style="display: inline-block;">    

      <?php  

        $getQuery = "SELECT COUNT(*), doctors.doctor_id,doctors.email, patients.patient_id, patients.firstname,patients.lastname,patients.email,appointments.date_of_birth,appointments.gender,appointments.mobile_number,appointments.location,appointments.service,appointments.status,re_schedules.scheduled_date,re_schedules.scheduled_time,re_schedules.processed_date FROM doctors, patients,appointments,re_schedules WHERE appointments.patient_id=re_schedules.patient_id AND appointments.doctor_id=re_schedules.doctor_id AND doctors.email='$_SESSION[email]' AND appointments.status='Approved'";     

        $result = mysqli_query($conn, $getQuery);     

        $row = mysqli_fetch_row($result);     

        $total_rows = $row[0]; 
        if($total_rows==0){
        echo"<h1 style=text-align:center;color:red;background-color:white>No Patient(s) Re-Schedule(s)  Detail(s) Found</h1><hr><br>";

}

    echo "</br>";            

        // get the required number of pages

        $total_pages = ceil($total_rows / $limit);     

        $pageURL = "";             

        if($page_number>=2){   

            echo "<a href='doctor.php?page=".($page_number-1)."'>  Prev </a>";   

        }                          

        for ($i=1; $i<=$total_pages; $i++) {   

          if ($i == $page_number) {   

              $pageURL .= "<a style=color:white;background-color:black  href='doctor.php?page="  

                                                .$i."'>".$i." </a>";   

          }               

          else  {   

              $pageURL .= "<a href='doctor.php?page=".$i."'>   

                                                ".$i." </a>";     

          }   

        };     

        echo $pageURL;    

        if($page_number<$total_pages){   

            echo "<a href='doctor.php?page=".($page_number+1)."'>  Next </a>";   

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

        window.location.href = 'doctor.php?page='+page;   

    }   

  </script>
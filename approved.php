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

        $getQuery = "SELECT doctors.doctor_id, patients.patient_id, patients.firstname,patients.lastname,patients.email,appointments.date_of_birth,appointments.gender,appointments.mobile_number,appointments.location,appointments.service,appointments.status,schedules.scheduled_date,schedules.scheduled_time,schedules.room_number,schedules.processed_date FROM doctors, patients,appointments,schedules WHERE patients.patient_id=appointments.patient_id AND doctors.doctor_id=appointments.doctor_id AND doctors.email='$_SESSION[email]' AND appointments.status='Approved' LIMIT $initial_page, $limit";     

        $result = mysqli_query ($conn, $getQuery);    

    ?>     

    <div class="container">   

      <br>   
  <div style="background-color:skyblue;color: blue;margin: 10px;">   

        <h1 style="color:white;background-color: blue;">Approved Appointment List</h1>  


        <table class="table table-striped table-condensed    

                                          table-bordered">   

          <thead>   

            <tr>      

              <th>First Name</th>
  <th>Last Name</th>
 <th>Email</th>
 <th>Mobile Number</th>
  <th>Service</th>
 <th>Status</th>
 <th>Scheduled Date</th>
 <th>Scheduled Time</th>
  <th>Room Number</th>
<th>Processed Date</th>
<th>Cancel Appointment</th>
<th>Attend to Patient</th>

            </tr>   

          </thead>   

          <tbody>   

    <?php     

            while ($row = mysqli_fetch_array($result)) {    
                  // Table head
            	

                $_SESSION['doctor_id']=$row['doctor_id'];
                $_SESSION['service']=$row['service'];
                   $_SESSION['firstname']=$row['firstname'];   
            $_SESSION['lastname']=$row['lastname'];   
            $_SESSION['email1']=$row['email'];   
            $_SESSION['dob']=$row['date_of_birth'];   
            $_SESSION['gender']=$row['gender'];   
            $_SESSION['mobile']=$row['mobile_number'];   
            $_SESSION['location']=$row['location'];
            $_SESSION['patient_id']=$row['patient_id'];
                        $_SESSION['room']=$row['room_number'];


            ?>     


            <tr>     
                          <td><?php echo $row["firstname"]; ?></td>              
            <td><?php echo $row["lastname"]; ?></td>              
            <td><?php echo $row["email"]; ?></td>              
                        <td><?php echo $row["mobile_number"]; ?></td>              
                        <td><?php echo $row["service"]; ?></td>              
                      <td><?php echo $row["status"]; ?></td> 
                                  <td><?php echo $row["scheduled_date"]; ?></td>              
            <td><?php echo $row["scheduled_time"]; ?></td>              
            <td><?php echo $row["room_number"]; ?></td>
                        <td><?php echo $row["processed_date"]; ?></td>              
            <td><a href="cancelappointment.php" id="button2" style="font-size:20px;padding: 5px;">Cancel</a>
       </td>
       <td><a id="button" href="attend.php">Attend</a></td>



                                                      

            </tr>     

            <?php     

                };    

            ?>     

          </tbody>   

        </table>    

     <div class="Items" style="display: inline-block;">    

      <?php  

        $getQuery = "SELECT COUNT(*), doctors.doctor_id, patients.patient_id, patients.firstname,patients.lastname,patients.email,appointments.date_of_birth,appointments.gender,appointments.mobile_number,appointments.location,appointments.service,appointments.status,schedules.scheduled_date,schedules.scheduled_time,schedules.room_number,schedules.processed_date FROM doctors, patients,appointments,schedules WHERE patients.patient_id=appointments.patient_id AND doctors.doctor_id=appointments.doctor_id AND doctors.email='$_SESSION[email]' AND appointments.status='Approved' ";     

        $result = mysqli_query($conn, $getQuery);     

        $row = mysqli_fetch_row($result);     

        $total_rows = $row[0]; 
        if($total_rows==0){
        echo"<h1 style=text-align:center;color:red;background-color:white>No Approved Appointment  Detail(s) Found</h1><hr><br>";

}

    echo "</br>";            

        // get the required number of pages

        $total_pages = ceil($total_rows / $limit);     

        $pageURL = "";             

        if($page_number>=2){   

            echo "<a href='patientqueue.php?page=".($page_number-1)."'>  Prev </a>";   

        }                          

        for ($i=1; $i<=$total_pages; $i++) {   

          if ($i == $page_number) {   

              $pageURL .= "<a style=color:white;background-color:black  href='patientqueue.php?page="  

                                                .$i."'>".$i." </a>";   

          }               

          else  {   

              $pageURL .= "<a href='patientqueue.php?page=".$i."'>   

                                                ".$i." </a>";     

          }   

        };     

        echo $pageURL;    

        if($page_number<$total_pages){   

            echo "<a href='patientqueue.php?page=".($page_number+1)."'>  Next </a>";   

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

        window.location.href = 'patientqueue.php?page='+page;   

    }   

  </script>
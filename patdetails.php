<!---patient details-->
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

        $getQuery = "SELECT * FROM patient_details WHERE patient_id='$_SESSION[patient_id]' LIMIT  $initial_page, $limit";     

        $result = mysqli_query ($conn, $getQuery);    

    ?>     

    <div class="container">   

      <br>   

        <div style="background-color:skyblue;color: blue;margin: 10px;">   
        <h1 style="background-color:blue;color: white;" >Patient Details</h1>
        <table class="table table-striped table-condensed    

                                          table-bordered">   

          <thead>   

            <tr>      

              <th>Patient Age</th>
  <th>Patient Weight(KG)</th>
    <th>Patient Height(CM)</th>
  <th>Blood Pressure</th>
<th>Processed Date</th>

            </tr>   

          </thead>   

          <tbody>   

    <?php     

            while ($row = mysqli_fetch_array($result)) {    
                  // Table head
            	$_SESSION['id']=$row['patient_id'];
               $_SESSION['age']=$row['age'];
              $_SESSION['weight']=$row['weight'];
              $_SESSION['height']=$row['height'];
                            $_SESSION['blood']=$row['blood_pressure'];




            ?>     


            <tr>     
            <td><?php echo $row["age"]; ?></td>              
            <td><?php echo $row["weight"]; ?></td>              
            <td><?php echo $row["height"]; ?></td>   
            <td><?php echo $row["blood_pressure"]; ?></td>              
                        <td><?php echo $row["processed_date"]; ?></td>  
</td>            
           



                                                      

            </tr>     

            <?php     

                };    

            ?>     

          </tbody>   

        </table>    

     <div class="Items" style="display: inline-block;">    

      <?php  

        $getQuery = "SELECT COUNT(*) FROM patient_details WHERE patient_id='$_SESSION[patient_id]'";     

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

            echo "<a href='attend.php?page=".($page_number-1)."'>  Prev </a>";   

        }                          

        for ($i=1; $i<=$total_pages; $i++) {   

          if ($i == $page_number) {   

              $pageURL .= "<a style=color:white;background-color:black  href='attend.php?page="  

                                                .$i."'>".$i." </a>";   

          }               

          else  {   

              $pageURL .= "<a href='attend.php?page=".$i."'>   

                                                ".$i." </a>";     

          }   

        };     

        echo $pageURL;    

        if($page_number<$total_pages){   

            echo "<a href='attend.php?page=".($page_number+1)."'>  Next </a>";   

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

        window.location.href = 'attend.php?page='+page;   

    }   

  </script>
</center>
<!---case details-->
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

        $getQuery = "SELECT * FROM disease_cases WHERE patient_id='$_SESSION[patient_id]' LIMIT  $initial_page, $limit";     

        $result = mysqli_query ($conn, $getQuery);    

    ?>     

    <div class="container">   

      <br>   

        <div style="background-color:skyblue;color: blue;margin: 10px;">   
        <h1 style="background-color:blue;color: white;margin-top: -80px;" >Patient Case Details</h1>
        <table class="table table-striped table-condensed    

                                          table-bordered">   

          <thead>   

            <tr>      

              <th>Case Name</th>
              <th>Case Description</th>
    <th>Date</th>
<th>Processed Date</th>

            </tr>   

          </thead>   

          <tbody>   

    <?php     

            while ($row = mysqli_fetch_array($result)) {    
                 
            ?>     


            <tr>     
            <td><?php echo $row["case_name"]; ?></td>    
                        <td><?php echo $row["case_description"]; ?></td>              
            <td><?php echo $row["date"]; ?></td>   
                        <td><?php echo $row["processed_date"]; ?></td>  
</td>            
           



                                                      

            </tr>     

            <?php     

                };    

            ?>     

          </tbody>   

        </table>    

     <div class="Items" style="display: inline-block;">    

      <?php  

        $getQuery = "SELECT COUNT(*) FROM  disease_cases WHERE patient_id='$_SESSION[patient_id]'";     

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

            echo "<a href='attend.php?page=".($page_number-1)."'>  Prev </a>";   

        }                          

        for ($i=1; $i<=$total_pages; $i++) {   

          if ($i == $page_number) {   

              $pageURL .= "<a style=color:white;background-color:black  href='attend.php?page="  

                                                .$i."'>".$i." </a>";   

          }               

          else  {   

              $pageURL .= "<a href='attend.php?page=".$i."'>   

                                                ".$i." </a>";     

          }   

        };     

        echo $pageURL;    

        if($page_number<$total_pages){   

            echo "<a href='attend.php?page=".($page_number+1)."'>  Next </a>";   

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

        window.location.href = 'attend.php?page='+page;   

    }   

  </script>
</center>
<!---patient consultation-->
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

        $getQuery = "SELECT * FROM consultations WHERE patient_id='$_SESSION[patient_id]' LIMIT  $initial_page, $limit";     

        $result = mysqli_query ($conn, $getQuery);    

    ?>     

    <div class="container">   

      <br>   

        <div style="background-color:skyblue;color: blue;margin: 10px;">   
        <h1 style="background-color:blue;color: white;margin-top: -80px;" >Patient Consultations</h1>
        <table class="table table-striped table-condensed    

                                          table-bordered">   

          <thead>   

            <tr>      

              <th>Diagnosis</th>
              <th>Treatment</th>
  <th>Patient Weight(KG)</th>
    <th>Patient Height(CM)</th>
  <th>Blood Pressure</th>
  <th>Consultation Date</th>
<th>Processed Date</th>

            </tr>   

          </thead>   

          <tbody>   

    <?php     

            while ($row = mysqli_fetch_array($result)) {    
                 
            ?>     


            <tr>     
            <td><?php echo $row["diagnosis"]; ?></td>    
                        <td><?php echo $row["treatment"]; ?></td>              
            <td><?php echo $row["weight"]; ?></td>              
            <td><?php echo $row["height"]; ?></td>   
            <td><?php echo $row["blood_pressure"]; ?></td>  
                        <td><?php echo $row["consultation_date"]; ?></td>              
            
                        <td><?php echo $row["processed_date"]; ?></td>  
</td>            
           



                                                      

            </tr>     

            <?php     

                };    

            ?>     

          </tbody>   

        </table>    

     <div class="Items" style="display: inline-block;">    

      <?php  

        $getQuery = "SELECT COUNT(*) FROM consultations WHERE patient_id='$_SESSION[patient_id]'";     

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

            echo "<a href='attend.php?page=".($page_number-1)."'>  Prev </a>";   

        }                          

        for ($i=1; $i<=$total_pages; $i++) {   

          if ($i == $page_number) {   

              $pageURL .= "<a style=color:white;background-color:black  href='attend.php?page="  

                                                .$i."'>".$i." </a>";   

          }               

          else  {   

              $pageURL .= "<a href='attend.php?page=".$i."'>   

                                                ".$i." </a>";     

          }   

        };     

        echo $pageURL;    

        if($page_number<$total_pages){   

            echo "<a href='attend.php?page=".($page_number+1)."'>  Next </a>";   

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

        window.location.href = 'attend.php?page='+page;   

    }   

  </script>
</center>
<!---patient consultation-->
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

        $getQuery = "SELECT * FROM medicines WHERE patient_id='$_SESSION[patient_id]' LIMIT  $initial_page, $limit";     

        $result = mysqli_query ($conn, $getQuery);    

    ?>     

    <div class="container">   

      <br>   

        <div style="background-color:skyblue;color: blue;margin: 10px;">   
        <h1 style="background-color:blue;color: white;margin-top: -80px;" >Patient medicines</h1>
        <table class="table table-striped table-condensed    

                                          table-bordered">   

          <thead>   

            <tr>      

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
            <td><?php echo $row["medicine_name"]; ?></td>    
                        <td><?php echo $row["purpose"]; ?></td>              
            <td><?php echo $row["dosage"]; ?></td>              
            <td><?php echo $row["date"]; ?></td>   
                        <td><?php echo $row["processed_date"]; ?></td>  
</td>            
           



                                                      

            </tr>     

            <?php     

                };    

            ?>     

          </tbody>   

        </table>    

     <div class="Items" style="display: inline-block;">    

      <?php  

        $getQuery = "SELECT COUNT(*) FROM medicines WHERE patient_id='$_SESSION[patient_id]'";     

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

            echo "<a href='attend.php?page=".($page_number-1)."'>  Prev </a>";   

        }                          

        for ($i=1; $i<=$total_pages; $i++) {   

          if ($i == $page_number) {   

              $pageURL .= "<a style=color:white;background-color:black  href='attend.php?page="  

                                                .$i."'>".$i." </a>";   

          }               

          else  {   

              $pageURL .= "<a href='attend.php?page=".$i."'>   

                                                ".$i." </a>";     

          }   

        };     

        echo $pageURL;    

        if($page_number<$total_pages){   

            echo "<a href='attend.php?page=".($page_number+1)."'>  Next </a>";   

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

        window.location.href = 'attend.php?page='+page;   

    }   

  </script>
</center>

<!---medicine prescription-->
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

        $getQuery = "SELECT * FROM prescriptions WHERE patient_id='$_SESSION[patient_id]' LIMIT  $initial_page, $limit";     

        $result = mysqli_query ($conn, $getQuery);    

    ?>     

    <div class="container">   

      <br>   

        <div style="background-color:skyblue;color: blue;margin: 10px;">   
        <h1 style="background-color:blue;color: white;margin-top: -80px;" >Patient medicine prescriptions</h1>
        <table class="table table-striped table-condensed    

                                          table-bordered">   

          <thead>   

            <tr>      

              <th>Duration(Days)</th>
              <th>Total Tablets/Capsules</th>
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
            <td><?php echo $row["duration"]; ?></td>    
                        <td><?php echo $row["total"]; ?></td>              
            <td><?php echo $row["instructions"]; ?></td>              
            <td><?php echo $row["date"]; ?></td>   
                        <td><?php echo $row["processed_date"]; ?></td>  
</td>            
           



                                                      

            </tr>     

            <?php     

                };    

            ?>     

          </tbody>   

        </table>    

     <div class="Items" style="display: inline-block;">    

      <?php  

        $getQuery = "SELECT COUNT(*) FROM  prescriptions WHERE patient_id='$_SESSION[patient_id]'";     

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

            echo "<a href='attend.php?page=".($page_number-1)."'>  Prev </a>";   

        }                          

        for ($i=1; $i<=$total_pages; $i++) {   

          if ($i == $page_number) {   

              $pageURL .= "<a style=color:white;background-color:black  href='attend.php?page="  

                                                .$i."'>".$i." </a>";   

          }               

          else  {   

              $pageURL .= "<a href='attend.php?page=".$i."'>   

                                                ".$i." </a>";     

          }   

        };     

        echo $pageURL;    

        if($page_number<$total_pages){   

            echo "<a href='attend.php?page=".($page_number+1)."'>  Next </a>";   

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

        window.location.href = 'attend.php?page='+page;   

    }   

  </script>
</center>
<!---patient appointment-->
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

        $getQuery = "SELECT * FROM schedules WHERE patient_id='$_SESSION[patient_id]'  LIMIT  $initial_page, $limit";     

        $result = mysqli_query ($conn, $getQuery);    

    ?>     

    <div class="container">   

      <br>   

        <div style="background-color:skyblue;color: blue;margin: 10px;">   
        <h1 style="background-color:blue;color: white;margin-top: -80px;" >Patient Next appointment</h1>
        <table class="table table-striped table-condensed    

                                          table-bordered">   

          <thead>   

            <tr>      

              <th>Doctor Contact</th>
              <th>Scheduled Day</th>
  <th>Scheduled Time</th>
    <th>Room Number</th>
<th>Processed Date</th>

            </tr>   

          </thead>   

          <tbody>   

    <?php     

            while ($row = mysqli_fetch_array($result)) {    
                 
            ?>     


            <tr>     
            <td><?php echo $row["doctor_contact"]; ?></td>    
                        <td><?php echo $row["scheduled_date"]; ?></td>              
            <td><?php echo $row["scheduled_time"]; ?></td>              
            <td><?php echo $row["room_number"]; ?></td>   
                        <td><?php echo $row["processed_date"]; ?></td>  
</td>            
           



                                                      

            </tr>     

            <?php     

                };    

            ?>     

          </tbody>   

        </table>    

     <div class="Items" style="display: inline-block;">    

      <?php  

        $getQuery = "SELECT COUNT(*) FROM  schedules WHERE patient_id='$_SESSION[patient_id]'";     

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

            echo "<a href='attend.php?page=".($page_number-1)."'>  Prev </a>";   

        }                          

        for ($i=1; $i<=$total_pages; $i++) {   

          if ($i == $page_number) {   

              $pageURL .= "<a style=color:white;background-color:black  href='attend.php?page="  

                                                .$i."'>".$i." </a>";   

          }               

          else  {   

              $pageURL .= "<a href='attend.php?page=".$i."'>   

                                                ".$i." </a>";     

          }   

        };     

        echo $pageURL;    

        if($page_number<$total_pages){   

            echo "<a href='attend.php?page=".($page_number+1)."'>  Next </a>";   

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

        window.location.href = 'attend.php?page='+page;   

    }   

  </script>
</center>
<!--patient bills-->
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

        $getQuery = "SELECT * FROM bills WHERE patient_id='$_SESSION[patient_id]' LIMIT  $initial_page, $limit";     

        $result = mysqli_query ($conn, $getQuery);    

    ?>     

    <div class="container">   

      <br>   

        <div style="background-color:skyblue;color: blue;margin: 10px;">   
        <h1 style="background-color:blue;color: white;margin-top: -80px;" >Bill Details</h1>
        <table class="table table-striped table-condensed    

                                          table-bordered">   

          <thead>   

            <tr>      

              <th>Amount</th>
  <th>Service Being Charged</th>
<th>Processed Date</th>

            </tr>   

          </thead>   

          <tbody>   

    <?php     

            while ($row = mysqli_fetch_array($result)) {    
                 




            ?>     


            <tr>     
            <td><?php echo $row["amount"]; ?></td>              
            <td><?php echo $row["type_of_service"]; ?></td>              
                        <td><?php echo $row["processed_date"]; ?></td>  
</td>            
           



                                                      

            </tr>     

            <?php     

                };    

            ?>     

          </tbody>   

        </table>    

     <div class="Items" style="display: inline-block;">    

      <?php  

        $getQuery = "SELECT COUNT(*) FROM bills WHERE patient_id='$_SESSION[patient_id]'";     

        $result = mysqli_query($conn, $getQuery);     

        $row = mysqli_fetch_row($result);     

        $total_rows = $row[0]; 
        if($total_rows==0){
        echo"<h1 style=text-align:center;color:red;background-color:white>No Bill(s) Detail(s) Found</h1><hr><br>";

}

    echo "</br>";            

        // get the required number of pages

        $total_pages = ceil($total_rows / $limit);     

        $pageURL = "";             

        if($page_number>=2){   

            echo "<a href='attend.php?page=".($page_number-1)."'>  Prev </a>";   

        }                          

        for ($i=1; $i<=$total_pages; $i++) {   

          if ($i == $page_number) {   

              $pageURL .= "<a style=color:white;background-color:black  href='attend.php?page="  

                                                .$i."'>".$i." </a>";   

          }               

          else  {   

              $pageURL .= "<a href='attend.php?page=".$i."'>   

                                                ".$i." </a>";     

          }   

        };     

        echo $pageURL;    

        if($page_number<$total_pages){   

            echo "<a href='attend.php?page=".($page_number+1)."'>  Next </a>";   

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

        window.location.href = 'attend.php?page='+page;   

    }   

  </script>
</center>



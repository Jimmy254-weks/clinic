<?php 
session_start();

if($_SESSION['role']!="Receptionist")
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
    <figcaption style="background-color:white;text-align: center;margin-top: -30px"><img src="img/re.jpg" height="70px" width="70px"  ></figcaption><figure style="margin-top:-50px"><?php echo$_SESSION['role'];?><br><?php echo$_SESSION['email'];?></figure>
  </center>


  <p><a href="receptiondashboard.php">Dashboard</a></p>
              <p><a  href="reception.php">Home</a></p>
  <p><a href="viewdoctors.php">Doctors </a></p>
  <p><a href="viewpatients.php">Patients </a></p>
  <p><a href="viewappointments.php">Appointments</a></p>
    <p><a href="viewqueue.php">Queue</a></p>
  <p><a href="vistors.php">Visit Records</a></p>
  </div>


<div id="main">
 <div class="header"><button class="openbtn"  onclick ="openNav()" onmouseover="closeNav()">&#9776;</button> 
  <center> <img src="img/d.jpg" height="100px" width="100px"></center> 
<h1 style="margin-top:-40px;text-align: center;"><?php
echo$config_pannel1;
?></h1>
</div>
<div class="navbar">
  
<ol>
            
            <li><a href="receptionnotice.php" class="notification">
  <span>Notifications</span>
  <span class="badge"><?php echo$_SESSION['h'];?></span>
</a></li>
                          <li><a id="active" href="receptionmessage.php">Messages</a></li>
<li><a  href="receptionprofile.php">My Details</a></li> 
 <li><a  href="changereceptionpassword.php">Change Password</a></li>
 <li><a   href="logout.php">Logout</a></li>
</ol>
</div>
<div class="article" style="margin-top:-11px">  
    
<?php
  require("processattend.php");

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

        $getQuery = "SELECT * FROM patients LIMIT $initial_page, $limit";     

        $result = mysqli_query ($conn, $getQuery);    

    ?>     

    <div class="container">  

      <div style="background-color:skyblue;color: blue;margin: 10px;">   

        <h1 style="color:white;background-color: blue;">Select a user from the list below to attend to</h1>    

    <?php     

            while ($row = mysqli_fetch_array($result)) {    
                  // Table head
              $_SESSION['id']=$row['email'];
                            $_SESSION['fn']=$row['firstname'];
              $_SESSION['ln']=$row['lastname'];
                            $_SESSION['pat']=$row['patient_id'];



            ?>   
          <table>
              <tr>
                <th>First Name</th>                
                <th>Last Name</th>
                <th>Email</th>
                <th>Attend to patient</th>
              </tr>
              <tr>
                <td><?php echo$row['firstname']?></td>
                                <td><?php echo$row['lastname']?></td>

                <td><?php echo$row['email']?></td>
                                <td><?php require("patientmodal.html")?></td>

              </tr>
            </table>
                                     
                        

 



    

            <?php     

                };    

            ?>     

            

     <div class="Items" style="display: inline-block;">    

      <?php  

        $getQuery = "SELECT COUNT(*) FROM patients";     

        $result = mysqli_query($conn, $getQuery);     

        $row = mysqli_fetch_row($result);     

        $total_rows = $row[0]; 
        if($total_rows==0){
        echo"<h1 style=text-align:center;color:red;background-color:white;margin:auto>No Patient(s) Found</h1><hr><br>";

}

    echo "</br>";            

        // get the required number of pages

        $total_pages = ceil($total_rows / $limit);     

        $pageURL = "";             

        if($page_number>=2){   

            echo "<a href='viewpatients.php?page=".($page_number-1)."'>  Prev </a>";   

        }                          

        for ($i=1; $i<=$total_pages; $i++) {   

          if ($i == $page_number) {   

              $pageURL .= "<a style=color:white;background-color:black  href='viewpatients.php?page="  

                                                .$i."'>".$i." </a>";   

          }               

          else  {   

              $pageURL .= "<a href='viewpatients.php?page=".$i."'>   

                                                ".$i." </a>";     

          }   

        };     

        echo $pageURL;    

        if($page_number<$total_pages){   

            echo "<a href='viewpatients.php?page=".($page_number+1)."'>  Next </a>";   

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

        window.location.href = 'viewpatients.php?page='+page;   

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

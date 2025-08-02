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
require("processmessage.php");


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
  <a style="text-decoration:none" href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
  <center><p style="background-color:black;color: white;font-size:20px;margin-top:-20px">
  <img src="img/re.jpg" height="70px" width="70px" style="border-radius: 100px;margin-top: -30px;"><?php echo$_SESSION['role'];?><br><?php echo$_SESSION['email'];?></p></center>


  <p><a href="receptiondashboard.php">Dashboard</a></p>
              <p><a href="reception.php">Home</a></p>
  <p><a href="viewdoctors.php">Doctors </a></p>
  <p><a href="viewpatients.php">Patients </a></p>
  <p><a href="viewappointments.php">Appointments</a></p>
    <p><a href="viewqueue.php">Queue</a></p>
  <p><a href="vistors.php">Visit Records</a></p>
  </div>


<div id="main">
 <div class="header"><center>
  <img src="img/d.jpg" height="100px" width="100px" style="border-radius: 100px;margin-top: -30px;"></center>
  <button class="openbtn"  onclick="openNav()">&#9776;</button> 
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
 <li style="float: right;margin-top:10px"><a   href="logout.php">Logout</a></li>
</ol>
</div>
<div class="article" style="margin-top:-11px">  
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

        $getQuery = "SELECT messages.sender,messages.message,reply.reply,reply.reply_date FROM messages,reply WHERE messages.sender='$_SESSION[email]' AND messages.message_id=reply.message_id LIMIT $initial_page, $limit";     

        $result = mysqli_query ($conn, $getQuery);    

    ?>     

    <div class="container">   

      <br>   

      <div>   

        <h1>Reply Messages</h1>    

        <table class="table table-striped table-condensed    

                                          table-bordered">   

          <thead>   

            <tr>      

              <th>Reply</th>
  <th>To</th>
 <th>Reply Date</th>
 


            </tr>   

          </thead>   

          <tbody>   

    <?php     

            while ($row = mysqli_fetch_array($result)) {    
                  // Table head

            ?>     


            <tr>     
            <td><?php echo $row["message"]; ?></td>   
            <td><?php echo $row["reply"]; ?></td>              
            <td><?php echo $row["reply_date"]; ?></td>              

                                                      

            </tr>     

            <?php     

                };    

            ?>     

          </tbody>   

        </table>    

     <div class="Items" style="display: inline-block;">    

      <?php  

        $getQuery = "SELECT COUNT(*), messages.sender,reply.reply,reply.reply_date FROM messages,reply WHERE messages.sender='$_SESSION[email]' AND messages.message_id=reply.message_id";     

        $result = mysqli_query($conn, $getQuery);     

        $row = mysqli_fetch_row($result);     

        $total_rows = $row[0]; 
        if($total_rows==0){
        echo"<h1 style=text-align:center;color:red;background-color:white>No Reply Message(s) Found</h1><hr><br>";

}

    echo "</br>";            

        // get the required number of pages

        $total_pages = ceil($total_rows / $limit);     

        $pageURL = "";             

        if($page_number>=2){   

            echo "<a href='welcom.php?page=".($page_number-1)."'>  Prev </a>";   

        }                          

        for ($i=1; $i<=$total_pages; $i++) {   

          if ($i == $page_number) {   

              $pageURL .= "<a style=color:white;background-color:black  href='welcom.php?page="  

                                                .$i."'>".$i." </a>";   

          }               

          else  {   

              $pageURL .= "<a href='welcom.php?page=".$i."'>   

                                                ".$i." </a>";     

          }   

        };     

        echo $pageURL;    

        if($page_number<$total_pages){   

            echo "<a href='welcom.php?page=".($page_number+1)."'>  Next </a>";   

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

        window.location.href = 'welcom.php?page='+page;   

    }   

  </script>
</div>

  <div class="footer">
  <h1 style="color:white">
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

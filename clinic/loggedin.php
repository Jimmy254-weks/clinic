<html>   

  <head>   

    <title></title>   
    <link rel="stylesheet" type="text/css" href="sidebar.css">  

  </head> 

  <body>   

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

        $limit = 2;    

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

        $getQuery = "SELECT * FROM loggedin LIMIT $initial_page, $limit";     

        $result = mysqli_query ($conn, $getQuery);    

    ?>     

    <div class="container">   

      <br>   

      <div>   

        <h1>loggedin users</h1>    

        <table class="table table-striped table-condensed    

                                          table-bordered">   

          <thead>   

            <tr>      

              <th>Email</th>
  <th>Role</th>
 <th>Loggedin Date and Time</th>
 <th>Delete</th>
 <th>Lock</th>


            </tr>   

          </thead>   

          <tbody>   

    <?php     

            while ($row = mysqli_fetch_array($result)) {    
                  // Table head

            ?>     
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

$email=$_POST['email']; 
$role=$_POST['role']; 

if($role=="Adminstrator"){
  echo "<script>alert('The Adminstrator account cannot be deleted please try again later')</script>";
            echo "<script>window.location = 'adminhome.php'</script>"; 
            exit();
}
$q="DELETE FROM loggedin WHERE email='$email'";
$result=mysqli_query($conn,$q);
if ($result==1) {
  echo "<script>alert('Record deleted successfully')</script>";
            echo "<script>window.location = 'view.php'</script>"; 


}
}
?>

            <tr>     
            <td><?php echo $row["email"]; ?></td>   
            <td><?php echo $row["role"]; ?></td>     
            <td><?php echo $row["login_date"]; ?></td>         
            <td> <form method="post" action="view.php">
                            <input type="hidden" name="role" value="<?php echo$row['role'];?>">

              <input type="hidden" name="email" value="<?php echo$row['email'];?>">
              <input style="padding:5px;border:0;border-radius:5px" type="submit" value="Delete">
            </form>  </td>     
            <td><form method="post" action="lock.php">
                            <input type="hidden" name="email" value="<?php echo$row['email'];?>">

              <input type="hidden" name="role" value="<?php echo$row['role'];?>">
              <input style="padding:5px;border:0;border-radius:5px" type="submit" value="Deactivate">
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

        $getQuery = "SELECT COUNT(*) FROM loggedin";     

        $result = mysqli_query($conn, $getQuery);     

        $row = mysqli_fetch_row($result);     

        $total_rows = $row[0]; 
        if($total_rows==0){
        echo"<h1 style=text-align:center;color:red;background-color:white>No record found</h1><hr><br>";

}

    echo "</br>";            

        // get the required number of pages

        $total_pages = ceil($total_rows / $limit);     

        $pageURL = "";             

        if($page_number>=2){   

            echo "<a href='view.php?page=".($page_number-1)."'>  Prev </a>";   

        }                          

        for ($i=1; $i<=$total_pages; $i++) {   

          if ($i == $page_number) {   

              $pageURL .= "<a style=color:white;background-color:black  href='view.php?page="  

                                                .$i."'>".$i." </a>";   

          }               

          else  {   

              $pageURL .= "<a href='view.php?page=".$i."'>   

                                                ".$i." </a>";     

          }   

        };     

        echo $pageURL;    

        if($page_number<$total_pages){   

            echo "<a href='view.php?page=".($page_number+1)."'>  Next </a>";   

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

        window.location.href = 'view.php?page='+page;   

    }   

  </script>  

  </body>   

</html>  
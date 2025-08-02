         <style>
.container{
    padding: 16px;
}
#h1{
    color:red;
    font-size: 25px;
    text-align: justify;
    margin-left: 0px;
}
#id2{
    background-color:skyblue;
    border: 2px solid white;
}
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
       height: 50vh;
        overflow: auto;
        padding-top: 60px;
        width: 65%;
        margin:28px;
        margin-top: 235px;
        margin-right: 50px;
        margin-left: 32%;

    }
   
    /*style the model content box*/
    .modal-content {
        margin: 5% auto 15% auto;
        border: 1px solid #888;
    }
   
    /*style the close button*/
    .close {
        position: absolute;
        right: 25px;
        top: 0;
        color: #000;
        font-size: 35px;
        font-weight: bold;
    }
     
    .close:hover,
    .close:focus {
        color: red;
        cursor: pointer;
    }
   
    /* add zoom animation*/
    .animate {
        -webkit-animation: animatezoom 0.6s;
        animation: animatezoom 0.6s
    }
     
    @-webkit-keyframes animatezoom {
        from {
            -webkit-transform: scale(0)
        }
        to {
            -webkit-transform: scale(1)
        }
    }
     
    @keyframes animatezoom {
        from {
            transform: scale(0)
        }
        to {
            transform: scale(1)
        }
    }
  
#butt{
    background-color: blue;
    color: white;
    border: 0;
    border-radius: 2px;
    font-size: 20px;
}

</style>
 
<body>

  
    <button id="button" onclick="document.getElementById('id2').style.display='block'" style="width:auto;">View Lab Results</button>
 
    <div id="id2" class="modal">
 
            <div>
                <span onclick="document.getElementById('id2').style.display='none'" class="close" title="Close Modal">&times;</span>
            <div class="container">
<h1>Patient Laboratory Information</h1>

   <!---patient lab details-->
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

        $getQuery = "SELECT * FROM patients_labdetails WHERE patient_id='$_SESSION[patient_id]' LIMIT  $initial_page, $limit";     

        $result = mysqli_query ($conn, $getQuery);    

    ?>     

    <div class="container">   

      <br>   

        <div style="background-color:skyblue;color: blue;margin: 10px;">   
        <h1 style="background-color:blue;color: white;" >Lab Results</h1>
        <table class="table table-striped table-condensed    

                                          table-bordered">   

          <thead>   

            <tr>      

              <th>Test Name</th>
  <th>Results</th>
<th>Processed Date</th>

            </tr>   

          </thead>   

          <tbody>   

    <?php     

            while ($row = mysqli_fetch_array($result)) {    
                 




            ?>     


            <tr>     
            <td><?php echo $row["test_name"]; ?></td>              
            <td><?php echo $row["results"]; ?></td>              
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

        $getQuery = "SELECT COUNT(*) FROM patients_labdetails WHERE patient_id='$_SESSION[patient_id]'";     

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
<!---patient payment details-->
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

                
 
                
            </div>
        
    </div>
</div>
 
    <script>
        var modal = document.getElementById('id2');
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

         
    </body>
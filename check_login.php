<?php
 $query = "SELECT role FROM loggedin WHERE email=? ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 's', $_SESSION['email']);
                                    // execute query
                                    mysqli_stmt_execute($q);
                                   $result = mysqli_stmt_get_result($q);
                                   $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                                   if ((mysqli_num_rows($result)>0))
                                    {
                                       
                                    }
                                    else{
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
    
          <p>Your are not authorized to view this page please try again later</p>
        <br>
        </div>";
            
        
                                       
                                      header("refresh:3;url=logout.php"); 
                                        
                                    }



         ?>
 <?php
 $query = "SELECT locked_id FROM locked WHERE email=? AND role=? ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 'ss', $_SESSION['email'],$_SESSION['role']);
                                    // execute query
                                    mysqli_stmt_execute($q);
                                   $result = mysqli_stmt_get_result($q);
                                   $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                                   if ((mysqli_num_rows($result)>0))
                                    {
                                      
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
    
          <p>Your account has been deactivated please contact system adminstrator for more information</p>
        <br>
        </div>";
            
        
                                       
                                      header("refresh:3;url=contactadmin.php"); 
                                        


                                    }
                                    else{


                                        
                                    }


         ?> 
           <?php  

        $getQuery = "SELECT COUNT(*) FROM messages WHERE  status='Pending' AND receiver='$_SESSION[email]'";     

        $result = mysqli_query($conn, $getQuery);     

        $row = mysqli_fetch_row($result);     

        $total_rows = $row[0];

        if($total_rows==0){
          $_SESSION['h']=0; 

}
else{
          $_SESSION['h']=$total_rows;

}
?>
   
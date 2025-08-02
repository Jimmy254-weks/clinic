<?php
    
         $errors = array(); // Initialize an error array.
         $success = array();
             if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                                                $_SESSION['em'];
                                        $_SESSION['email'];
                               //validate patient message
                           $message=$_POST['message'];
                           if (!empty($_POST['message'])) {
                               $message = mysqli_real_escape_string($conn, $_POST['message']);
                               } else {
                               $message = FALSE;
                              $errors[]=' You forgot to enter your message.';
                              
                               }
                               if (empty($errors)) {
                               $q="INSERT INTO reply(message_id,reply,reply_date)VALUES('$_SESSION[id]','$message',NOW())";
                               $result=mysqli_query($conn,$q);
                               if($result==1){
                                                               
                           }
                                   $query = "UPDATE messages SET status='OK' WHERE message_id=? ";
                                    $q = mysqli_stmt_init($conn);
                                    mysqli_stmt_prepare($q, $query);
                                    mysqli_stmt_bind_param($q, 's', $_SESSION['id']);
                                    mysqli_stmt_execute($q);
                                    if (mysqli_stmt_affected_rows($q) == 1) {
                                                                 unset($_SESSION['id']);

  
                               }
                               $q="INSERT INTO messages(sender,receiver,message,status,post_date)VALUES('$_SESSION[email]','$_SESSION[em]','$message','Pending',NOW())";
                               $result=mysqli_query($conn,$q);
                               if($result==1){
                                 unset($_SESSION['em']);

                               
if($_SESSION['role']=="Patient"){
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
    
<p>Message send successfully</p>

        <br>
        </div>";
                                header("refresh:3;url=home.php"); 
                                    }
                                    elseif($_SESSION['role']=="Adminstrator"){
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
    
<p>Message send successfully</p>

        <br>
        </div>";
                                header("refresh:3;url=adminhome.php"); 
                                    }
elseif($_SESSION['role']=="Clerk"){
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
    
<p>Message send successfully</p>

        <br>
        </div>";
                                header("refresh:3;url=clerk.php");
                                    }
                                    elseif($_SESSION['role']=="Doctor"){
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
    
<p>Message send successfully</p>

        <br>
        </div>";
                                header("refresh:3;url=doctor.php");
                                    }
                                    elseif($_SESSION['role']=="Lab Technician"){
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
    
<p>Message send successfully</p>

        <br>
        </div>";
                                header("refresh:3;url=labtech.php");
                                    }
                                    elseif($_SESSION['role']=="Phamacist"){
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
    
<p>Message send successfully</p>

        <br>
        </div>";
                                header("refresh:3;url=phamacist.php"); 
                                    }
                                    elseif($_SESSION['role']=="Receptionist"){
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
    
<p>Message send successfully</p>

        <br>
        </div>";
                                header("refresh:3;url=reception.php");
                                    } 
                               }
                               }
                               else{
                                header("refresh:3;url=attend.php");
                               }

                           }
                      
                       ?>
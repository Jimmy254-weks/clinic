 <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email=$_SESSION['email'];
              $role=$_SESSION['role'];
              //validate old password
               $oldpassword=$_POST['passwd1'];
                    if (!empty($_POST['passwd1'])) {
                        $oldpassword= mysqli_real_escape_string($conn, $_POST['passwd1']);
                        } else {
                        $oldpassword= FALSE;
                       $errors[]=' You forgot to enter your old password.';
                       
                        } 
                   
                     //validate new password
                     $new_password=$_POST['passwd2'];
                    if (!empty($_POST['passwd2'])) {
                        $new_password= mysqli_real_escape_string($conn, $_POST['passwd2']);
                        } else {
                        $new_password= FALSE;
                       $errors[]=' You forgot to enter your new password.';
                       
                        } 
                        //verify password
                        $verify_password =$_POST['passwd3'];
                        if (!empty($_POST['passwd3'])) {
                            $verify_password= mysqli_real_escape_string($conn, $_POST['passwd3']);
                            } else {
                                $verify_password = FALSE;
                           $errors[]=' You forgot to enter your new password again.';
                            } 
                            //check if two passwords are  the same
                            if ($new_password==$verify_password) {
                              
                            }
                            else{
                           $errors[]='Your two password do not match';
                            }
                            if ($new_password==$oldpassword) {
                            $errors[]='You did not enter new password';
                            }
                            if (empty($errors)) {
                           if ($role=='Adminstrator') {
                                    $query = "SELECT adminid FROM adminstrator WHERE email=? ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 's',$email);
                                    // execute query
                                    mysqli_stmt_execute($q);
                                   $result = mysqli_stmt_get_result($q);
                                   $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                                   if ((mysqli_num_rows($result) == 1))
                                    { 
        
                                    $hashed_passcode = password_hash($new_password, PASSWORD_DEFAULT);
                                    // Make the query:
                                    $query = "UPDATE adminstrator SET password=? WHERE email=? ";
                                    $q = mysqli_stmt_init($conn);
                                    mysqli_stmt_prepare($q, $query);
                                    
                                    mysqli_stmt_bind_param($q, 'ss', $hashed_passcode, $email);
                                   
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
    
<p>Thank you $_SESSION[email] for changinging your password</p>
<p>You can now login using your new password</p>
        <br>
        </div>";
            
        
                                       
                                     header("refresh:3;url=logout.php"); 
                                       
                                }
                            } else { // If it did not run OK.
                              $errors[]='Please confirm your Email/Password and try again';
                               header("refresh:3;url=mypassword.php");
                                
                           
                            mysqli_close($conn); // Close the database connection.
                         
                            }
                        }
}
 if (empty($errors)) {
 if ($role=='Patient') {
                                    $query = "SELECT patient_id FROM patients WHERE email=?  ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 's',$email);
                                    // execute query
                                    mysqli_stmt_execute($q);
                                   $result = mysqli_stmt_get_result($q);
                                   $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                                   if ((mysqli_num_rows($result) == 1))
                                    { 
        
                                    $hashed_passcode = password_hash($new_password, PASSWORD_DEFAULT);
                                    // Make the query:
                                    $query = "UPDATE patients SET password=? WHERE email=? ";
                                    $q = mysqli_stmt_init($conn);
                                    mysqli_stmt_prepare($q, $query);
                                    
                                    mysqli_stmt_bind_param($q, 'ss', $hashed_passcode, $email);
                                   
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
    
<p>Thank you $_SESSION[email] for changinging your password</p>
<p>You can now login using your new password</p>
        <br>
        </div>";
            
        
                                       
                                     header("refresh:3;url=logout.php"); 
                                   
                                       
                                }
                            } else { // If it did not run OK.
                              $errors[]='Please confirm your Email/Password and try again';
                               header("refresh:3;url=mypassword.php");
                                
                           
                            mysqli_close($conn); // Close the database connection.
                         
                            }
}
}
 if (empty($errors)) {
if ($role=='Doctor') {
                                    $query = "SELECT doctor_id FROM doctors WHERE email=?  ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 's',$email);
                                    // execute query
                                    mysqli_stmt_execute($q);
                                   $result = mysqli_stmt_get_result($q);
                                   $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                                   if ((mysqli_num_rows($result) == 1))
                                    { 
        
                                    $hashed_passcode = password_hash($new_password, PASSWORD_DEFAULT);
                                    // Make the query:
                                    $query = "UPDATE doctors SET password=? WHERE email=? ";
                                    $q = mysqli_stmt_init($conn);
                                    mysqli_stmt_prepare($q, $query);
                                    
                                    mysqli_stmt_bind_param($q, 'ss', $hashed_passcode, $email);
                                   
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
    
<p>Thank you $_SESSION[email] for changinging your password</p>
<p>You can now login using your new password</p>
        <br>
        </div>";
            
        
                                       
                                     header("refresh:3;url=logout.php"); 
                                   
                                       
                                }
                            } else { // If it did not run OK.
                              $errors[]='Please confirm your Email/Password and try again';
                               header("refresh:3;url=mypassword.php");                                     
                           
                            mysqli_close($conn); // Close the database connection.
                         
                            }
}
}
 if (empty($errors)) {
if ($role=='Phamacist') {
                                    $query = "SELECT pharmacy_id FROM pharmacists WHERE email=? ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 's',$email);
                                    // execute query
                                    mysqli_stmt_execute($q);
                                   $result = mysqli_stmt_get_result($q);
                                   $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                                   if ((mysqli_num_rows($result) == 1))
                                    { 
        
                                    $hashed_passcode = password_hash($new_password, PASSWORD_DEFAULT);
                                    // Make the query:
                                    $query = "UPDATE pharmacists SET password=? WHERE email=? ";
                                    $q = mysqli_stmt_init($conn);
                                    mysqli_stmt_prepare($q, $query);
                                    
                                    mysqli_stmt_bind_param($q, 'ss', $hashed_passcode, $email);
                                   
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
    
<p>Thank you $_SESSION[email] for changinging your password</p>
<p>You can now login using your new password</p>
        <br>
        </div>";
            
        
                                       
                                     header("refresh:3;url=logout.php"); 
                                   
                                       
                                }
                            } else { // If it did not run OK.
                              $errors[]='Please confirm your Email/Password and try again';
                               header("refresh:3;url=mypassword.php");
                                
                           
                            mysqli_close($conn); // Close the database connection.
                         
                            }
}
}
 if (empty($errors)) {
if ($role=='Receptionist') {
                                    $query = "SELECT reception_id FROM receptionists WHERE email=?  ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 's',$email);
                                    // execute query
                                    mysqli_stmt_execute($q);
                                   $result = mysqli_stmt_get_result($q);
                                   $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                                   if ((mysqli_num_rows($result) == 1))
                                    { 
        
                                    $hashed_passcode = password_hash($new_password, PASSWORD_DEFAULT);
                                    // Make the query:
                                    $query = "UPDATE receptionists SET password=? WHERE email=? ";
                                    $q = mysqli_stmt_init($conn);
                                    mysqli_stmt_prepare($q, $query);
                                    
                                    mysqli_stmt_bind_param($q, 'ss', $hashed_passcode, $email);
                                   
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
    
<p>Thank you $_SESSION[email] for changinging your password</p>
<p>You can now login using your new password</p>
        <br>
        </div>";
            
        
                                       
                                     header("refresh:3;url=logout.php"); 
                                   
                                }
                            } else { // If it did not run OK.
                             $errors[]='Please confirm your Email/Password and try again';
                               header("refresh:3;url=mypassword.php");
                                
                           
                            mysqli_close($conn); // Close the database connection.
                         
                            }
}
}
 if (empty($errors)) {
if ($role=='Lab Technician') {
                                    $query = "SELECT technician_id FROM labtechnicians WHERE email=?  ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 's',$email);
                                    // execute query
                                    mysqli_stmt_execute($q);
                                   $result = mysqli_stmt_get_result($q);
                                   $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                                   if ((mysqli_num_rows($result) == 1))
                                    { 
        
                                    $hashed_passcode = password_hash($new_password, PASSWORD_DEFAULT);
                                    // Make the query:
                                    $query = "UPDATE labtechnicians SET password=? WHERE email=? ";
                                    $q = mysqli_stmt_init($conn);
                                    mysqli_stmt_prepare($q, $query);
                                    
                                    mysqli_stmt_bind_param($q, 'ss', $hashed_passcode, $email);
                                   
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
    
<p>Thank you $_SESSION[email] for changinging your password</p>
<p>You can now login using your new password</p>
        <br>
        </div>";
            
        
                                       
                                     header("refresh:3;url=logout.php"); 
                                   
                                       
                                }
                            } else { // If it did not run OK.
                              $errors[]='Please confirm your Email/Password and try again';
                               header("refresh:3;url=mypassword.php");
                                
                           
                            mysqli_close($conn); // Close the database connection.
                         
                            }
}
}
 if (empty($errors)) {
if ($role=='Clerk') {
                                    $query = "SELECT clerk_id FROM clerks WHERE email=?  ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 's',$email);
                                    // execute query
                                    mysqli_stmt_execute($q);
                                   $result = mysqli_stmt_get_result($q);
                                   $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                                   if ((mysqli_num_rows($result) == 1))
                                    { 
        
                                    $hashed_passcode = password_hash($new_password, PASSWORD_DEFAULT);
                                    // Make the query:
                                    $query = "UPDATE clerks SET password=? WHERE email=? ";
                                    $q = mysqli_stmt_init($conn);
                                    mysqli_stmt_prepare($q, $query);
                                    
                                    mysqli_stmt_bind_param($q, 'ss', $hashed_passcode, $email);
                                   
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
    
<p>Thank you $_SESSION[email] for changinging your password</p>
<p>You can now login using your new password</p>
        <br>
        </div>";
            
        
                                       
                                     header("refresh:3;url=logout.php"); 
                                   
                                       
                                }
                            } else { // If it did not run OK.
                              $errors[]='Please confirm your Email/Password and try again';
                               header("refresh:3;url=mypassword.php");
                                
                           
                            mysqli_close($conn); // Close the database connection.
                         
                            }
}

                              
                            } 
                        }
                        
                        
                        
                            
                        
                        ?>
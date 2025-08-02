 <?php
     $errors = array(); // Initialize an error array.
        $success = array();
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
                         //validate email
                         $email=$_POST['email'];
                        if (!empty($_POST['email'])) {
                            $email = mysqli_real_escape_string($conn, $_POST['email']);
                            } else {
                            $email = FALSE;
                           $errors[]=' You forgot to enter your email.';
                           
                            }  
                            //validate secret
                                     $secret=$_POST['secret'];
                                     if (!empty($_POST['secret'])) {
                                        $secret = mysqli_real_escape_string($conn, $_POST['secret']);
                                        } else {
                                        $secret = FALSE;
                                       $errors[]=' You forgot to enter your secret.';
                                       
                                        } 
                                        //validate role
                                     $role=$_POST['role'];
                                     if (!empty($_POST['role'])) {
                                        $role = mysqli_real_escape_string($conn, $_POST['role']);
                                        } else {
                                        $role= FALSE;
                                       $errors[]=' You forgot to enter your role.';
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
                             header("refresh:3;url=forgotpassword.php");
                            }
                           if (empty($errors)) {
                           if ($role=='Adminstrator') {
                                    $query = "SELECT adminid FROM adminstrator WHERE email=? AND secret=?";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 'ss', $email,$secret);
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
    
          <p>Password Reset successful</p>
        <br>
        </div>";
            
        
                                       
                                      header("refresh:3;url=index.php"); 
                                       
                                }
                            } else { // If it did not run OK.
                              $errors[]='Please confirm your Email/Secret and try again';
                               header("refresh:3;url=forgotpassword.php");
                                
                           
                            mysqli_close($conn); // Close the database connection.
                         
                            }
                        }
}
 if ($role=='Patient') {
                                    $query = "SELECT patient_id FROM patients WHERE email=? AND secret=? ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 'ss', $email,$secret);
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
    
          <p>Password Reset successful</p>
        <br>
        </div>";
            
        
                                       
                                      header("refresh:3;url=index.php"); 
                                   
                                       
                                }
                            } else { // If it did not run OK.
                              $errors[]='Please confirm your Email/Secret and try again';
                               header("refresh:3;url=forgotpassword.php");
                                
                           
                            mysqli_close($conn); // Close the database connection.
                         
                            }
}
if ($role=='Doctor') {
                                    $query = "SELECT doctor_id FROM doctors WHERE email=? AND secret=? ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 'ss', $email,$secret);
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
    
          <p>Password Reset successful</p>
        <br>
        </div>";
            
        
                                       
                                      header("refresh:3;url=index.php"); 
                                   
                                       
                                }
                            } else { // If it did not run OK.
                              $errors[]='Please confirm your Email/Secret and try again';
                               header("refresh:3;url=forgotpassword.php");                                     
                           
                            mysqli_close($conn); // Close the database connection.
                         
                            }
}
if ($role=='Phamacist') {
                                    $query = "SELECT pharmacy_id FROM pharmacists WHERE email=? AND secret=?";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 'ss', $email,$secret);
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
    
          <p>Password Reset successful</p>
        <br>
        </div>";
            
        
                                       
                                      header("refresh:3;url=index.php"); 
                                   
                                       
                                }
                            } else { // If it did not run OK.
                              $errors[]='Please confirm your Email/Secret and try again';
                               header("refresh:3;url=forgotpassword.php");
                                
                           
                            mysqli_close($conn); // Close the database connection.
                         
                            }
}
if ($role=='Receptionist') {
                                    $query = "SELECT reception_id FROM receptionists WHERE email=? AND secret=? ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 'ss', $email,$secret);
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
    
          <p>Password Reset successful</p>
        <br>
        </div>";
            
        
                                       
                                      header("refresh:3;url=index.php"); 
                                   
                                }
                            } else { // If it did not run OK.
                             $errors[]='Please confirm your Email/Secret and try again';
                               header("refresh:3;url=forgotpassword.php");
                                
                           
                            mysqli_close($conn); // Close the database connection.
                         
                            }
}
if ($role=='Lab Technician') {
                                    $query = "SELECT technician_id FROM labtechnicians WHERE email=? AND secret=? ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 'ss', $email,$secret);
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
    
          <p>Password Reset successful</p>
        <br>
        </div>";
            
        
                                       
                                      header("refresh:3;url=index.php"); 
                                   
                                       
                                }
                            } else { // If it did not run OK.
                              $errors[]='Please confirm your Email/Secret and try again';
                               header("refresh:3;url=forgotpassword.php");
                                
                           
                            mysqli_close($conn); // Close the database connection.
                         
                            }
}
if ($role=='Clerk') {
                                    $query = "SELECT clerk_id FROM clerks WHERE email=? AND secret=? ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 'ss', $email,$secret);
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
    
          <p>Password Reset successful</p>
        <br>
        </div>";
            
        
                                       
                                      header("refresh:3;url=index.php"); 
                                   
                                       
                                }
                            } else { // If it did not run OK.
                              $errors[]='Please confirm your Email/Secret and try again';
                               header("refresh:3;url=forgotpassword.php");
                                
                           
                            mysqli_close($conn); // Close the database connection.
                         
                            }
}

                              
                            } 
                        
                        
                        
                            
                        
                        ?>
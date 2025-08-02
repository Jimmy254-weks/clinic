<?php
require("conn.php");

        $errors = array(); // Initialize an error array.
        $success = array();
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        //validate firstname 
                   $firstname1=$_POST['fname'];
                   if (!empty($_POST['fname'])) {
                       $firstname1= mysqli_real_escape_string($conn, $_POST['fname']);
                       } else {
                       $firstname1 = FALSE;
                      $errors[]=' You forgot to enter  first name.';
                      
                       }
                       //validate lastname 
                       $lastname1=$_POST['lname'];
                      if (!empty($_POST['lname'])) {
                          $lastname1 = mysqli_real_escape_string($conn, $_POST['lname']);
                          } else {
                          $lastname1 = FALSE;
                         $errors[]=' You forgot to enter  last name.';
                         
                          } 
                         //validate email
                         $email=$_POST['email'];
                        if (!empty($_POST['email'])) {
                            $email = mysqli_real_escape_string($conn, $_POST['email']);
                            } else {
                            $email = FALSE;
                           $errors[]=' You forgot to enter your email.';
                           
                            } 
                             //validate password
                             $password1=$_POST['passwd1'];
                            if (!empty($_POST['passwd1'])) {
                                $password1= mysqli_real_escape_string($conn, $_POST['passwd1']);
                                } else {
                                $password1 = FALSE;
                               $errors[]=' You forgot to enter your password.';
                               
                                } 
                                //validate confirm password
                                $password2=$_POST['passwd2'];
                                if (!empty($_POST['passwd2'])) {
                                    $password2= mysqli_real_escape_string($conn, $_POST['passwd2']);
                                    } else {
                                    $password2 = FALSE;
                                   $errors[]=' You forgot to enter your password again.';
                                    } 
                                    //check if two passwords are  the same
                                    if(($_POST['passwd1'])!=($_POST['passwd2'])){
                                        $errors[]=' Your two password did not match.';
        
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
                                
                                     //patient
                                    if($role=="Patient"){

                                      $query =
                "SELECT patient_id,email,password,secret FROM patients WHERE email= ?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "s", $email);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {
            $errors[]='The email already exists please choose another email';
        }
            if (empty($errors)) { // If everything's OK.
            // Register the user in the database...
            // Hash password current 60 characters but can increase
            $hashed_passcode = password_hash($password1, PASSWORD_DEFAULT);
            // Make the query:
            $q = "INSERT INTO patients(firstname,lastname,email, secret,password, registration_date,role)
            VALUES ('$firstname1','$lastname1','$email','$secret', '$hashed_passcode',NOW(),'$role' )";
             $result = mysqli_query ($conn, $q); // Run the query.
             if ($result==1) { // If it runs
                
                $_SESSION['email'] = $email;
                    echo"
        <style>
#success{
    margin:auto;
    color:green;
    text-align:center;
    font-weight:bolder;
    background-color:white;
}


        </style>
        <div id='success'>
    
<p>Account Creation successful</p>
        <br>
        </div>";
       header('Refresh:3; URL=index.php');

    }

                
            } else { // If it did not run OK.
header('Refresh:3; URL=signup.php');
                               
           
            mysqli_close($conn); // Close the database connection.
         
            }
    
        }
           //patient
                                    elseif($role=="Doctor"){

                                      $query =
                "SELECT doctor_id,email,password,secret FROM doctors WHERE email= ?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "s", $email);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {
            $errors[]='The email already exists please choose another email';
        }
            if (empty($errors)) { // If everything's OK.
            // Register the user in the database...
            // Hash password current 60 characters but can increase
            $hashed_passcode = password_hash($password1, PASSWORD_DEFAULT);
            // Make the query:
            $q = "INSERT INTO doctors(firstname,lastname,email, secret,password, registration_date,role)
            VALUES ('$firstname1','$lastname1','$email','$secret', '$hashed_passcode',NOW(),'$role' )";
             $result = mysqli_query ($conn, $q); // Run the query.
             if ($result==1) { // If it runs
                
                $_SESSION['email'] = $email;
                   echo"
        <style>
#success{
    margin:auto;
    color:green;
    text-align:center;
    font-weight:bolder;
    background-color:white;
}


        </style>
        <div id='success'>
    
<p>Account Creation successful</p>
        <br>
        </div>";
       header('Refresh:3; URL=index.php');
       

    

    }

                
            } else { // If it did not run OK.
header('Refresh:3; URL=signup.php');
                             
           
            mysqli_close($conn); // Close the database connection.
         
            }
    
        }
         elseif($role=="Phamacist"){

                                      $query =
                "SELECT pharmacy_id,email,password,secret FROM pharmacists WHERE email= ?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "s", $email);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {
            $errors[]='The email already exists please choose another email';
        }
            if (empty($errors)) { // If everything's OK.
            // Register the user in the database...
            // Hash password current 60 characters but can increase
            $hashed_passcode = password_hash($password1, PASSWORD_DEFAULT);
            // Make the query:
            $q = "INSERT INTO pharmacists(firstname,lastname,email, secret,password, registration_date,role)
            VALUES ('$firstname1','$lastname1','$email','$secret', '$hashed_passcode',NOW(),'$role' )";
             $result = mysqli_query ($conn, $q); // Run the query.
             if ($result==1) { // If it runs
              
                $_SESSION['email'] = $email;
                 echo"
        <style>
#success{
    margin:auto;
    color:green;
    text-align:center;
    font-weight:bolder;
    background-color:white;
}


        </style>
        <div id='success'>
    
<p>Account Creation successful</p>
        <br>
        </div>";
       header('Refresh:3; URL=index.php');
       

    

    }

                
            } else { // If it did not run OK.
header('Refresh:3; URL=signup.php');
                               
           
            mysqli_close($conn); // Close the database connection.
         
            }
    
        }
         elseif($role=="Clerk"){

                                      $query =
                "SELECT clerk_id,email,password,secret FROM clerks WHERE email= ?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "s", $email);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {
            $errors[]='The email already exists please choose another email';
        }
            if (empty($errors)) { // If everything's OK.
            // Register the user in the database...
            // Hash password current 60 characters but can increase
            $hashed_passcode = password_hash($password1, PASSWORD_DEFAULT);
            // Make the query:
            $q = "INSERT INTO clerks(firstname,lastname,email, secret,password, registration_date,role)
            VALUES ('$firstname1','$lastname1','$email','$secret', '$hashed_passcode',NOW(),'$role' )";
             $result = mysqli_query ($conn, $q); // Run the query.
             if ($result==1) { // If it runs
               
                $_SESSION['email'] = $email;
                 echo"
        <style>
#success{
    margin:auto;
    color:green;
    text-align:center;
    font-weight:bolder;
    background-color:white;
}


        </style>
        <div id='success'>
    
<p>Account Creation successful</p>
        <br>
        </div>";
       header('Refresh:3; URL=index.php');
    

    }

                
            } else { // If it did not run OK.
header('Refresh:3; URL=signup.php');
                               
           
            mysqli_close($conn); // Close the database connection.
         
            }
    
        }
         elseif($role=="Lab Technician"){

                                      $query =
                "SELECT technician_id,email,password,secret FROM labtechnicians WHERE email= ?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "s", $email);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {
            $errors[]='The email already exists please choose another email';
        }
            if (empty($errors)) { // If everything's OK.
            // Register the user in the database...
            // Hash password current 60 characters but can increase
            $hashed_passcode = password_hash($password1, PASSWORD_DEFAULT);
            // Make the query:
            $q = "INSERT INTO labtechnicians(firstname,lastname,email, secret,password, registration_date,role)
            VALUES ('$firstname1','$lastname1','$email','$secret', '$hashed_passcode',NOW(),'$role' )";
             $result = mysqli_query ($conn, $q); // Run the query.
             if ($result==1) { // If it runs
              
                $_SESSION['email'] = $email;
                   echo"
        <style>
#success{
    margin:auto;
    color:green;
    text-align:center;
    font-weight:bolder;
    background-color:white;
}


        </style>
        <div id='success'>
    
<p>Account Creation successful</p>
        <br>
        </div>";
       header('Refresh:3; URL=index.php');

    

    }

                
            } else { // If it did not run OK.
header('Refresh:3; URL=signup.php');
                             
           
            mysqli_close($conn); // Close the database connection.
         
            }
    
        }
           
         else{

                                      $query =
                "SELECT reception_id,email,password,secret FROM receptionists WHERE email= ?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "s", $email);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {
            $errors[]='The email already exists please choose another email';
        }
            if (empty($errors)) { // If everything's OK.
            // Register the user in the database...
            // Hash password current 60 characters but can increase
            $hashed_passcode = password_hash($password1, PASSWORD_DEFAULT);
            // Make the query:
            $q = "INSERT INTO receptionists(firstname,lastname,email, secret,password, registration_date,role)
            VALUES ('$firstname1','$lastname1','$email','$secret', '$hashed_passcode',NOW(),'$role' )";
             $result = mysqli_query ($conn, $q); // Run the query.
             if ($result==1) { // If it runs
                $_SESSION['email'] = $email;
                  echo"
        <style>
#success{
    margin:auto;
    color:green;
    text-align:center;
    font-weight:bolder;
    background-color:white;
}


        </style>
        <div id='success'>
    
<p>Account Creation successful</p>
        <br>
        </div>";
       header('Refresh:3; URL=index.php');
       

    

    }

                
            } else { // If it did not run OK.
header('Refresh:3; URL=signup.php');
                               
           
            mysqli_close($conn); // Close the database connection.
         
            }
    
        }
    }
        ?>
        
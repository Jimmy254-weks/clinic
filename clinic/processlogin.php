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
                     //validate password
                     $password=$_POST['passwd1'];
                    if (!empty($_POST['passwd1'])) {
                        $password= mysqli_real_escape_string($conn, $_POST['passwd1']);
                        } else {
                        $password = FALSE;
                       $errors[]=' You forgot to enter your password.';
                       
                        } 
                         //validate role
                                     $role=$_POST['role'];
                                     if (!empty($_POST['role'])) {
                                        $role = mysqli_real_escape_string($conn, $_POST['role']);
                                        } else {
                                        $role= FALSE;
                                       $errors[]=' You forgot to enter your role.';
                                        }
                                        $query="SELECT role FROM locked WHERE email=?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "s", $email);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {
    $errors[]="The Account you are trying to access is currently deactivated please contact system adminstrator for more information";

            
}

           //admin            
if ($role=="Adminstrator") {
  $query =
 "SELECT adminid, password, email, role FROM adminstrator WHERE email=?";
 $q = mysqli_stmt_init($conn);
 mysqli_stmt_prepare($q, $query);
 // bind $id to SQL Statement
 mysqli_stmt_bind_param($q, 's', $email);
 // execute query
 mysqli_stmt_execute($q);
 $result = mysqli_stmt_get_result($q);
 $row = mysqli_fetch_array($result, MYSQLI_NUM);
 if (mysqli_num_rows($result) == 1) {
 if (password_verify($password, $row[1])) { 
 $_SESSION['email'] = $email;
 $_SESSION['role']=$_POST['role'];
 
                                      $query = "SELECT role FROM loggedin WHERE email= ?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "s", $email);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {

                    header("location:confirmlogin.php");
            exit();
        }
            if (empty($errors)) { // If everything's OK.
            
     $q = "INSERT INTO loggedin(email,role,login_date)
            VALUES ('$_SESSION[email]','$role',NOW())";
             $result = mysqli_query ($conn, $q); // Run the query.
 if($result==1){
    
 }


    }
 else { 
                
            }
 // Use a ternary operation to set the URL 
if($_POST['role'] ==='Adminstrator'){
       $success[]="Login Successful";
           header("refresh:3;url=adminhome.php");

    }
}
 else{
    $errors[]='Please confirm your login credentials and try again';
    header("refresh:3;url=index.php");

 }
}
else {
   $errors[]="The account you are trying to access does not exist please try again";
    header("refresh:3;url=admin.php");

   exit();
 }

  }
//doctor
  if ($role=="Doctor") {
  $query =
 "SELECT doctor_id, password, email, role FROM doctors WHERE email=?";
 $q = mysqli_stmt_init($conn);
 mysqli_stmt_prepare($q, $query);
 // bind $id to SQL Statement
 mysqli_stmt_bind_param($q, 's', $email);
 // execute query
 mysqli_stmt_execute($q);
 $result = mysqli_stmt_get_result($q);
 $row = mysqli_fetch_array($result, MYSQLI_NUM);
 if (mysqli_num_rows($result) == 1) {
 if (password_verify($password, $row[1])) { //#2
 $_SESSION['email'] = $email;
 $_SESSION['role']=$_POST['role']; 
 $query = "SELECT role FROM loggedin WHERE email= ?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "s", $email);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {

   header("location:confirmlogin.php");
            exit();
        }
            if (empty($errors)) { // If everything's OK.
            
     $q = "INSERT INTO loggedin(email,role,login_date)
            VALUES ('$_SESSION[email]','$role',NOW())";
             $result = mysqli_query ($conn, $q); // Run the query.
 if($result==1){
    
 }


    }
 else { 
                
            }
 // Use a ternary operation to set the URL 
if($_POST['role'] ==='Doctor'){
       $success[]="Login Successful";
    header("refresh:3;url=doctor.php");
    }
}
 else{
    $errors[]='Please confirm your login credentials and try again';
    header("refresh:3;url=index.php");

 }
}
else {
$errors[]="The account you are trying to access does not exist please try again";
    header("refresh:3;url=signup.php");
 }

  }
  //patient
  if ($role=="Patient") {
  $query =
 "SELECT patient_id, password, email, role FROM patients WHERE email=?";
 $q = mysqli_stmt_init($conn);
 mysqli_stmt_prepare($q, $query);
 // bind $id to SQL Statement
 mysqli_stmt_bind_param($q, 's', $email);
 // execute query
 mysqli_stmt_execute($q);
 $result = mysqli_stmt_get_result($q);
 $row = mysqli_fetch_array($result, MYSQLI_NUM);
 if (mysqli_num_rows($result) == 1) {
 if (password_verify($password, $row[1])) { 
 $_SESSION['email'] = $email;
 $_SESSION['role']=$_POST['role'];

                                      $query = "SELECT role FROM loggedin WHERE email= ?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "s", $email);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {
  header("location:confirmlogin.php");
            exit();
        }
            if (empty($errors)) { // If everything's OK.
            
     $q = "INSERT INTO loggedin(email,role,login_date)
            VALUES ('$_SESSION[email]','$role',NOW())";
             $result = mysqli_query ($conn, $q); // Run the query.
 if($result==1){
    
 }


    }
 else { 
                
            }

 // Use a ternary operation to set the URL
if($_POST['role'] ==='Patient'){
       $success[]="Login Successful";
       header("refresh:3;url=home.php");

    }
}
 else{
    $errors[]='Please confirm your login credentials and try again';
    header("refresh:3;url=index.php");

 }
}
else {
$errors[]="The account you are trying to access does not exist please try again";
    header("refresh:3;url=signup.php");
 }

  }
  //receptionist
  if ($role=="Receptionist") {
  $query =
 "SELECT reception_id, password, email, role FROM receptionists WHERE email=?";
 $q = mysqli_stmt_init($conn);
 mysqli_stmt_prepare($q, $query);
 // bind $id to SQL Statement
 mysqli_stmt_bind_param($q, 's', $email);
 // execute query
 mysqli_stmt_execute($q);
 $result = mysqli_stmt_get_result($q);
 $row = mysqli_fetch_array($result, MYSQLI_NUM);
 if (mysqli_num_rows($result) == 1) {
 if (password_verify($password, $row[1])) { 
 $_SESSION['email'] = $email;
 $_SESSION['role']=$_POST['role'];
   $query = "SELECT role FROM loggedin WHERE email= ?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "s", $email);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {
  header("location:confirmlogin.php");
            exit();
        }
            if (empty($errors)) { // If everything's OK.
            
     $q = "INSERT INTO loggedin(email,role,login_date)
            VALUES ('$_SESSION[email]','$role',NOW())";
             $result = mysqli_query ($conn, $q); // Run the query.
 if($result==1){
    
 }


    }
 else { 
                
            }
 // Use a ternary operation to set the URL 
if($_POST['role'] ==='Receptionist'){
       $success[]="Login Successful";

    header("refresh:3;url=reception.php");
    }
}
 else{
    $errors[]='Please confirm your login credentials and try again';
    header("refresh:3;url=index.php");

 }
}
else {
$errors[]="The account you are trying to access does not exist please try again";
    header("refresh:3;url=signup.php");
 }

  }
  //pharmacy
  if ($role=="Phamacist") {
  $query =
 "SELECT pharmacy_id, password, email, role FROM pharmacists WHERE email=?";
 $q = mysqli_stmt_init($conn);
 mysqli_stmt_prepare($q, $query);
 // bind $id to SQL Statement
 mysqli_stmt_bind_param($q, 's', $email);
 // execute query
 mysqli_stmt_execute($q);
 $result = mysqli_stmt_get_result($q);
 $row = mysqli_fetch_array($result, MYSQLI_NUM);
 if (mysqli_num_rows($result) == 1) {
 if (password_verify($password, $row[1])) { 
 $_SESSION['email'] = $email;
 $_SESSION['role']=$_POST['role'];
   $query = "SELECT role FROM loggedin WHERE email= ?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "s", $email);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {
  header("location:confirmlogin.php");
            exit();
        }
            if (empty($errors)) { // If everything's OK.
            
     $q = "INSERT INTO loggedin(email,role,login_date)
            VALUES ('$_SESSION[email]','$role',NOW())";
             $result = mysqli_query ($conn, $q); // Run the query.
 if($result==1){
    
 }


    }
 else { 
                
            }
 // Use a ternary operation to set the URL 
if($_POST['role'] ==='Phamacist'){
       $success[]="Login Successful";
    header("refresh:3;url=phamacist.php");

    }
}
 else{
    $errors[]='Please confirm your login credentials and try again';
    header("refresh:3;url=index.php");

 }
}
else {
$errors[]="The account you are trying to access does not exist please try again";
    header("refresh:3;url=signup.php");
 }

  }
  //lab technician
  if ($role=="Lab Technician") {
  $query =
 "SELECT technician_id, password, email, role FROM labtechnicians WHERE email=?";
 $q = mysqli_stmt_init($conn);
 mysqli_stmt_prepare($q, $query);
 // bind $id to SQL Statement
 mysqli_stmt_bind_param($q, 's', $email);
 // execute query
 mysqli_stmt_execute($q);
 $result = mysqli_stmt_get_result($q);
 $row = mysqli_fetch_array($result, MYSQLI_NUM);
 if (mysqli_num_rows($result) == 1) {
 if (password_verify($password, $row[1])) { 
 $_SESSION['email'] = $email;
 $_SESSION['role']=$_POST['role'];
   $query = "SELECT role FROM loggedin WHERE email= ?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "s", $email);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {
  header("location:confirmlogin.php");
            exit();
        }
            if (empty($errors)) { // If everything's OK.
            
     $q = "INSERT INTO loggedin(email,role,login_date)
            VALUES ('$_SESSION[email]','$role',NOW())";
             $result = mysqli_query ($conn, $q); // Run the query.
 if($result==1){
    
 }


    }
 else { 
                
            }
 // Use a ternary operation to set the URL 
if($_POST['role'] ==='Lab Technician'){
       $success[]="Login Successful";
           header("refresh:3;url=labtech.php");

    }
}
 else{
    $errors[]='Please confirm your login credentials and try again';
    header("refresh:3;url=index.php");

 }
}
else {
$errors[]="The account you are trying to access does not exist please try again";
    header("refresh:3;url=signup.php");
 }

  }
  //accountant
if ($role=="Clerk") {
  $query =
 "SELECT clerk_id, password, email, role FROM clerks WHERE email=?";
 $q = mysqli_stmt_init($conn);
 mysqli_stmt_prepare($q, $query);
 // bind $id to SQL Statement
 mysqli_stmt_bind_param($q, 's', $email);
 // execute query
 mysqli_stmt_execute($q);
 $result = mysqli_stmt_get_result($q);
 $row = mysqli_fetch_array($result, MYSQLI_NUM);
 if (mysqli_num_rows($result) == 1) {
 if (password_verify($password, $row[1])) { 
 $_SESSION['email'] = $email;
 $_SESSION['role']=$_POST['role'];
   $query = "SELECT role FROM loggedin WHERE email= ?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "s", $email);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {
  header("location:confirmlogin.php");
            exit();
        }
            if (empty($errors)) { // If everything's OK.
            
     $q = "INSERT INTO loggedin(email,role,login_date)
            VALUES ('$_SESSION[email]','$role',NOW())";
             $result = mysqli_query ($conn, $q); // Run the query.
 if($result==1){
    
 }


    }
 else { 
                
            }
 // Use a ternary operation to set the URL 
if($_POST['role'] ==='Clerk'){
       $success[]="Login Successful";
    header("refresh:3;url=clerk.php");
    }
}
 else{
    $errors[]='Please confirm your login credentials and try again';
    header("refresh:3;url=index.php");

 }
}
else {
$errors[]="The account you are trying to access does not exist please try again";
    header("refresh:3;url=signup.php");
 }

  }
}


        ?>
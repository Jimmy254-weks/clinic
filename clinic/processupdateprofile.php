<body style="background-color:skyblue;">

<?php
        
         $errors = array(); // Initialize an error array.
         $success = array();
             if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                  //validate firstname 
                   $firstname1=$_POST['fn'];
                   if (!empty($_POST['fn'])) {
                       $firstname1= mysqli_real_escape_string($conn, $_POST['fn']);
                       } else {
                       $firstname1 = FALSE;
                      $errors[]=' You forgot to enter  first name.';
                      
                       }
                       //validate lastname 
                       $lastname1=$_POST['ln'];
                      if (!empty($_POST['ln'])) {
                          $lastname1 = mysqli_real_escape_string($conn, $_POST['ln']);
                          } else {
                          $lastname1 = FALSE;
                         $errors[]=' You forgot to enter  last name.';
                         
                          } 
                           //validate email 
                           $email1=$_SESSION['email'];
                              //validate city
                           $city=$_POST['city'];
                           if (!empty($_POST['city'])) {
                               $city = mysqli_real_escape_string($conn, $_POST['city']);
                               } else {
                               $city = FALSE;
                              $errors[]=' You forgot to enter your city.';
                              
                               } 

                                //validate location                          
                           $location=$_POST['location'];
                           if (!empty($_POST['location'])) {
                               $location = mysqli_real_escape_string($conn, $_POST['location']);
                               } else {
                               $location = FALSE;
                              $errors[]=' You forgot to enter your location.';
                              
                               } 
                                 //validate mobile number                      
                           $mobile=$_POST['mobile'];
                           if (!empty($_POST['mobile'])) {
                               $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
                               } else {
                               $mobile = FALSE;
                              $errors[]=' You forgot to enter your mobile number.';
                              
                               } 
                               //validate gender
                               $gender=$_POST['gender'];
                           if (!empty($_POST['gender'])) {
                               $gender = mysqli_real_escape_string($conn, $_POST['gender']);
                               } else {
                               $gender = FALSE;
                              $errors[]=' You forgot to enter your gender.';
                              
                               } 
                               $dob=$_POST['dob'];
                           if (!empty($_POST['dob'])) {
                               $dob = mysqli_real_escape_string($conn, $_POST['dob']);
                               } else {
                               $dob = FALSE;
                              $errors[]=' You forgot to enter your date of birth.';
                              
                               } 
                            if (empty($errors)) {
                          
                                   $query = "SELECT profile_id FROM personal_details WHERE email=?";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                    // use prepared statement to ensure that only text is inserted
                                    // bind fields to SQL Statement
                                   mysqli_stmt_bind_param($q, 's', $email1);
                                    // execute query
                                    mysqli_stmt_execute($q);
                                   $result = mysqli_stmt_get_result($q);
                                   $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                                   if ((mysqli_num_rows($result)>0))
                                    {

 $q = "UPDATE personal_details SET firstname='$firstname1' ,lastname='$lastname1',location='$location',city='$city',mobile_number='$mobile',gender='$gender',date_of_birth='$dob' WHERE email='$email1'";
             $result = mysqli_query ($conn, $q); // Run the query.
             if ($result==1) { // If it runs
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
    
<p>Thank you for updating your personal details</p>
        <br>
        </div>";
        header('Refresh:3;url=home.php');
        exit();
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
    
<p>Thank you for updating your personal details</p>
        <br>
        </div>";
        header('Refresh:3;url=adminhome.php');
                exit();
 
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
    
<p>Thank you for updating your personal details</p>
        <br>
        </div>";
        header('Refresh:3;url=clerk.php'); 
                exit();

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
    
<p>Thank you for updating your personal details</p>
        <br>
        </div>";
        header('Refresh:3;url=doctor.php'); 
                exit();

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
    
<p>Thank you for updating your personal details</p>
        <br>
        </div>";
        header('Refresh:3;url=labtech.php');
                exit();

                                    }
                                    if($_SESSION['role']=="Phamacist"){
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
    
<p>Thank you for updating your personal details</p>
        <br>
        </div>";
        header('Refresh:3;url=phamacist.php');
                exit();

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
    
<p>Thank you for updating your personal details</p>
        <br>
        </div>";
        header('Refresh:3;url=reception.php');
                exit();

                                    }
                                    }
 
                            mysqli_close($conn); // Close the database connection.
                         
                            }
                          }
                          else{
                            header("refresh:3;url=updateprofile.php");
                          }
                           
                           } 
                        
                        
                        
                          
           
            
        
     
        ?>
</body>
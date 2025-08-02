<?php
    
         $errors = array(); // Initialize an error array.
         $success = array();
             if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                                        $_SESSION['pat'];
                                        $_SESSION['id'];          
                                //validate location                          
                           $location=$_POST['location'];
                           if (!empty($_POST['location'])) {
                               $location = mysqli_real_escape_string($conn, $_POST['location']);
                               } else {
                               $location = FALSE;
                              $errors[]=' You forgot to enter your location.';
                              
                               } 
                                //validate location                          
                           $service=$_POST['service'];
                           if (!empty($_POST['service'])) {
                               $service = mysqli_real_escape_string($conn, $_POST['service']);
                               } else {
                               $service = FALSE;
                              $errors[]=' You forgot to enter your service.';
                              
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
                               //validate date of birth
                               $dob=$_POST['dob'];
                           if (!empty($_POST['dob'])) {
                               $dob = mysqli_real_escape_string($conn, $_POST['dob']);
                               } else {
                               $dob = FALSE;
                              $errors[]=' You forgot to enter your date of birth.';
                              
                               } 
                            
                               //validate reason
                                   $reason=$_POST['reason'];
                           if (!empty($_POST['reason'])) {
                               $reason = mysqli_real_escape_string($conn, $_POST['reason']);
                               } else {
                               $reason = FALSE;
                              $errors[]=' You forgot to enter your reason .';
                              
                               } 
                                 $query="SELECT * FROM appointments WHERE patient_id='$_SESSION[pat]'";
                                $result=mysqli_query($conn,$query);
                                while($row=mysqli_fetch_array($result)){
                                    $patient_id=$row['patient_id'];
                               if ($patient_id==$_SESSION['pat']) {
                                 $errors[]='You can only book doctor appointment once';
                                         $errors[]='The patient with that details already exists in our database please try again';
                            }
                        }
                            
                               if (empty($errors)) {
                                $query="INSERT INTO messages(sender,receiver,message,status,post_date)VALUES('$_SESSION[email]','$_SESSION[email1]','Hello i have sent my appointment please confirm and sent feedback to me have a nice day','Pending',NOW())";
                                $result=mysqli_query($conn,$query);
                                if ($result==1) {
                                    unset($_SESSION['email1']);
                                }
                                $query="INSERT INTO appointments(doctor_id,patient_id,date_of_birth,gender,mobile_number,location,service,reason,status,booking_date)VALUES('$_SESSION[id]', '$_SESSION[pat]','$dob','$gender','$mobile','$location','$service','$reason','Pending',NOW())"; 
                                $result=mysqli_query($conn,$query);
                                if ($result==1) { 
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
    
          <p>Doctor appointment request successful</p>
        <br>
        </div>";
            
        
                                       
                                      header("refresh:3;url=home.php"); 
                        
                                    unset($_SESSION['id']);
                                       unset($_SESSION['pat']); 
                                }
                               }
                               else{
                                header("refresh:5;url=book.php");
                               }

                           }

                       

                           
                       
                       ?>
                        <?php
         if(isset($errors) && $errors!=array()){
            $errorstring ="";
            foreach ($errors as $msg) { // Print each error.
           
            $errorstring .= "$msg<br>\n";

            }
              echo"
        <style>
#error{
   background-color:white;
    margin:auto;
    color:red;
    text-align:center;
    font-weight:bolder;
    margin:50px;
}
p{
    margin-top:20px;
}

        </style>
        <div id='error'>
    
          <p>$errorstring</p>
        <br>
        </div>";
            
        }
     
        ?>
       
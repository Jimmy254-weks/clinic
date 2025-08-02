<?php
    
         $errors = array(); // Initialize an error array.
         $success = array();
             if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                                                $_SESSION['fn'];
                                        $_SESSION['ln'];
                                        $_SESSION['id'];          
                               //validate patient type
                           $type=$_POST['type'];
                           if (!empty($_POST['type'])) {
                               $type = mysqli_real_escape_string($conn, $_POST['type']);
                               } else {
                               $type = FALSE;
                              $errors[]=' You forgot to enter patient type.';
                              
                               }
                                //validate patient service
                           $service=$_POST['service'];
                           if (!empty($_POST['service'])) {
                               $service = mysqli_real_escape_string($conn, $_POST['service']);
                               } else {
                               $service = FALSE;
                              $errors[]=' You forgot to enter patient service.';
                              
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
                            
                               if ($service=="Consultation") {
                                $room=4;
                               }
                               if ($service=="Laboratory Services") {
                                $room=2;
                               }
                               if ($service=="Pharmacy Services") {
                                $room=3;
                               }
                               if ($service=="No Specific Services") {
                                $room=1;
                               }
    $q="SELECT patients.patient_id,appointments.patient_id FROM patients,appointments WHERE patients.patient_id=appointments.patient_id AND patients.patient_id='$_SESSION[pat]' ";
$result=mysqli_query($conn,$q);
while ($row=mysqli_fetch_array($result)) {
$errors[]='The patient with that details already have an appointment with the doctor ';
$errors[]=' Please <a href=viewappointments.php>click here to update his|her visit records</a> ';

}

                               if (empty($errors)) {

$query = "SELECT mobile_number FROM patients_queue WHERE patient_id= ?";
                $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "i", $_SESSION['pat']);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {
                                 $errors[]='You can only add patient to the queue once';
                                         $errors[]='The patient with that details already exists in our database please try again';
                            }
                        else{
                                $query="INSERT INTO patients_queue(patient_id,date_of_birth,gender,mobile_number,location,type_of_service,patient_type,room_number,processed_date)VALUES('$_SESSION[pat]','$dob','$gender','$mobile','$location','$service','$type','$room',NOW())"; 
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
    
          <p>Patient Details Inserted successfully</p>
        <br>
        </div>";
            
        
                                       
                                header("refresh:5;url=viewpatients.php"); 
                                $query="INSERT INTO messages(sender,receiver,message,status,post_date)VALUES('$_SESSION[email]','$_SESSION[id]','Dear patient your details has been processed<a href=patientnumber.php>Click Here to view your queue number </a>','Pending',NOW())";
      $result=mysqli_query($conn,$query);
      if ($result==1) {

      }
     }
                                   
                                      $query="INSERT INTO patients_visit_records(patient_id,
                                       date_of_birth,gender,mobile_number,location,type_of_service,patient_type,processed_date)VALUES('$_SESSION[pat]','$dob','$gender','$mobile','$location','$service','$type',NOW())"; 
                                $result=mysqli_query($conn,$query);
                                if ($result==1) {
                                    
                                }  
                                }
                               }
                               
                                                               header("refresh:6;url=viewpatients.php");

                                unset($_SESSION['id']);
                                     unset($_SESSION['fn']);
                                      unset($_SESSION['ln']);
                                       unset($_SESSION['pat']);
                               }
                           
                       

                           
                       
                       ?>
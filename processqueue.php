  <?php
 $errors=array();
if($_SERVER['REQUEST_METHOD']=='POST'){
$age=mysqli_real_escape_string($conn,$_POST['age']);
$weight=mysqli_real_escape_string($conn,$_POST['weight']);
$height=mysqli_real_escape_string($conn,$_POST['height']);
$blood=mysqli_real_escape_string($conn,$_POST['blood']);
    $query="SELECT height,weight FROM patient_details WHERE patient_id=? ";    
  $q = mysqli_stmt_init($conn);
                mysqli_stmt_prepare($q, $query);
                // bind $id to SQL Statement
                mysqli_stmt_bind_param($q, "i", $_SESSION['patient_id']);
                // execute query
                mysqli_stmt_execute($q);
                $result = mysqli_stmt_get_result($q);
                if (mysqli_num_rows($result) > 0) {

                                 $errors[]='You can only add patient details once or you can update his/her details<br>';
                                         $errors[]='The patient with that details already exists in our database please try again';
                                        

}
if (empty($errors)) {
    $query="INSERT INTO patient_details(patient_id,age,weight,height,blood_pressure,processed_date)VALUES('$_SESSION[patient_id]','$age','$weight','$height','$blood',NOW())";
    $result=mysqli_query($conn,$query);
    if ($result==1) {
        echo "<div style='background-color:white;
    margin:auto;
    color:green;
    text-align:center;
    font-weight:bolder;
    margin:50px;'>";
                                         echo'Patient details updated successfully';
                                                            echo "</div>";

    }
}
 else{
    header("refresh:5;url=attend.php");
    }
}






        ?> 
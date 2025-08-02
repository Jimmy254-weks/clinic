<?php
                session_start();

if ($_SESSION['email']==null) {
  if ($_SESSION['role']==null) { 
    echo "<script>alert('You are not authorized to view this page')</script>";
            echo "<script>window.location = 'index.php'</script>";
             $_SESSION['email']="";
                $_SESSION['role']="";
}
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>clinic website</title>
	<link rel="stylesheet" type="text/css" href="styles.css">
	<link rel="stylesheet" type="text/css" href="mobile.css">
</head>
<style type="text/css">
    
    .login{
        background-color: white;
        margin:10px;
    }
    h1{
        font-size: 20px;
        color: green;
       margin: auto;
       margin-left: 10px;


    }
    form{
        display: inline-block;
        font-size: 20px;
        
    }
.btn1,.btn2{
  background-color: blue;
color: white;
padding: 10px;
border: 0;
width: 100px;
margin-left: 10px;
margin-top: 10px;
margin-bottom: 10px;
border-radius: 2px;
float: left;
}
.btn1:hover{
  background-color: green;
}
.btn2:hover{
  background-color: red;
}

</style>
<body>
<div class="login">
    <br>
<h1>Confirm that you are already logged in as <?php echo$_SESSION['email'];?></h1>
 <form action="confirmlogin.php" method="post">
    <input type="submit" name="yes" class="btn1" value="Yes">
</form>  
  <form action="logout.php">
    <input type="submit" class="btn2" value="No">
</form> 
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   $role=$_SESSION['role'];
   if ($role=="Adminstrator") {
       header('location:adminhome.php');
       exit();
   }
    if ($role=="Patient") {
       header('location:home.php');
       exit();
   }
    if ($role=="Lab Technician") {
       header('location:labtech.php');
       exit();
   }
    if ($role=="Doctor") {
       header('location:doctor.php');
       exit();
   }
    if ($role=="Phamacist") {
       header('location:phamacist.php');
       exit();
   }
    if ($role=="Receptionist") {
       header('location:reception.php');
       exit();
   }
    if ($role=="Clerk") {
       header('location:Clerk.php');
       exit();
   }
}



?>
</div>


</body>
</div>

</html>
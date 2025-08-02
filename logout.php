<?php
session_start();
require("conn.php");

if (isset($_SESSION['email']) && ($_SESSION['role'])) {
$q="DELETE FROM loggedin WHERE email='$_SESSION[email]'";
$result=mysqli_query($conn, $q);
if ($result==1) {
    session_destroy();
header("location:index.php");
exit();
}
}else{ //Destroy the session
 session_destroy(); // Destroy the session itself
header("location:index.php");
exit();
}
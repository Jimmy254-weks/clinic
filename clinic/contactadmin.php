<?php
                
require("conn.php");

  
     $query = "SELECT adminid,email FROM adminstrator";
                                   $result=mysqli_query($conn,$query);
                                   if ($result)
                                    {
                                    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
 $email = htmlspecialchars($row['email'], ENT_QUOTES);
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


<body>

       
      
		<div class="form">
			<form method="post">
<div style="background-color:aqua;"><br><center>                <img style="    border-radius: 50px;
" src="img/reg.jfif" width="80px" height="80px">
<p style="color:black;font-size:25px;margin-top:-10px">Contact Admin</p>
</center>
</div>
       <input type="number" placeholder="Your mobile number" id="textbox" name="mobile" size="10" maxlength="10" pattern="[0-9]*" title=
"Numeric  only max of 10 characters"  required>
                      <br>         
	<input type="email" placeholder="Your email.." id="textbox" name="email" autofocus required><br>
    <input type="hidden" placeholder="Email.." id="textbox" name="email1"  required 
    value="<?php echo "$email";?>"><br>
     <textarea rows="5" cols="25" placeholder="Type your message here..." name="message" id="textbox" pattern="[a-zA-Z][a-zA-Z\s]*" title=
"Alphabetic and space only max of 30 characters" required></textarea>
                      <br>
	<input type="submit" id="button" value="Send">
        <input type='button' id="button2"  value='Go Back'  ONCLICK='self.history.back()' >

    <br><br>
	
</form>
</body>
</div>

</html>
 <?php
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      
      //validate email
      $email=$_POST['email'];
     if (!empty($_POST['email'])) {
         $email = mysqli_real_escape_string($conn, $_POST['email']);
         } else {
         $email = FALSE;
        $errors[]=' You forgot to enter your email.';
        
         } 
          //validate mobile
          $mobile=$_POST['mobile'];
         if (!empty($_POST['mobile'])) {
             $mobile= mysqli_real_escape_string($conn, $_POST['mobile']);
             } else {
             $mobile = FALSE;
            $errors[]=' You forgot to enter your mobile number.';
            
             } 
  //validate message
  $message=$_POST['message'];
  if (!empty($_POST['message'])) {
  $message= mysqli_real_escape_string($conn, $_POST['message']);
  } else {
  $message = FALSE;
  $errors[]=' You forgot to enter your message.';
  
  } 


 
             if (empty($errors)) { // If everything's OK. 
                 $q = "INSERT INTO contactus( email,mobile_number, message,post_date)
                 VALUES ('$email', '$mobile','$message', NOW() )";
                  $result = mysqli_query ($conn, $q); // Run the query.
                  if ($result==1) { // If it runs
  
                     echo"
                     <style>
                 #success{
                 background-color:white;
                 color:green;
                 border-radius:10px;
                 margin-top:100px;
                 margin-left:50px;
                 margin-right:50px;
                 }
                 #butt{
                    background-color:firebrick;
                    color:white;
                    border-radius:3px;
                    border:1px solid gray;
          
                  }
                     </style>
                     <div id='success'>
                     <h1 style='color:green;background-color:gray;'>Message From System Adminstrator:</h1>
                     <h1>Thank you $email for Submitting Your message</h1><br>
                     <p>Your request has been received and is being processed...<p><br>
                     <input type='button' id='butt' value='Click Here To Go Back To The Previous Page'  ONCLICK='self.history.back()'' >
                    </u></p><br>
                     
                     </div>";
                  }
                 
                 }
                 }
                 
  ?>
         <?php
         if(isset($errors) && $errors!=array()){
            $errorstring =
            "The following error(s) occurred:<br>";
            foreach ($errors as $msg) { // Print each error.
           
            $errorstring .= "$msg<br>\n";
            }
           
            echo "<p class=' text-center col-sm-2'
            style='color:red;background-color: azure;'>$errorstring</p>";  
    
        }
       
        ?>
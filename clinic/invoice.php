         <style>
.container{
    padding: 16px;
}
#h1{
    color:red;
    font-size: 25px;
    text-align: justify;
    margin-left: 0px;
}
#id6{
	background-color:skyblue;
	border: 2px solid white;
}
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
       height: 50vh;
        overflow: auto;
        padding-top: 60px;
        margin:28px;
        margin-top: 235px;
        margin-right: 50px;
        width: 95.5%;

    }
   
    /*style the model content box*/
    .modal-content {
        margin: 5% auto 15% auto;
        border: 1px solid #888;
    }
   
    /*style the close button*/
    .close {
        position: absolute;
        right: 25px;
        top: 0;
        color: #000;
        font-size: 35px;
        font-weight: bold;
    }
     
    .close:hover,
    .close:focus {
        color: red;
        cursor: pointer;
    }
   
    /* add zoom animation*/
    .animate {
        -webkit-animation: animatezoom 0.6s;
        animation: animatezoom 0.6s
    }
     
    @-webkit-keyframes animatezoom {
        from {
            -webkit-transform: scale(0)
        }
        to {
            -webkit-transform: scale(1)
        }
    }
     
    @keyframes animatezoom {
        from {
            transform: scale(0)
        }
        to {
            transform: scale(1)
        }
    }
  
#butt{
	background-color: blue;
	color: white;
	border: 0;
	border-radius: 2px;
	font-size: 20px;
}
 
   form{
  margin: auto;
 
  
}
label,#text{
  width:250px;
  display: inline-block;
  margin: 10px;
  padding: 5px;
}
label{
  margin-top: -10px;
  text-align: justify;
  margin-left: -5px;

}
select,#text2{
  width: 250px;
  border: 1px solid teal;
  border-radius: 2px;
  padding: 10px;
}    
#p1,#p2{
    color: red;
        margin: 10px;

}
#p1{
    margin-top: -50px;
}
#h{
color: teal;
    text-align: justify;
    margin: 2px;

}

#pi{
    color: green;
    text-align: justify;
    margin-top: -20px;
    
}
.bil,.bill{
    width: 613.6px;
    float: left;
    margin: 3px;
   display: inline-block;


}
#label{
    text-align: center;
    color: teal;
        }
        #p{
            color: blue;

        }
        #p,#label{
            font-size: 17px;
            display: inline-block;
            width: 191px;
            text-align: justify;
             background-color: white;
             margin: 3px;

        }
        fieldset{
            background-color: white;
             border: 1px solid teal;
             margin: 5px;
        }
        legend{
            background-color: skyblue;
            border: 1px solid teal;
        }
</style>
 
<body>
 
  
    <button id="button" onclick="document.getElementById('id6').style.display='block'" style="width:auto;">Create Invoice</button>
 
    <div id="id6" class="modal">

 
            <div>
                <span onclick="document.getElementById('id6').style.display='none'" class="close" title="Close Modal">&times;</span>
            <div class="container">
                 <form method="post" action="processbill.php">
                    <fieldset >
                   <legend>Patient Details</legend>
                                        <input type="hidden" name="id" value="6">
                                        <p id="label">First Name</p>
    <p id="p"><?php echo$_SESSION['firstname'];?></p>
        <p id="label">Last Name</p>
        <p id="p"><?php echo$_SESSION['lastname'];?></p>
    <p id="label">Email</p>
    <p id="p"><?php echo$_SESSION['email1'];?></p>
    <p id="label">Gender</p>
    <p id="p"><?php echo$_SESSION['gender'];?></p>
        <p id="label">Date of Birth</p>
        <p id="p"><?php echo$_SESSION['dob'];?></p>
    <p id="label">Location</p>
    <p id="p"><?php echo$_SESSION['location'];?></p></fieldset>

                                        <div class="bill">
                                          <fieldset >
                   <legend>Bill Amount</legend>


                         <?php
$q="SELECT * FROM bills WHERE patient_id='$_SESSION[patient_id]' ";
$result=mysqli_query($conn,$q);
while ($row=mysqli_fetch_array($result)) {
    echo'<fieldset >
                   <legend>Service Name</legend>';
  $a=$row['type_of_service'];
  $b=$row['amount'];
echo"<h1 id='h'>$a</h1><br>";
echo"<p id='pi'>Ksh$b</p><br>";
echo'</fieldset>';
}


// run query
$query="SELECT amount FROM bills WHERE patient_id='$_SESSION[patient_id]'";
$q = mysqli_query($conn,$query);

// set array
$array = array();

// look through query
while($row = mysqli_fetch_assoc($q)){
   // $total=$row[2];

  // add each row returned into an array
  $array[] = $row;

  // OR just echo the data:
 // echo $row['amount']; // etc

}
 $getQuery = "SELECT COUNT(amount), type_of_service FROM bills WHERE patient_id='$_SESSION[patient_id]'";     

        $result = mysqli_query($conn, $getQuery);     

        $row = mysqli_fetch_row($result);     
        $total_rows = $row[0]; 
       
if ($total_rows==0) {
    
}
else{
//print_r($array[2]); // show all array data
$sum=0;
for ($i=0; $i <$total_rows ; $i++) { 
$sum+=$array[$i]['amount'];

}



echo"<h1 id='h'>Total Bill:Ksh$sum</h1>";
echo' </fieldset >';
}


?>
</div>
<div class="bil"> 
            <fieldset >
                   <legend>Payment Details</legend>
    <div id="text">
    <label>Payment Method</label>
     <select name="payment" style="padding:10px" autofocus required>
    <option value="">-Select method of payment-</option>
                   <option>M-Pesa</option>
                   <option>Cheque</option>
                   <option>Credit Card</option>
                                      <option>Master Card</option>
                   <option>Visa Card</option>
                                      <option>NSSF Card</option>
                   <option>NHIF Card</option>


</select>
</div>
  
  <input type="hidden" id="text2" name="amount" value="<?php echo$sum;?>" required >


 <div id="text">
    <label>Payment Date</label>
      <input type="date" id="text2" name="date" placeholder="Payment Date..."  autofocus required>

  </div> </fieldset>

               <div style="background-color:skyblue;">
               <fieldset >
                   <legend>Submit Bill Details</legend>

                    <input type="submit" id="button" name="sure" value="Save" >
                    <input type="submit" id="button2" onclick="document.getElementById('id6').style.display='none'" t name="sure" value="Cancel">
                   </fieldset>
                    </div>

                  </div>
                </form>
                
                
 
                
            
        </div>
        
    </div>
</div>
 
    <script>
        var modal = document.getElementById('id6');
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

         
    </body>
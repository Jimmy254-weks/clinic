<?php
 $query = "SELECT locked_id FROM locked WHERE email=? AND role=? ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                   mysqli_stmt_bind_param($q, 'ss', $_SESSION['email'],$_SESSION['role']);
                                    // execute query
                                    mysqli_stmt_execute($q);
                                   $result = mysqli_stmt_get_result($q);
                                   $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                                   if ((mysqli_num_rows($result)>0))
                                    {
                                      
                                        echo "<script>alert('Your account has been deactivated please contact system adminstrator for more information')</script>";
            echo "<script>window.location = 'logout.php'</script>";   
                                    }
                                    else{


                                        
                                    }


         ?>        

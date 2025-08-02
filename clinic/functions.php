<?php



 $query = "SELECT profile_id,firstname,lastname FROM personal_details WHERE email=? ";
                                   $q = mysqli_stmt_init($conn);
                                   mysqli_stmt_prepare($q, $query);
                                    // use prepared statement to ensure that only text is inserted
                                    // bind fields to SQL Statement
                                   mysqli_stmt_bind_param($q, 's', $_SESSION['email']);
                                    // execute query
                                    mysqli_stmt_execute($q);
                                   $result = mysqli_stmt_get_result($q);
                                   $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                                   if ((mysqli_num_rows($result)>0))
                                    {
                                         
                                    }
                                    else{
       header('location:editprofile.php');
                                        
                                    }


         ?>

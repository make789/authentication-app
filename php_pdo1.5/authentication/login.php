<?php 
       
      session_start(); 
  
       include "../config/mysqldb.php";
      // include "user_log_tracker.php";
      //echo 'TEST!';  
      // echo 'Test completed';
       $password_error_msg='';
       $username_error_msg=''; 
     

 if (isset($_POST['submit'])){

        
        $username = $_POST['username'];
        $password = $_POST['password'];

       // $hashed_pass = password_hash($password, PASSWORD_DEFAULT); 



   // var_dump($number_of_rows);

    try{


            $user_name_query ="SELECT * FROM users12 WHERE username ='$username'";
            $user_name_result = $conn->prepare($user_name_query);
            $user_name_result->execute();
            $rowdata = $user_name_result->fetch(PDO::FETCH_ASSOC);
            
            if($rowdata){

                $number_of_rows = count($rowdata);

                        if($user_name_result){
                    

                     if(password_verify($password, $rowdata['password'])){
                                
                            if($number_of_rows > 0){
                
                                $first_name = $rowdata['first_name'];
                                $user_id = $rowdata['user_id'];
                                echo "login successful";      
                                $_SESSION['username']= $first_name;    //$username;
                                $_SESSION['user_id'] = $user_id;   
                                header("location:../main_page/index.php"); 
                                
                                }   
                            }  
                
                            else{ 
                                
                                $password_error_msg='Incorrect password!';  
                             // echo '  '." Username and Password did not match". '  '; 
                            // header("location:login.php"); 
                            }
                        }

              }
         else{
    
               
                $username_error_msg ='Incorrect Username!'; 
                 // echo '  '."Username and Password did not match". '  ';
                // header("location:login.php");
            }

            
     
     }  

     catch(PDOException $e){

        echo "Unable to login". $e->getMessage();
    }
   
    
}

              
    
    $user_query ="SELECT * FROM users12";  
    $user_result= $conn->prepare($user_query);
    $user_result->execute();
    $conn=null;
    //$result = $user_result->setFetchMode(PDO::FETCH_ASSOC);
   // $user_result = mysqli_query($conn, $users_query) or die ("can't execute $users_query"); 

     // msqli_close($conn);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/auth.css">
    <script src="../jscripts/authe_validation.js"></script>
    <title> Login Page </title>
</head>
<body>

<div class="containergrid">
                        
            <section class="mainsection">

                        
                        <!-- <img class='background_image' src=" ../styles/images_website/key_image.jpg" alt="User Image">   -->
                        
                        <!-- <div class="container_table">  -->
                        
                            <form  method="POST" action="<?php echo $_SERVER ['PHP_SELF']?>" class="login_css" name="login_form"  onsubmit="return login_form_validation()">   

                             <fieldset   class="login_feildset">
                                        <legend> Sign In</legend>

                                        <table class="login_container_table">  
                                                <tr  class='login_tr' >
                                                <td> <label for="username">Username</label> </td>
                                                <td>  <input type="text" name="username" placeholder="Username" required >   <span class="error">  <?php echo  $username_error_msg; ?> </span> </td></tr>  
                                                <tr class='login_tr'>
                                                <td> <label for="password"> Password </label> </td>
                                                <td> <input type="password" name="password" placeholder="Password" required >  <span class="error">  <?php echo  $password_error_msg; ?> </span></td> </tr>
                                               <tr> <td colspan="2"><input type="submit" name="submit" value="Login" class="submit"> </td></tr>  
                                               <tr> <td colspan="2"><a href="register.php" class='signup_link'> Sign up </a> </td></tr>
                                        </table> 

                                    <!-- <input type="submit" name="submit" value="Login" class="submit">    -->  
                                        
                                      <!-- <a href="register.php" class= 'signup_link'> Sign up </a> -->
                            </fieldset>  

                              
                                </form>
                                
                                
              </section>

             


        <footer class="footer">


            <p> &copy; &nbsp; 2025 - <?php echo date("Y") ?> Personal Website Template. </p> 

        </footer>



    </div>    

</body>
</html>




 
<!--<div class="output">
                                    
                                <h2 class="out_put"> Users </h2>

                                <?php  while($row = $user_result->fetch(PDO::FETCH_ASSOC)):  ?>

<ul><li> <?php echo $row['user_id'] ?> &nbsp; &nbsp;&nbsp;<?php echo $row['username']?> </ul>

<?php endwhile;?>
</div>
 &nbsp; &nbsp;&nbsp; <? php echo $row['password']?> &nbsp; &nbsp;&nbsp; <?php echo $row['email']?>  <?php echo $row['email']?> -->
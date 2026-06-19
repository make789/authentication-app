<?php  

       include '../config/mysqldb.php'; 
     // include 'user_log_tracker.php';
     //  echo 'TEST!';    
       $errors = []; 
      
        
     // echo var_dump($conn);

     
if (isset($_POST['submit'])){

   //  if($_POST['submit']){
       
     $fname = $_POST['fname'];
     $lname = $_POST['lname'];
     $dob = $_POST['dob'];
     $username = $_POST['username'];
     $email = $_POST['email'];
     $password = $_POST['password'];
     $hashed_pass = password_hash($password, PASSWORD_DEFAULT);       
      
/*
    var_dump ($_FILES['picture']);
     var_dump ($actual_picture);               */
      
    $file_name = $_FILES['picture']['name'];
    $temp_location = $_FILES['picture']['tmp_name'];
    $folder_location = "../images/".$file_name;
  

      
  

     $email_query = "SELECT * FROM users12 WHERE email='$email'";
     $email_result = $conn->prepare($email_query);    //pg_query($conn, $email_query) or die ("can't execute $email_query");
     $email_result->execute();
     $email_row = $email_result->fetch(PDO::FETCH_ASSOC);
     
    

      if(empty($_POST['fname'])){
  
        //  $fname_error_msg="First name is required";
          $errors['fname']= 'First name is required';
      }    

      
      else{
          
          $fname = strip_tags($fname); // ( filter_var($fname, FILTER_SANITIZE_STRING, FILTER_FLAG_ENCODE_LOW);
         

      }
           


      if(empty($_POST['lname'])){
  
       
          $errors['lname']= 'Last name is required';

         
      }  


      else{
          
          $lname = strip_tags($lname);  //filter_var($fname, FILTER_SANITIZE_STRING, FILTER_FLAG_ENCODE_LOW);
        //  echo  "$lname"; 

      }
     



    //  $sanitized_email =  filter_var($email, FILTER_SANITIZE_EMAIL);
           
  
         if(empty($_POST['email']))  {                 
          
           $errors['email']= 'Email is required.';

         }
         else if(filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) === false){
          // $error_msg=""; 

          $errors['email']='The email is  not valid.'; 

        } 

        //$comp->compairEmail($_POST['email'])=== true;

        else if ($email_row  > 0){
          
                
         $errors['email'] = 'The email already exists';

        }

      
      
     else{
 
          $email= filter_var($email, FILTER_SANITIZE_EMAIL);
    }
                                        
                                    
 
                            

/*    basic   */
           


          if(($_POST['password']!== $_POST['repassword'])){
  
       
            $errors['repassword'] = 'Passwords didnt match !';
  
           
        }  
  /*
   
        if(empty($_POST['picture'])){
  
       
          $errors['picture']= 'Picture is Needed';

         
      }  

  */  

     if(empty($errors)){

  try{

    $stmt= $conn->prepare("INSERT INTO users12(first_name, last_name, dob, username, email, password, user_picture) VALUES (:first_name, :last_name, :dob, :username, :email, :password,:user_picture)"); /*,:user_picture*/
     $stmt->bindParam(':first_name', $fname);
     $stmt->bindParam(':last_name', $lname);
     $stmt->bindParam(':dob', $dob);
     $stmt->bindParam(':username', $username);
     $stmt->bindParam(':email', $email);
     $stmt->bindParam(':password', $hashed_pass);
     $stmt->bindParam(':user_picture', $folder_location);  
     $stmt->execute();  
       

    }


    catch(PDOExecption $e){

      die("not registered:". $e->getMessage());
       
  }
      // $actual_picture, PDO::PARAM_LOB);  
    /* $stmt->execute(['first_name'=>$fname, 'last_name'=>$lname, 'dob'=>$dob, 'username'=>$username,  'email'=> $email, 'password'=>$hashed_pass, 'picture'=>$file_name]); //LOAD_FILE('C:\wamp64\tmp\$picture') */
     
    
    if(move_uploaded_file($temp_location, $folder_location)){
 
            echo 'Picture Uploaded';      
    }

    else {

           echo 'Picture not Uploaded';
      }
       
      echo 'Registered Successfully.'; 
      header("Location:login.php");
 
    }
          
    else
     {
          echo 'Not Registered!';
      }

    }
    


  


      
     
/*    practical 
$insert_result = pg_query_params($conn, "INSERT INTO users (first_name, last_name, dob, username, email, password) VALUES ($1, $2, $3, $4,$5, $6)", array($fname, $lname, $dob, $username, $email, $password));
 
*/
 


      
$conn=null;
     
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign UP</title>
    <link rel="stylesheet" href="../styles/register.css"> 
  <!--  <script src="authe_validation.js"></script>     -->
    <script src="config/db.php"> </script>  
</head>
<body class="body">

<div class="containergrid">
            <div class="header">

          <!--
          <nav class="navbar">
              <ul><li> <a href="registration.php">  Registration  </a></li>
              <li> <a href="login.php"> Log in </a></li> </ul>
            -->
            <nav class="navbar" id="navbar">
                                    <span class="nav-side">
                                        <a href="#" onclick="openSideMenu()">
                                        <svg width="33px" height="33px">
                                        <path d="M0,5 30, 5"   stroke="#fff" stroke-width="5"/>
                                        <path d="M0,14 30,14" stroke="#fff" stroke-width="5"/>
                                        <path d="M0,23 30,23" stroke="#fff" stroke-width="5"/>
                                        </svg>
                                        </a>  
                                    </span>

                                              <ul class="main-men"  id="main-men">   
                                              <li><a href="login.php">Sign in</a></li> 
                                              <li><a href="register.php">Register</a></li>
                                            </ul>
                                            
                                  </nav>  

          </nav>
          </div>


      <div class="mainsection">


          <h1 class="header_title"> Sign Up </h1>
      
        <form action="<?php echo $_SERVER['PHP_SELF']?>" name="user_form"  method="POST"   enctype="multipart/form-data"  onsubmit="return registration_form_validation()">    

                    <table class="container_table">  
                    <tr>
                        <td><label for="first_name">First Name </label> </td>
                        <td><input type="text" name="fname" placeholder='First name'  value="<?php echo  htmlspecialchars($_POST['fname']??'');?>">  
                        <?php if(isset($errors['fname'])): ?> <span class="error">  <?php echo  $errors['fname']; ?>  </span>  <?php endif; ?> </td>  </tr>    
                        <tr>  
                        <td>  <label for="last_name">Last Name </label> </td>               
                        <td>  <input type="text"  name="lname"  placeholder='Last name' value="<?php echo  htmlspecialchars($_POST['lname']??'');?>">  
                        <?php if (isset($errors['lname'])): ?>  
                        <span class="error">  <?php echo  $errors['lname']; ?>  </span> <?php endif; ?>  </td></tr>
                        <tr>
                        <td>  <label for="dob"> Date of Birth </label> </td>
                        <td>  <input type="date" name="dob" required > </td></tr>
                        <tr>    
                        <td> <label for="user_name">Username</label> </td>
                        <td>  <input type="text" name="username"  placeholder='Username' required  value="<?php echo htmlspecialchars($_POST['username']??'')?>">  </td></tr>
                        <tr> 
                        <td><label for="email"> Email </label></td>
                        <td> <input type="email" name="email"  value="<?php echo htmlspecialchars($_POST['email']??'')?>"> 
                        <?php if(isset($errors['email'])):?> <span class="error">    <?php echo  $errors['email'];  ?>  </span> <?php endif; ?></td></tr>   
                        <tr>
                        <td> <label for="password"> Password </label> </td>
                        <td> <input type="password" name="password" required >   </td> </tr>
                        <tr> 
                        <td> <label for="Re-password">Re-password</label> </td>
                        <td> <input type="password" name="repassword" required>
                        <?php if (isset($errors['repassword'])): ?>  
                        <span class="error">  <?php echo  $errors['repassword']; ?>  </span> <?php endif; ?> 
                        </td> </tr>
                        <tr>            
                          <td><label for="picture"> &nbsp; Picture </label> </td>
                          <td><input type="file" name="picture" id="picture"> 
                          <?php if(isset($errors['picture'])): ?>
                          <span class="error"> <?php echo $errors['picture']?> </span> <?php endif; ?>
                        </td> </tr>

                        <tr> <td colspan="2"><input type="submit" name="submit"  value="Submit" class="submit"> </td></tr>
                    </table> 
            </form>
                        
            </div>

        <div class="footer">

              <p> &copy; 2025 - <?php  echo  date('Y') ?> </p>
        </div>
    </div>
</body>
</html>



 <!--pattern="[A-Z a-z]"--> 
  <!-- pattern = "[a-z 0-9._%+-]+@[a-z 0-9.-]+ \ . [a-z] {2,4}"  title ="Please enter a valid email " -->
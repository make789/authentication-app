
<?php
         
         session_start(); 
 
         
         if(!isset($_SESSION['username'])){
         
             echo "Please sign in";
             header ("location:../authentication/login.php");
            
         }
         else{ 
         
         //include "authentication/user_log_tracker.php";
         //echo 'Welcome  '. $_SESSION['username'].'  ';
         include '../config/mysqldb.php';
         require_once '../added_features/greeting.php';
          
         }
 
 
         if(isset($_POST['submit'])){
 
             echo 'TEST!'; 
             $first_name = $_POST['fname'];  // name of the input element 
             $last_name = $_POST['lname'];
             $Dob = $_POST['date'];
             $username = $_POST['username'];
             $email = $_POST['email'];
             $pass  = $_POST['pass'];
             $hased_pass = password_hash ($pass, PASSWORD_DEFAULT);
 
    
 
         }
 
         $username = $_SESSION['username']; 
         $user_id = $_SESSION['user_id'];
       //  $img_query = "SELECT * FROM users12 WHERE first_name = '$username'";   
         $img_query = "SELECT * FROM users12 WHERE user_id = '$user_id'";         
         $img_result = $conn->prepare($img_query); 
         $img_result->execute();

         $row = $img_result->fetch(PDO::FETCH_ASSOC);
         $conn=null;
         
 ?>
 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Michael G">
    <title>Home</title>
    <link rel="stylesheet" href="../styles/styles1.css">   
     <script src="../jscripts/validation.js" >   </script>
     <script src="../jscripts/index.js"></script>  
    <script src="https://kit.fontawesome.com/e1ce6f2807.js" crossorigin="anonymous"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Tiro+Gurmukhi&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=Anton&family=Blaka+Hollow&family=Secular+One&family=Tiro+Gurmukhi&display=swap" rel="stylesheet">

</head>

<body id="body" class="body"> 

<div class="containergrid">
    
    <header class="header" id="header">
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
                    
            <li><a href="index.php">Home</a></li> 
          <!--   <li><a href="#">Add Product</a></li>  -->
             <li><a href="add_employee.php">Add Employee</a></li>   
            <li><a href="../authentication/logout.php"> Sign out</a></li> 
        </ul> 

           
            <h1  id="main_title"> <?php echo $greet.' '.$emoji.' '.$_SESSION['username'].'  ' ?> </h1>
             <img class='profile_picture' src="<?php echo $row['user_picture']?>" alt="User Image"> 
           <!-- 'Welcome  '.   --> 
        
        </nav>  

        <div id="sidemenu" class="side-nav">
            
                <a href="#" class="close-btn" onclick="closeSideMenu()"> &times; </a>
                
                
                <ul class="sidelist"> 
                <li><a href="index.php"><i class="fa-solid fa-house-chimney"></i>Home</a></li>
                <li><a href="#"><i class="fa-regular fa-user"></i>Add Product</a></li>
                <li><a href="add_employee.php"><i class="fa-regular fa-user"></i>Add Employee</a></li>
                <li> <a href="../authentication/logout.php"><i class="fa-solid fa-circle-question"></i> Sign out </a></li>  
                </ul>    
                   

                 <!--    
                    <li><a href="mailto:email@gmail.com? subject text"><i class="fa-solid fa-envelope"></i> Contact</a></li>
                    <li><a href="#">More</a>   
                    <ul><li><a href="#"><i class="fa-solid fa-basketball"></i>Sports</a></li> 
                    <li><a href="#"><i class="fa-solid fa-film"></i>Movies</a></li></ul> </li>  
                  </ul> 
                 
    -->

                <ul class="sociallist">
                    <li><a href="#"> <i class="fa-brands fa-instagram" ></i></a></li>
                    <li><a href="#"> <i class="fa-brands fa-facebook"></i></a></li>
                    <li><a href="#"> <i class="fa-brands fa-linkedin"></i></a></li>
                </ul>  
                </div>
    </header>


    <section class="mainsection">   <!-- style="stylesheet" background_image='..styles/images_website/achitecture.jpg' -->

      
            <img src="../styles/images_website/architecture.jpg"  alt="main image" class="main_image">  

             <h2 class="dashboard_header"> WELCOME </h2>   <!--  <center></center> -->

      <!--   <h2> <?php  echo $_SESSION['user_id'];  ?>  </h2>

         <img class='profile_p' src="<?php echo $row['user_picture'] ?>" alt="User Image"> -->
               
             
          
              
        
    </section>

    
        <footer class="footer">

        <p> &copy; &nbsp; 2025 - <?php echo date("Y") ?> Personal Website Template. </p> 

        </footer>


</div> 
</body>
</html>


 
          


<!--

    <form name="actor_input_form"  method="POST" action="<?php echo $_SERVER['PHP_SELF'];?>">    class="form_class" 
          
    <?php   echo $_SESSION['user_id'];    ?>

<fieldset>    
    <label for="first_name"> &nbsp; First Name </label>
    <input type="text" name="fname" placeholder="First_name">
        <br>
        <br>
    <label for="Last_name"> &nbsp; Last Name </label>
    <input type="text" name="lname" placeholder="Last_name">
        <br>
        <br>
    <label for="D.O.B"> &nbsp; Date of Birth </label>
    <input type="date" name="date" id="date">
        <br>
        <br>

    <label for="Last_name"> &nbsp; Username </label>
    <input type="text" name="username" placeholder="Username">

        <br>
        <br>
  <label for="email">  &nbsp;  Email  &nbsp; &nbsp; &nbsp; &nbsp;</label>
  <input type="email" name="date"  id="date"  placeholder="Example@email.com">
        <br>
        <br>
 <label for="password"> &nbsp;  Password &nbsp; </label>
 <input type="password" name="pass" id="pass" placeholder="Password">

      <br>
      <br>

<label for="repassword"> &nbsp; Re-Password </label>
<input type="repassword" name="repass" id="repass" placeholder="Re-Password">     


    <input type="submit" name="submit" value ="Submit" class="button" >
    <br>
    <br>

</fieldset>            


</form>

  -->

        <?php    //while ($row = $img_result->fetch(PDO::FETCH_ASSOC)): ?>   <!---->
           

        <?php //endwhile;?> 
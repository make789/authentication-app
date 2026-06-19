
<?php
      
       // echo 'Members area';

         session_start();  
        if(!isset($_SESSION['username'])){
        
            echo "Please sign in";
            header ("location: ../authentication/login.php");
           
        }
        else{ 
        
        //include "authentication/user_log_tracker.php";
        //echo 'Welcome  '. $_SESSION['username'].'  ';
        include '../config/mysqldb.php';
        require_once '../added_features/greeting.php';
         
        }

        if(isset($_POST['submit'])){

            echo 'TEST!'; 
            $fname = $_POST['fname'];  // name of the input element 
            $lname = $_POST['lname'];
            $dob = $_POST['date'];
            $username = $_POST['username'];
            $email = $_POST['email'];
            $pass  = $_POST['pass'];
            $hased_pass = password_hash ($pass, PASSWORD_DEFAULT);
            $salary = $_POST['salary'];
            

        
 
            $insert_query=$conn->prepare("INSERT INTO employee (first_name, last_name, dob, username, email, password, salary) VALUES
                             (:first_name, :last_name, :dob, :username, :email, :password, :salary)");
                        
            $insert_query->execute(['first_name'=>$fname, 'last_name'=>$lname, 'dob'=>$dob, 'username'=>$username, 'email'=>$email, 'password'=>$hased_pass, 'salary'=>$salary]);

                
            if($insert_query){

                echo 'registered successfuly';
                header('location:../authentication/login.php');
            }

            else
               
              {  echo 'Not Registered';}
                            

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
            <li><a href="add_employee.php">Add Employee</a></li> 
            <!-- <li><a href="#">Add Product</a></li>  -->
            <li><a href="../authentication/logout.php"> Sign out</a></li> 
            <h1  id="main_title" >  <?php echo $greet.' '.$emoji.' '.$_SESSION['username'].'  ' ?>  </h1> 
            <img class='profile_picture' src="<?php echo $row['user_picture']?>" alt="User Image">   

        </nav>  

        <div id="sidemenu" class="side-nav">
                <a href="#" class="close-btn" onclick="closeSideMenu()"> &times; </a>
                
                
                <ul class="sidelist"> 
                <li><a href="index.php"><i class="fa-solid fa-house-chimney"></i>Home</a></li>
                <li><a href="add_employee.php">Add Employee</a></li> 
               <!-- <li><a href="#"><i class="fa-regular fa-user"></i>Add Product</a></li>  -->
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


    <section class="mainsection">

             <h2 class="main_header"> Add Employee </h2>

    <form name="actor_input_form"  method="POST" action="<?php echo $_SERVER['PHP_SELF'];?>">   <!-- class="form_class" -->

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
                      <input type="email" name="email"  id="email"  placeholder="Example@email.com">
                            <br>
                            <br>
                     <label for="password"> &nbsp;  Password &nbsp; </label>
                     <input type="password" name="pass" id="pass" placeholder="Password">
                   
                          <br>
                          <br>

                    <label for="repassword"> &nbsp; Re-Password </label>
                    <input type="password" name="repass" id="repass" placeholder="Re-Password">     
                         <br>
                         <br>
                        
                    <label for="salary"> &nbsp; Salary </label>
                    <input type="currency" name="salary" placeholder="$">
                     
                          <br>
                        <input type="submit" name="submit" value ="Submit" class="button" >
                        <br>
                        <br>


                </fieldset>            

                
       </form>
    
    
    </section>

    
        <footer class="footer">

        <p> &copy; &nbsp; 2025 - <?php echo date("Y") ?> Personal Website Template. </p> 

        </footer>


</div> 
</body>
</html>


 
          

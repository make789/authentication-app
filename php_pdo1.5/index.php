<?php

session_start(); 



echo 'Members area';

if(!isset($_SESSION['username'])){

    echo "Please sign in";
    header ("location: authentication/login.php");
   
}
else{ 

//include "authentication/user_log_tracker.php";
echo 'Welcome  '. $_SESSION['username'].'  ';
 
}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 <button> <a href="authentication/logout.php"><i class="fa-solid fa-circle-question"></i>sign out </a> </button>
</body>
</html>
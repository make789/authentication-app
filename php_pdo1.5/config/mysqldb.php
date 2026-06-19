<?php
  
$host = 'localhost';
$port = '3306';
$dbname = 'authentication1';
$username ='root';  //  mike12
$password ='M12345';

try{

$dsn = "mysql: host=$host; port=$port; dbname=$dbname";   
$conn = new PDO($dsn, $username);   //, $password
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//echo 'Connected successfuly';
//var_dump($conn);
 
}
 catch(PDOExecption $e){

    die("connection failed:". $e->getMessage());
    echo 'Database server not connected';
}



/**/
  /*  phpinfo(); 
  print_r(PDO::getAvailableDrivers()); */
 
?>




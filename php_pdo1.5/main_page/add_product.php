<?php 
    require_once '../config/mysqldb.php';
    

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel='stylesheet' href='../styles/styles1.css'>
    <title> Add product</title>
</head>
<body>

      <div class="containergrid">


       <header class="header"> </header>
       <section class="mainsection">

         <form action="#"  method="POST" class="register_product_form" >


               <label for="product_name"> Product name </label>
               <input type="text" name='item_name' placeholder='Product Name'> </input>
               <br> <br>

               <label for="product_origin"> Product Origin </label>
               <input type="text" name='item_origin' placeholder='Product Origin'> </input>
               <br> <br>
               
<!--
               <label for="man_date"> Manufacturing date </label>
               <input type="date" name='dob'> 
               <br> <br>

               <label for="man_date"> Expiring date </label>
               <input type="date" name='dob'> 
               <br> <br>
-->
               <label for="weight"> Weight </label>
               <input type="number" name='weight'  min='0.00' step='0.01' placeholder ='weight'> 
               <br> <br>

               <label for="length"> Length </label>
               <input type="number" name='length'  min='0.00' step='0.01' placeholder ='length'> 
               <br> <br>

               <label for="unit_price"> Unit price </label>
               <input type="number" name='price'  min='0.00' step='0.01' placeholder ='$'> 
               <br> <br>
                
               
               

               <button type='submit' class='button' name='sbmit'> Submit </button>  <center> </center>

         </form> 

       </section>

    <footer class="footer">

    <p> &copy; &nbsp; 2025 - <?php echo date("Y") ?>  </p> 

    </footer>

      </div>

    
</body>
</html>
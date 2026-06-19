<?php
 

 header('Content-Type: text/html; charset=utf-8');

date_default_timezone_set('America/New_York'); //     'Africa/Cairo'

$hour= date('H');
$greet ='';
$emoji='';    
   

    if($hour>=5 && $hour < 12){

        $greet = 'Good Morning!';
        $emoji= '&#127774;';
    }
    else if($hour>=12 && $hour < 17){

         $greet= 'Good Afternoon!';  
         $emoji= '&#9728;';
    }
    else if($hour>=17 && $hour < 21){

        $greet= 'Good Evening!';
        $emoji= '&#127751;';
   }
    else {

          $greet= 'Good Night!';
          $emoji= '&#127747;';
    }

     // echo $greet.$hour.$emoji;

      return $greet;



?>

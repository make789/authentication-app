 function login_form_validation(){

   let username = document.forms["login_form"] ["username"].value;
   let password = document.forms ["login_form"] ["password"].value;



   if(username == ""){

        alert ("Enter Username:");
        return false;
   }


     
   

   if(password == ""){

        alert ("Enter Password :");
        return false;
   }
 }


 /*---------------------------------- user registration form ---------------------------------------------- */

 function registration_form_validation(){
  

    let finame = document.forms["user_form"] ["fname"].value;
    let lname = document.forms["user_form"] ["lname"].value;
    let dob = document.forms["user_form"] ["dob"].value;
    let username = document.forms["user_form"] ["username"].value;
    let email = document.forms["user_form"] ["email"].value;
    let pass = document.forms["user_form"] ["password"].value;
    let repass = document.forms["user_form"] ["repassword"].value;
     

     if(finame == ""){
          
          alert("Enter First name");
          return false;
          
     }


     if(lname == ""){
          
          alert("Enter Last name:");
          return false;
     }

     if(dob == ""){
          
          alert("Enter date of birth:");
          return false;
     }

     if(username == ""){
          
          alert("Enter Username: ");
          return false;
     }

     if(email == ""){
          
          alert("Enter email address: ");
          return false;
     }

     if(pass != repass){

          alert("The passwords did't match!");
          return false;
     }
     

     if(pass == repass){

          alert("The passwords match");
          return true;
     }
   
/*
     if(pass==""){

          alert ("Enter Password :");
          return false;
     }

     */ 
 }  
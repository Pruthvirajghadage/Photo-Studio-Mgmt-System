<?php

$card_number=$_POST['card_number'];
$cvv=$_POST['cvv'];
$name_on_card=$_POST['name_on_card'];
$Enter_Amount=$_POST['Enter_Amount'];


if(!empty($card_number) &&  !empty($cvv) && !empty($name_on_card) && !empty($Enter_Amount))

$host="localhost";
$dbusername="root";
$dbpass="";
$dbname="photostudio";                                  

     $con = new mysqli($host, $dbusername, $dbpass, $dbname, 3307);

 

  if(mysqli_connect_error()){
     
    die('connection failed('.mysqli_connect_error().')'.mysqli_connect_error());
  }
  
  else
  {
     
           $insert="insert into payment(card_number,cvv,name_on_card,Enter_Amount)values('$card_number','$cvv','$name_on_card','$Enter_Amount')";

           if($con->query($insert)) 
           {
             echo'<script>alert(" Payment done successfully...")</script>';
             include "thankyou.html";
           }
           else
           {
             echo "Error: " .$insert ."<br>" .$con->error;
           }

           $con->close();
          }

  
  ?>
<?php

   




 if(isset($_GET['page'])){
    $page =$_GET['page'];

    if($page == "home"){
       include("pages/home.php");
    }elseif($page == "blog"){
      include("pages/blog.php");
    }elseif($page == "contact"){
      include("pages/contact.php");
    }elseif($page == "icecream"){
      include("pages/icecream.php");
    }
        
   
 }else{
     include("pages/home.php");
 }








?>
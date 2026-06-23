<?php 
    if(isset($_GET['x']) && $_GET['x']=='Home'){
      $page = "home.php";
      include "main.php";
    }elseif(isset($_GET['x']) && $_GET['x']=='Order'){
      $page = "order.php";
      include "main.php";
    }elseif(isset($_GET['x']) && $_GET['x']=='User'){
      $page = "user.php";
      include "main.php";
    }elseif(isset($_GET['x']) && $_GET['x']=='Menu'){
      $page = "menu.php";
      include "main.php";
    }elseif(isset($_GET['x']) && $_GET['x']=='Customer'){
      $page = "customer.php";
      include "main.php";
    }elseif(isset($_GET['x']) && $_GET['x']=='Report'){
      $page = "report.php";
      include "main.php";
    }elseif(isset($_GET['x']) && $_GET['x']=='Login'){
      include "login.php";
    }elseif(isset($_GET['x']) && $_GET['x']=='Logout'){
      include "proses/proses_logout.php";
    }else{
      $page = "home.php";
      include "main.php";
    }
    ?>
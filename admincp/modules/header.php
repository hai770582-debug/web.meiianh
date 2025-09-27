<?php

session_start();


if(isset($_GET['action']) && isset($_GET['dangxuat']) && $_GET['dangxuat']==1){
    unset($_SESSION['dangnhap']);
    header('Location:login.php');
    exit();
}

   
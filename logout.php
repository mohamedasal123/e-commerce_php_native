<?php 
include "admin/func/conn.php";
session_start();
if(isset($_SESSION['id'])){
     $user_id = $_SESSION['id'];
     $sql = "UPDATE users SET remember_token = NULL WHERE id = '$user_id'";
     $conn->query($sql);
}
if(isset($_COOKIE['remember_token'])){
    setcookie('remember_token', '', time() - 3600, "/");
}

session_unset();
session_destroy();
header("Location: login.php");
exit();


?>
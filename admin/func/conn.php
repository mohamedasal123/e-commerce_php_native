<?php 
$server = "localhost" ; 
$user="root" ; 
$pass="" ; 
$db = "fire" ; 

$conn = new mysqli($server, $user , $pass , $db) ; 

if(!$conn) { 
    die('server drop') ; 
}


?>
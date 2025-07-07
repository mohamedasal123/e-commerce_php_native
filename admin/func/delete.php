<?php

include "conn.php" ; 
$id = $_GET['id'] ; 
$delet = "DELETE FROM product WHERE id = '$id'" ; 
$conn->query($delet) ; 
header("location:../products.php") ; 

?>
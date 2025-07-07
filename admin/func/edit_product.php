<?php 
include "conn.php"; 

$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price']; 
$count = $_POST['count']; 
$des = $_POST['des']; 
$cat = $_POST['cat']; 
$brand = $_POST['brand']; 

$image = ""; 
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $image = time() . rand(10, 100000) . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../images/" . $image);

    $update = "UPDATE product SET 
        name = '$name', 
        price = '$price', 
        count = '$count', 
        des = '$des', 
        cat = '$cat', 
        brand = '$brand', 
        image = '$image'
        WHERE id = '$id'";
} else {
    $update = "UPDATE product SET 
        name = '$name', 
        price = '$price', 
        count = '$count', 
        des = '$des', 
        cat = '$cat', 
        brand = '$brand' 
        WHERE id = '$id'";
}
$conn->query($update);  
header("location:../products.php");
?>

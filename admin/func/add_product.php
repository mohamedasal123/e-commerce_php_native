<?php 


// echo "<pre>" ; 
// print_r($_FILES); 


$name  = $_POST['name'] ; 
$price = $_POST['price'] ; 
$count = $_POST['count'] ;
$des = $_POST['des'] ; 
$cat = $_POST['cat'] ;
$brand = $_POST['brand'] ; 


// add image  

$img_name = $_FILES['image']['name'] ; 
$tmp_img = $_FILES['image']['tmp_name'] ; 
$size_img = $_FILES['image']['size'] ; 

$exp = explode('.' , $img_name)  ; 
$end = end($exp) ; 

$allow = ['jpg'  , 'png' , 'jpeg'] ; 
if(!in_array($end ,$allow)){
echo "<div class='alert alert-primary' role='alert'>
  the image not jpg or png or jpeg
</div>"  ; 

} 

if($size_img > 10000){ 
echo "<div class='alert alert-primary' role='alert'>
  the size of image very big 
</div>"  ; 
}

$img_new  = time().rand(0 , 10000).$img_name ; 
rename($tmp_img , "../images/".$img_new) ; 
include "conn.php" ; 
$insert = "INSERT INTO product (name, price, image, count, des, cat, brand)
           VALUES ('$name', $price, '$img_new', $count, '$des', '$cat', '$brand')";
$res  = $conn->query($insert) ; 

if($res){
header("location:../products.php") ; 
}else{
echo "<div class='alert alert-primary' role='alert'>
  some thing is wrong 
</div>"  ; 
}




?>
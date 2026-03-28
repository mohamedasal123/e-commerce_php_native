<?php
header("Content-Type: application/json");

if (!isset($_POST['name'])) {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit();
}

$name  = $_POST['name'];
$price = $_POST['price'];
$count = $_POST['count'];
$des   = $_POST['des'];
$cat   = $_POST['cat'];
$brand = $_POST['brand'];

$images_uploade = [];

if (isset($_FILES['image'])) {
    $imgName    = $_FILES['image']['name'];
    $temp_img   = $_FILES['image']['tmp_name'];
    $imgSize    = $_FILES['image']['size'];
    $img_errors = $_FILES['image']['error'];

    foreach ($imgName as $key => $img) {
        if (empty($img) || $img_errors[$key] != 0) {
            echo json_encode(["status" => "error", "message" => "Image ($img) is required or has upload errors"]);
            exit();
        }
        $exp = explode('.', $img);
        $end = strtolower(end($exp));
        $allow = ['jpg', 'png', 'jpeg'];
        
        if (!in_array($end, $allow)) {
            echo json_encode(["status" => "error", "message" => "Image ($img) type not allowed. Only JPG, PNG, JPEG."]);
            exit();
        }
        if ($imgSize[$key] > 2000000) {
            echo json_encode(["status" => "error", "message" => "Image ($img) is too big. Max size is 2MB."]);
            exit();
        }
        
        $img_new = time() . rand(0, 10000) . $key . "." . $end;
        if (move_uploaded_file($temp_img[$key], "../images/" . $img_new)) {
            $images_uploade[] = $img_new;
        }
    }
    
    $images = implode(',', $images_uploade);
    include "conn.php";
    
    $insert = "INSERT INTO product (name, price, image, count, des, cat, brand) 
               VALUES ('$name', '$price', '$images', '$count', '$des', '$cat', '$brand')";
    $res = $conn->query($insert);
    
    if ($res) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database error: something went wrong"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "No images provided"]);
}

// header("Content-Type: application/json");
// // echo "<pre>" ; 
// // print_r($_FILES['image']) ; 
// $name  = $_POST['name'];
// $price = $_POST['price'];
// $count = $_POST['count'];
// $des = $_POST['des'];
// $cat = $_POST['cat'];
// $brand = $_POST['brand'];
// // add image 
// $images_uploade = [];
// if (isset($_FILES['image'])) {
//   $imgName = $_FILES['image']['name'];
//   $temp_img = $_FILES['image']['tmp_name'];
//   $imgSize = $_FILES['image']['size'];
//   $img_errors = $_FILES['image']['error'];


//   foreach ($imgName as $key => $img) {
//     // print_r($img) ;
//     //  print_r($temp_img[$key]) ; 
//     if (empty($img) || $img_errors[$key] != 0) {
//       echo json_encode(["status" => "error", "message" => "Image ($img) is required and must be uploaded successfully"]);
//       exit();
//     }
//     $exp = explode('.', $img);
//     // print_r($exp) ; 
//     $end = strtolower(end($exp));
//     // print_r($end) ;
//     $allow = ['jpg', 'png', 'jpeg'];
//     if (!in_array($end, $allow)) {
//       echo "<div class='alert alert-danger'>Image ($img) type not allowed</div>";
//       continue;
//     }
//     if ($imgSize[$key] > 2000000) {
//       echo "<div class='alert alert-danger'>Image ($img) is too big</div>";
//       continue;
//     }
//     $img_new = time() . rand(0, 10000) . $key . "." . $end;
//     if (move_uploaded_file($temp_img[$key], "../images/" . $img_new)) {
//       $images_uploade[] = $img_new;
//     }
//   }
//   $images = implode(',', $images_uploade);
//   include "conn.php";
//   $insert = "INSERT INTO product (name, price, image, count, des, cat, brand) 
//   VALUES ('$name', '$price', '$images', '$count', '$des', '$cat', '$brand')";
//   $res = $conn->query($insert);
//   if ($res) {
//     echo json_encode(["status" => "success"]);
//   } else {
//     echo  json_encode(["status" => "error", "message" => "Some thing is wrong"]);
//   }
// }


// // echo "<pre>" ; 
// // print_r($_FILES); 


// $name  = $_POST['name'] ; 
// $price = $_POST['price'] ; 
// $count = $_POST['count'] ;
// $des = $_POST['des'] ; 
// $cat = $_POST['cat'] ;
// $brand = $_POST['brand'] ; 


// // add image  

// $img_name = $_FILES['image']['name'] ; 
// // print_r($img_name) ; 
// $tmp_img = $_FILES['image']['tmp_name'] ; 
// $size_img = $_FILES['image']['size'] ; 
// $images = [] ; 

// $exp = explode('.' , $img_name)  ; 
// $end = end($exp) ; 

// $allow = ['jpg'  , 'png' , 'jpeg'] ; 
// if(!in_array($end ,$allow)){
// echo "<div class='alert alert-primary' role='alert'>
//   the image not jpg or png or jpeg
// </div>"  ; 

// } 

// if($size_img > 10000){ 
// echo "<div class='alert alert-primary' role='alert'>
//   the size of image very big 
// </div>"  ; 
// }

// $img_new  = time().rand(0 , 10000).$img_name ; 
// rename($tmp_img , "../images/".$img_new) ; 
// include "conn.php" ; 
// $insert = "INSERT INTO product (name, price, image, count, des, cat, brand)
//            VALUES ('$name', $price, '$img_new', $count, '$des', '$cat', '$brand')";
// $res  = $conn->query($insert) ; 

// if($res){
// header("location:../products.php") ; 
// }else{
// echo "<div class='alert alert-primary' role='alert'>
//   some thing is wrong 
// </div>"  ; 
// }

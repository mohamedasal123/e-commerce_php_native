<?php
include "conn.php";

$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];
$count = $_POST['count'];
$des = $_POST['des'];
$cat = $_POST['cat'];
$brand = $_POST['brand'];


$image_names = [];


if (isset($_FILES['image']['name'][0]) && !empty($_FILES['image']['name'][0])) {
    $stmt = $conn->prepare("SELECT image FROM product WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $old_product = $result->fetch_assoc();
    $old_images = explode(',', $old_product['image']);

    
    foreach ($old_images as $old_img) {
        if (!empty($old_img) && file_exists("../images/" . $old_img)) {
            unlink("../images/" . $old_img);
        }
    }

    $total_files = count($_FILES['image']['name']);


    for ($i = 0; $i < $total_files; $i++) {

        $img_name = $_FILES['image']['name'][$i];
        $img_tmp  = $_FILES['image']['tmp_name'][$i];


        $new_img_name = time() . $i . $img_name;


        if (move_uploaded_file($img_tmp, "../images/" . $new_img_name)) {

            $image_names[] = $new_img_name;
        }
    }


    $final_images = implode(',', $image_names);


    $update = "UPDATE product SET 
        name = '$name', 
        price = '$price', 
        count = '$count', 
        des = '$des', 
        cat = '$cat', 
        brand = '$brand', 
        image = '$final_images' 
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

if ($conn->query($update)) {
    header("location: ../products.php");
    // echo json_encode(['status' => 'success', 'message' => 'Product updated successfully']);
} else {
   echo "Error updating product: " . $conn->error;
// echo json_encode(['status' => 'error', 'message' => 'Failed to update product']);
}

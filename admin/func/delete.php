<?php

include "conn.php";

// معالجة طلبات الـ AJAX (سواء حذف مفرد أو جماعي)
if (isset($_POST['ajax_delete'])) {
    header('Content-Type: application/json'); // إخبار المتصفح أن الرد سيكون JSON
    
    // حالة الحذف الجماعي (Bulk Delete)
    if (isset($_POST['bulk_delete']) && $_POST['bulk_delete'] == 'true') {
        if (!empty($_POST['ids']) && is_array($_POST['ids'])) {
            // تنظيف البيانات (التأكد من أن جميع القيم أرقام)
            $ids = array_map('intval', $_POST['ids']);
            $ids_string = implode(',', $ids);
            
            $query = "DELETE FROM product WHERE id IN ($ids_string)";
            
            if ($conn->query($query)) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No products selected']);
        }
    } 
    // حالة الحذف المفرد (Single Delete)
    else if (isset($_POST['id'])) {
        $id = intval($_POST['id']); // تنظيف الـ ID
        $query = "DELETE FROM product WHERE id = $id";
        
        if ($conn->query($query)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request data']);
    }
    
    exit(); // إيقاف تنفيذ السكريبت هنا حتى لا يكمل للأسفل
}

// ---------------------------------------------------------
// هذا الجزء سيعمل فقط في حالة الطلبات العادية (بدون AJAX)
// (تركته لك كـ Fallback في حال احتجته في مكان آخر بالمشروع)
// ---------------------------------------------------------

if (isset($_POST['ids'])) {
    $ids = array_map('intval', $_POST['ids']);
    $ids_string = implode(',', $ids);
    $query = "DELETE FROM product WHERE id IN ($ids_string)";
    $conn->query($query);
} elseif (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM product WHERE id = $id";
    $conn->query($query);
}

header("location:../products.php");
exit();
// include "conn.php";

// if (isset($_POST['ajax_delete'])) {
//     $id = $_POST['id'];
//     $query = "DELETE FROM product WHERE id = '$id'";
    
//     if ($conn->query($query)) {
//         echo json_encode(['status' => 'success']);
//     } else {
//         echo json_encode(['status' => 'error', 'message' => $conn->error]);
//     }
    
//     exit(); 
// }

// if (isset($_POST['ids'])) {
//     $ids = implode(',', $_POST['ids']);
//     $query = "DELETE FROM product WHERE id IN ($ids)";
//     $conn->query($query);
// } elseif (isset($_GET['id'])) {
//     $id = $_GET['id'];
//     $query = "DELETE FROM product WHERE id = '$id'";
//     $conn->query($query);
// }

// header("location:../products.php");

?>
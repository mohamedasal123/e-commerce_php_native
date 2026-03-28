<?php
include "func/conn.php"; 
include "include/header.php";
include "include/nav.php"; 
include "include/slide.php"; 

$msg = ""; 
$can_add = false; 


if(isset($_GET['id'])){
    $id = $_GET['id']; 

 
    $check_sql = "SELECT * FROM admins WHERE id = $id";
    $result = $conn->query($check_sql);

    if($result && $result->num_rows > 0){
        $current_user = $result->fetch_assoc();
        
       
        if($current_user['username'] == 'ahmed' || $current_user['email'] == 'ahmed@gmail.com'){
            $can_add = true; 
        }
    }
}


if($can_add && $_SERVER['REQUEST_METHOD'] == "POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    

   

    
    $sql_insert = "INSERT INTO admins (username, email, password , pr) VALUES ('$name', '$email', '$pass' , 2)";
    
    if($conn->query($sql_insert)){
        $msg = "<div class='alert alert-success'>تم إضافة الأدمن بنجاح</div>";
    } else {
        $msg = "<div class='alert alert-danger'>خطأ: " . $conn->error . "</div>";
    }
}
?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><em class="fa-brands fa-free-code-camp"></em></a></li>
            <li class="active">Admins</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Add New Admin</h1>
        </div>
        
        <div class="container mt-4">
            
            <?php echo $msg; ?>

            <?php 
           
            if($can_add): 
            ?>
              

                <form method="POST"  action="">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" name="add_admin" style="margin-top:10px;" class="btn btn-primary">
                        Add Admin
                    </button>
                </form>

            <?php else: ?>
                <div class="d-flex justify-content-center" style="position:fixed; top: 200px;width:2000px">
                   <div class="alert alert-danger text-center" role="alert" style="width: 50%;">
                        <h4 class="alert-heading">No Permission!</h4>
                            <p>Sorry, you do not have permission to access this page.</p>
                              <hr>
                          <p class="mb-0">The account with permission is: (ahmed@gmail.com).</p>
                          </div>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>
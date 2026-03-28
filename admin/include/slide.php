<?php 
   include_once "func/conn.php"; 
   
   if (session_status() === PHP_SESSION_NONE) {
       session_start();
   }

   $admin_id = ""; 

   if(isset($_SESSION['user'])){
       $username = $_SESSION['user'];

       $sql_get_id = "SELECT id FROM admins WHERE username = '$username'";
       $result = $conn->query($sql_get_id);

       if($result && $result->num_rows > 0){
           $row = $result->fetch_assoc();
           $admin_id = $row['id'];
       }
   }
?>
<div id="sidebar-collapse" class="col-sm-3 col-lg-2 sidebar">
    <div class="profile-sidebar">
        <div class="clear"></div>
    </div>
    <div class="divider"></div>
    <form role="search">
        <div class="form-group">
            <input type="text" class="form-control" placeholder="Search">
        </div>
    </form>
    <ul class="nav menu">
        <li class="active"><a href="index.php"><em class="fa fa-dashboard">&nbsp;</em> Dashboard</a></li>
        <li><a href="products.php"><em class="fa fa-calendar">&nbsp;</em> products</a></li>
        <li><a href="add_admin.php?id=<?= $admin_id  ?>">
            <em class="fa fa-power-off">&nbsp;</em> Add Admin
        </a></li>
        <li><a href="logout.php"><em class="fa fa-power-off">&nbsp;</em> Logout</a></li>
    </ul>
</div>
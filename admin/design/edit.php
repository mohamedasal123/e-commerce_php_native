<?php
$id = $_GET['id'] ; 
$select_pro = "SELECT * FROM product WHERE id='$id'"  ;
$res = $conn->query($select_pro) ; 
$product = $res->fetch_assoc() ; 



?>



<div class="container">
    <div class=""></div>
    <h2>Edit Product</h2> 
    <form action="func/edit_product.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $product['id'] ; ?>" >

        <div class="form-group">
            <label for="">Name : </label> 
            <input type="text" name="name" class="form-control" value="<?= $product['name'] ; ?>" required> 
        </div>
        <div class="form-group">
            <label for="">price : </label> 
            <input type="number" name="price" class="form-control" value="<?= $product['price'] ; ?>" required> 
        </div>
        <div class="form-group">
            <label for="">images : </label> 
            <img src="images/<?= $product['image'] ;?>" style="height:80px;width:80px;">
            <input type="file" name="image" class="form-control" > 
        </div>
        <div class="form-group">
            <label for="">count : </label> 
            <input type="number" name="count" class="form-control" value="<?= $product['count']  ;?>" required> 
        </div>
        <div class="form-group">
            <label for="">description : </label> 
            <input type="text" name="des" class="form-control" value="<?= $product['des'] ; ?>" required> 
        </div>
        <div class="form-group">
            <label for="">cat : </label> 
            <select class="form-control" aria-label="Default select example" name="cat">
    <?php 
      $select = "SELECT * FROM cat" ; 
      $res = $conn->query($select) ; 
      foreach($res as $option){?>
      <option value="<?= $option['id'] ; ?>"><?= $option['name'] ; ?></option>      
      <?php
      }
    ?>
</select>
           
        </div>
              <div class="form-group">
            <label for="">brand : </label> 
            <select class="form-control" aria-label="Default select example" name="brand">
    <?php 
      $select = "SELECT * FROM brand" ; 
      $res = $conn->query($select) ; 
      foreach($res as $option){?>
      <option value="<?= $option['id'] ; ?>"><?= $option['name'] ; ?></option>      
      <?php
      }
    ?>
</select>
        </div>
 
        <button type="submit" class="btn btn-info">Edit</button>
        <a href="products.php" class="btn btn-danger">cancel</a>
        




    </form>
</div>
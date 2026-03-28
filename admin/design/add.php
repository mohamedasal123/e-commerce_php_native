<?php
if (!isset($conn)) {
    require_once 'func/conn.php';
}
?>
<form class="form" id="addProductForm" action="func/add_product.php" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Name</label>
        <input type="text" class="form-control" name="name" placeholder="" required>
    </div>
    <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">price</label>
        <input type="number" class="form-control" name="price" placeholder="price" required>
    </div>
    <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Image : </label>
        <input type="file" class="form-control" name="image[]" multiple placeholder="">
    </div>
    <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">count </label>
        <input type="text" class="form-control" name="count" placeholder="" required>
    </div>
    <div class="mb-3">
        <label for="exampleFormControlTextarea1" class="form-label">Description : </label>
        <textarea class="form-control" name="des" rows="3" required></textarea>
    </div>
    <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Cat : </label>
        <select class="form-control" aria-label="Default select example" name="cat" required>
            <?php 
            $select = "SELECT * FROM cat"; 
            $res = $conn->query($select); 
            foreach($res as $option){ ?>
                <option value="<?= $option['id']; ?>"><?= htmlspecialchars($option['name']); ?></option>      
            <?php } ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Brand : </label>
        <select class="form-control" aria-label="Default select example" name="brand" required>
            <?php 
            $select = "SELECT * FROM brand"; 
            $res = $conn->query($select); 
            foreach($res as $option){ ?>
                <option value="<?= $option['id']; ?>"><?= htmlspecialchars($option['name']); ?></option>      
            <?php } ?>
        </select>
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary mx-5 my-3">Add Data</button>
    </div>
</form>
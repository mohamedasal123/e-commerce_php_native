<?php
if (!isset($conn)) {
    require_once '../func/conn.php';
}
$id = $_GET['id'];
$select_pro = "SELECT * FROM product WHERE id='$id'";
$res = $conn->query($select_pro);
$product = $res->fetch_assoc();
?>

<div class="container">
    <h2>Edit Product</h2>
    <form id="editProductForm" action="func/edit_product.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $product['id']; ?>">

        <div class="form-group">
            <label>Name : </label>
            <input type="text" name="name" class="form-control" value="<?= $product['name']; ?>" required>
        </div>
        <div class="form-group">
            <label>Price : </label>
            <input type="number" name="price" class="form-control" value="<?= $product['price']; ?>" required>
        </div>

        <div class="form-group">
            <label>Current Images:</label><br>
            <?php
            $db_image = $product['image'];
            $image_array = explode(',', $db_image);
            foreach ($image_array as $show_image) {
                if (!empty($show_image)) {
            ?>
                    <img src="images/<?= $show_image; ?>" style="height:80px;width:80px; margin: 5px; border:1px solid #ddd;">
            <?php }
            } ?>

            <label class="d-block mt-2">Upload New Images (Updates will replace old ones):</label>
            <input type="file" name="image[]" class="form-control" multiple>
        </div>
        <div class="form-group">
            <label>Count : </label>
            <input type="number" name="count" class="form-control" value="<?= $product['count']; ?>" required>
        </div>
        <div class="form-group">
            <label>Description : </label>
            <input type="text" name="des" class="form-control" value="<?= $product['des']; ?>" required>
        </div>
        <div class="form-group">
            <label>Category : </label>
            <select class="form-control" name="cat">
                <?php
                $select = "SELECT * FROM cat";
                $res = $conn->query($select);
                foreach ($res as $option) {
                    $selected = ($option['id'] == $product['cat']) ? 'selected' : '';
                ?>
                    <option value="<?= $option['id']; ?>" <?= $selected ?>><?= $option['name']; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <label>Brand : </label>
            <select class="form-control" name="brand">
                <?php
                $select = "SELECT * FROM brand";
                $res = $conn->query($select);
                foreach ($res as $option) {
                    $selected = ($option['id'] == $product['brand']) ? 'selected' : '';
                ?>
                    <option value="<?= $option['id']; ?>" <?= $selected ?>><?= $option['name']; ?></option>
                <?php } ?>
            </select>
        </div>

        <button type="submit" class="btn btn-info">Edit</button>
        <a href="products.php" class="btn btn-danger">Cancel</a>

    </form>
</div>
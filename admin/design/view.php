<?php
$products = "SELECT COUNT(*) AS total FROM product";
$res_total = $conn->query($products);
$total_prodcut = $res_total->fetch_assoc()['total'];
$limit = 3;
$total_pages = ceil($total_prodcut / $limit);

if ($total_pages == 0) $total_pages = 1;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

if ($page < 1) {
    header("location: ../products.php?page=1");
    exit();
} else if ($page > $total_pages) {
    header("location: ../products.php?page=$total_pages");
    exit();
}

$select_product = "SELECT product.* , 
cat.name AS cat_name , 
brand.name AS brand_name 
FROM product 
JOIN cat ON product.cat=cat.id
JOIN brand ON product.brand=brand.id order by product.id desc
LIMIT $limit OFFSET $offset";

$res_product = $conn->query($select_product);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', sans-serif;
        }

        .card-box {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-top: 20px;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            border-top: none;
            border-bottom: 2px solid #eee;
            color: #555;
            font-size: 1.1rem;
            text-transform: uppercase;
            font-weight: 700;
            padding: 15px;
        }

        .table tbody td {
            vertical-align: middle;
            color: #333;
            font-size: 1.15rem;
            padding: 15px;
            font-weight: 500;
        }

        .img-thumbnail-custom {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
            transition: 0.2s;
            margin-right: 5px;
            margin-bottom: 5px;
        }

        .img-thumbnail-custom:hover {
            transform: scale(1.5);
            z-index: 100;
            position: relative;
            cursor: zoom-in;
        }

        .action-icon {
            font-size: 1.3rem;
        }

        .form-check-input {
            width: 1.3em;
            height: 1.3em;
            margin-top: 0;
            cursor: pointer;
        }

        .pagination {
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        .pagination>li>a {
            border: none;
            margin: 0 5px;
            border-radius: 10px !important;
            color: #555;
            font-weight: 700;
            padding: 12px 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }

        .pagination>li>a:hover {
            background-color: #f0f0f0;
            color: #333;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }

        .pagination>.active>a,
        .pagination>.active>a:hover,
        .pagination>.active>a:focus {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: white;
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.4);
            transform: scale(1.05);
        }

        .pagination>.disabled>a,
        .pagination>.disabled>a:hover,
        .pagination>.disabled>a:focus {
            background-color: #f9f9f9;
            color: #ccc;
            box-shadow: none;
            cursor: not-allowed;
            transform: none;
        }

        .btn-outline-custom {
            background-color: transparent;
            border: 1px solid #ccc;
            transition: 0.3s;
        }

        .btn-outline-custom:hover {
            background-color: #f8f9fa;
        }

        .text-primary-custom {
            color: #0d6efd;
        }

        .text-danger-custom {
            color: #dc3545;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="card-box">
            <form action="../func/delete.php" method="POST" id="bulkDeleteForm">
                <div class="clearfix" style="margin-bottom: 20px;">
                    <h3 class="pull-left text-dark" style="font-weight: bold; margin-top: 0;">
                        <i class="fas fa-layer-group" style="margin-right: 8px;"></i> Products
                    </h3>
                    <div class="pull-right">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addModal">Add New</button>
                        <button type="button" class="btn btn-default btn-outline-custom text-danger-custom" style="padding: 8px 16px;" data-toggle="modal" data-target="#deleteModal" id="deleteBtn" disabled>
                            <i class="fas fa-trash-alt action-icon"></i>
                        </button>
                    </div>
                </div>

                <div class="table-responsive" id="productTable">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th style="width: 50px;"><input type="checkbox" class="form-check-input" id="selectAll"></th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Image</th>
                                <th>Stock</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Brand</th>
                                <th class="text-center" style="width: 180px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($res_product && $res_product->num_rows > 0) {
                                foreach ($res_product as $product) { ?>
                                    <tr id="product-row-<?= $product['id']; ?>">
                                        <td>
                                            <input type="checkbox" name="ids[]" value="<?= $product['id']; ?>" class="form-check-input item-checkbox">
                                        </td>
                                        <td style="font-weight: bold;"><?= $product['name']; ?></td>
                                        <td class="text-success" style="font-weight: bold; font-size: 1.25rem;">$<?= $product['price']; ?></td>
                                        <td>
                                            <div style="display: flex; flex-wrap: wrap;">
                                                <?php
                                                $imgs = explode(',', $product['image']);
                                                foreach ($imgs as $img_file) {
                                                    if (!empty($img_file)) {
                                                        echo "<img src='images/$img_file' class='img-thumbnail-custom' alt='img'>";
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="label <?= $product['count'] > 0 ? 'label-success' : 'label-danger' ?>" style="font-size: 14px; padding: 6px 8px; border-radius: 4px;">
                                                <?= $product['count']; ?>
                                            </span>
                                        </td>
                                        <td class="text-muted" title="<?= $product['des']; ?>">
                                            <?= mb_strimwidth($product['des'], 0, 30, "..."); ?>
                                        </td>
                                        <td><span class="label label-default" style="font-size: 13px; padding: 6px 8px; background-color: #f8f9fa; color: #212529; border: 1px solid #ddd; border-radius: 4px;"><?= $product['cat_name']; ?></span></td>
                                        <td><span class="label label-default" style="font-size: 13px; padding: 6px 8px; background-color: #f8f9fa; color: #212529; border: 1px solid #ddd; border-radius: 4px;"><?= $product['brand_name']; ?></span></td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="?action=edit&id=<?= $product['id']; ?>" class="btn btn-default btn-outline-custom text-primary-custom" style="padding: 8px 16px;">
                                                    <i class="fas fa-edit action-icon"></i>
                                                </a>
                                                <!-- <button type="button" class="btn btn-default btn-outline-custom text-primary-custom" style="padding: 8px 16px;" data-toggle="modal" data-target="#editModal" data-id="<?= $product['id']; ?>">
                                                    <i class="fas fa-edit action-icon"></i>
                                                </button> -->
                                                <button type="button" class="btn btn-default btn-outline-custom text-danger-custom" style="padding: 8px 16px;" data-toggle="modal" data-target="#deleteModal" data-id="<?= $product['id']; ?>">
                                                    <i class="fas fa-trash-alt action-icon"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                            <?php }
                            } else {
                                echo "<tr><td colspan='9' class='text-center text-muted' style='padding-top: 3rem; padding-bottom: 3rem; font-size: 1.25rem;'>No products found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>

                    <div class="text-center" id="pagnation">
                        <ul class="pagination pagination-lg">
                            <li class="<?= ($page <= 1) ? 'disabled' : ''; ?>">
                                <a href="<?= ($page <= 1) ? '#' : '?page=' . ($page - 1); ?>" aria-label="Previous">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>

                            <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                                <li class="<?= ($page == $i) ? 'active' : ''; ?>">
                                    <a href="?page=<?= $i; ?>">
                                        <?= $i; ?>
                                    </a>
                                </li>
                            <?php } ?>

                            <li class="<?= ($page >= $total_pages) ? 'disabled' : ''; ?>">
                                <a href="<?= ($page >= $total_pages) ? '#' : '?page=' . ($page + 1); ?>" aria-label="Next">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="deleteModalLabel">Delete Product</h4>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this product?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete Now</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title">Add New Product</h4>
                </div>
                <div class="modal-body">
                    <?php include "add.php"; ?>
                </div>
            </div>
        </div>
    </div>
  


   <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<script>
    $(document).ready(function() {
        let productIdToDelete = null;
        let isBulkDelete = false; 
        const selectAll = $('#selectAll');
        const checkboxes = $('.item-checkbox');
        const deleteBtn = $('#deleteBtn');

        function updateButtonState() {
            const checkedCount = $('.item-checkbox:checked').length;
            deleteBtn.prop('disabled', checkedCount === 0);
        }

        
        if (selectAll.length) {
            selectAll.on('change', function() {
                $('.item-checkbox').prop('checked', this.checked);
                updateButtonState();
            });
        }

        
        $(document).on('change', '.item-checkbox', function() {
            if (!this.checked) {
                selectAll.prop('checked', false);
            } else {
                const allChecked = $('.item-checkbox').length === $('.item-checkbox:checked').length;
                selectAll.prop('checked', allChecked);
            }
            updateButtonState();
        });

        
        $('#deleteModal').on('show.bs.modal', function(event) {
            let button = $(event.relatedTarget);
            let id = button.data('id');
            
            if (id) {
               
                productIdToDelete = id;
                isBulkDelete = false;
            } else {
                
                productIdToDelete = null;
                isBulkDelete = true;
            }
        });

        $('#confirmDeleteBtn').on('click', function() {
            let dataToSend = { ajax_delete: true };
            let rowsToRemove = [];

            if (isBulkDelete) {
                let selectedIds = [];
                $('.item-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                    rowsToRemove.push('#product-row-' + $(this).val());
                });
                dataToSend.ids = selectedIds; 
                dataToSend.bulk_delete = true;
            } else if (productIdToDelete) {
                dataToSend.id = productIdToDelete;
                rowsToRemove.push('#product-row-' + productIdToDelete);
            } else {
                return;
            }

            let $btn = $(this);
            let originalText = $btn.text();
            $btn.text("Deleting...").prop('disabled', true);

            $.ajax({
                url: 'func/delete.php',
                type: 'POST',
                data: dataToSend,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        $('#deleteModal').modal('hide');
                        $(rowsToRemove.join(', ')).fadeOut(400, function() {
                            $(this).remove();
                            updateButtonState();
                        });
                        productIdToDelete = null;
                        isBulkDelete = false;
                        selectAll.prop('checked', false);
                    } else {
                        alert(response.message || "Something went wrong!");
                    }
                },
                error: function() {
                    alert("Error processing the request.");
                },
                complete: function() {
                    $btn.text(originalText).prop('disabled', false);
                }
            });
        });

        
        $('#addProductForm').on('submit', function(e) {
            e.preventDefault(); 

            let formData = new FormData(this);
            let $btn = $(this).find('button[type="submit"]');
            let originalText = $btn.text();

            $btn.text("Saving...").prop('disabled', true);

            $.ajax({
                url: 'func/add_product.php',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        $('#addModal').modal('hide');
                        alert("Product added successfully!");
                        location.reload();
                    } else {
                        alert(response.message || "Failed to add product");
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);
                    alert("A server error occurred. Check the console.");
                },
                complete: function() {
                    $btn.text(originalText).prop('disabled', false);
                }
            });
        });

      
        

        
    });

    $(document).on('submit', '#editProductForm', function(e) {
            e.preventDefault(); 

            let formData = new FormData(this);
            let $btn = $(this).find('button[type="submit"]');
            let originalText = $btn.text();

            $btn.text("Saving...").prop('disabled', true);

            $.ajax({
                url: 'func/edit_product.php',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        $('#editModal').modal('hide');
                       
                        location.reload(); 
                    } else {
                        alert(response.message || "Failed to update product");
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);
                    alert("A server error occurred. Check the console.");
                },
                complete: function() {
                    $btn.text(originalText).prop('disabled', false);
                }
            });
        });

    $(document).on('click' , '.pagination a' , function(e){
        e.preventDefault();
        let url = $(this).attr('href');
        if(url === '#' || !url) return; 
        $.ajax({
            url , 
            method : 'GET' ,
            dataType : 'html' ,
            success : function(data){ 
                let newTable = $(data).find('#productTable').html();
                $('#productTable').html(newTable);

                let newPagnation = $(data).find('#pagnation').html();
                $('#pagnation').html(newPagnation);

                window.history.pushState(null, '', url);

            }
        })
    });
</script>
</body>

</html>
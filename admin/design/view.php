<?php
$select_product = "SELECT product.* , 
cat.name AS cat_name , 
brand.name AS brand_name 
FROM
product 
JOIN
cat ON product.cat=cat.id
JOIN 
brand ON product.brand=brand.id";

$res_product  = $conn->query($select_product) ; 
?>



<div class="mt-4">
    <a href="?action=add" class="btn btn-primary">Add New</a>
</div>



<table class="table table-starped-columns">
    <thead>
        <tr>
        <th>name</th>
        <th>price</th>
        <th>image</th>
        <th>count</th>
        <th>des</th>
        <th>cat</th>
        <th>brand</th>
        <th>controler</th>
        </tr>
    </thead>
    <tbody>

    <?php
        foreach($res_product as $product){?>
        <tr>
        <td><?= $product['name'] ; ?></td>
        <td><?=$product['price']  ;?></td>
        <td><img src="images/<?=$product['image'] ; ?>" alt="" style="height:100px;width:100px;"></td>
        <td><?=$product['count'] ; ?></td>
        <td><?=$product['des'] ; ?></td>
        <td><?= $product['cat_name'] ; 
        
        ?></td>
        <td><?= $product['brand_name'] ;  
        
        
        ?></td>
        <td><a href="func/delete.php?id=<?=$product['id'];?>" class="btn btn-danger">delet</a></td>
        <td><a href="?action=edit&id=<?=$product['id'];?>" class="btn btn-primary">edit</a></td>
        </tr>

    
    
    <?php
    }
    ?>
  
    </tbody>



</table>

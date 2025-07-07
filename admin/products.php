<?php
include "include/header.php" ;
include "include/nav.php" ; 
include "include/slide.php" ; 


?>

	<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
		<div class="row">
			<ol class="breadcrumb">
				<li><a href="#">
					<em  class="fa-brands fa-free-code-camp"></em>
				</a></li>
				<li class="active">Products</li>
			</ol>
		</div><!--/.row-->
		
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header">Products</h1>
			</div>
		</div><!--/.row-->
        <!--  -->


        <?php
        

        if(!isset($_GET['action'])){
        include "design/view.php" ; 
        }elseif($_GET['action']== 'add'){
        include "design/add.php" ;
        }elseif($_GET['action']=='edit'){
        include "design/edit.php" ;
        }
        
        ?>
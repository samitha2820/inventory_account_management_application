<?php
session_start();
include('database/connection.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Products - Inventory Management System</title>
    <?php include('partials/app-header-scripts.php'); ?>
</head>
<body>
    <div class="dasboardMainContainer">
        <?php include('partials/app-sidebar.php'); ?>
        <div class="dashboard_content_container" id="dashboard_content_container">
            <?php include('partials/app-topnav.php'); ?>
            <div class="dashboard_content">
                <div class="dashboard_content_main">
                    <div class="row">
                        <!-- Products List -->
                        <div class="column column-12">
                            <h1 class="section_Header"><i class="fa fa-box"></i> List of Products</h1>
                            <br>
                            <div class="section_content">
                                <div class="products" id="productsList" style="overflow-y: auto; max-height: 400px;">
                                    <?php include 'database/show-products.php'; ?> <!-- Products loaded from show-products.php -->
                                </div>
                            </div>
                        </div> <!-- End Products List -->
                    </div> <!-- End Row -->
                </div>
            </div>
        </div>
    </div>

    <!-- Update Product Modal -->
    <div id="updateProductModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Update Product</h4>
                </div>
                <div class="modal-body">
                    <form id="updateProductForm" method="POST" class="appForm">
                        <input type="hidden" id="updateProductId" name="id">
                        <div class="appFormInputContainer">
                            <label for="updateProductName">Product Name</label>
                            <input type="text" class="appFormInput" id="updateProductName" name="product_name" required />
                        </div>
                        <div class="appFormInputContainer">
                            <label for="updateProductPrice">Price</label>
                            <input type="number" class="appFormInput" id="updateProductPrice" name="price" required />
                        </div>
                        <div class="appFormInputContainer">
                            <label for="updateProductStock">Stock</label>
                            <input type="number" class="appFormInput" id="updateProductStock" name="stock" required />
                        </div>
                        <button type="submit" class="appBtn">
                            <i class="fa fa-save"></i> Update Product
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include('partials/app-scripts.php'); ?>
</body>
</html>

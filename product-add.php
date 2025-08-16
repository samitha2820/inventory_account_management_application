<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
$_SESSION['table'] = 'products';
$user = $_SESSION['user'];
include('database/connection.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product - Inventory Management System</title>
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
                        <div class="column column-12">
                            <h1 class="section_Header"><i class="fa fa-plus"></i> Create Product</h1>
                            <br>
                            <div id="UserAddFormContainer">
                                <form id="addProductForm" method="POST" enctype="multipart/form-data" class="appForm">
                                    <div class="appFormInputContainer">
                                        <label for="product_name">Product Name</label>
                                        <input type="text" class="appFormInput" id="product_name" placeholder="Enter product name..." name="product_name" required />
                                    </div>
                                    <div class="appFormInputContainer">
                                        <label for="description">Description</label>
                                        <textarea class="appFormInput productTextAreaInput" id="description" placeholder="Enter product description..." name="description" required></textarea>
                                    </div>
                                    <div class="appFormInputContainer">
                                        <label for="img">Product Image</label>
                                        <input type="file" class="appFormInput" id="img" name="img" accept="image/*" required />
                                    </div>
                                    <button type="submit" class="appBtn">
                                        <i class="fa fa-plus"></i> Add Product
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    document.getElementById("addProductForm").addEventListener("submit", function(event) {
        event.preventDefault();

        let formData = new FormData(this);

        fetch("database/add_product.php", {  // Ensure the correct path
            method: "POST",
            body: formData
        })
        .then(response => response.json()) // Convert response to JSON
        .then(data => {
            alert(data.message);
            if (data.status === "success") {
                location.reload();  // Reload page on success
            }
        })
        .catch(error => console.error("Error:", error));
    });
    </script>

    <?php include('partials/app-scripts.php'); ?>
</body>
</html>

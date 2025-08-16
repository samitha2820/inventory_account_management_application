<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$_SESSION['table'] = 'suppliers';
$user = $_SESSION['user'];
include('database/connection.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Supplier - Inventory Management System</title>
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
                            <h1 class="section_Header"><i class="fa fa-plus"></i> Create Supplier</h1>
                            <br>
                            <div id="SupplierAddFormContainer">
                                <form id="addSupplierForm" method="POST" class="appForm">
                                    <div class="appFormInputContainer">
                                        <label for="supplier_name">Supplier Name</label>
                                        <input type="text" class="appFormInput" id="supplier_name" name="supplier_name" required />
                                    </div>
                                    <div class="appFormInputContainer">
                                        <label for="on_time_delivery_rate">On-Time Delivery Rate (%)</label>
                                        <input type="number" class="appFormInput" id="on_time_delivery_rate" name="on_time_delivery_rate" min="0" max="100" required />
                                    </div>
                                    <div class="appFormInputContainer">
                                        <label for="quality_rating">Quality Rating (1-5)</label>
                                        <input type="number" class="appFormInput" id="quality_rating" name="quality_rating" min="1" max="5" required />
                                    </div>
                                    <button type="submit" class="appBtn">
                                        <i class="fa fa-plus"></i> Add Supplier
                                    </button>
                                </form>
                                <p id="errorMessage" style="color: red; display: none;"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    document.getElementById("addSupplierForm").addEventListener("submit", function(event) {
        event.preventDefault();
        let formData = new FormData(this);

        fetch("database/add_supplier.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json().catch(() => ({ status: "error", message: "Invalid JSON response" })))
        .then(data => {
            if (data.status === "success") {
                alert(data.message);
                location.reload();
            } else {
                document.getElementById("errorMessage").textContent = data.message;
                document.getElementById("errorMessage").style.display = "block";
            }
        })
        .catch(error => {
            document.getElementById("errorMessage").textContent = "Request failed: " + error.message;
            document.getElementById("errorMessage").style.display = "block";
        });
    });
    </script>

    <?php include('partials/app-scripts.php'); ?>
</body>
</html>

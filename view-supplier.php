<?php
session_start();
include('database/connection.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Suppliers - Inventory Management System</title>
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
                        <!-- Suppliers List -->
                        <div class="column column-12">
                            <h1 class="section_Header"><i class="fa fa-truck"></i> List of Suppliers</h1>
                            <br>
                            <div class="section_content">
                                <div class="suppliers" id="suppliersList" style="overflow-y: auto; max-height: 400px;">
                                    <?php include 'database/show-suppliers.php'; ?> <!-- Suppliers loaded from show-suppliers.php -->
                                </div>
                            </div>
                        </div> <!-- End Suppliers List -->
                    </div> <!-- End Row -->
                </div>
            </div>
        </div>
    </div>

    <!-- Update Supplier Modal -->
    <div id="updateSupplierModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Update Supplier</h4>
                </div>
                <div class="modal-body">
                    <form id="updateSupplierForm" method="POST" action="database/edit-suppliers.php" class="appForm">
                        <input type="hidden" id="updateSupplierId" name="id">
                        <div class="appFormInputContainer">
                            <label for="updateSupplierName">Supplier Name</label>
                            <input type="text" class="appFormInput" id="updateSupplierName" name="supplier_name" required />
                        </div>
                        <div class="appFormInputContainer">
                            <label for="updateOnTimeDelivery">On-Time Delivery Rate (%)</label>
                            <input type="number" class="appFormInput" id="updateOnTimeDelivery" name="on_time_delivery_rate" min="0" max="100" required />
                        </div>
                        <div class="appFormInputContainer">
                            <label for="updateQualityRating">Quality Rating (1-5)</label>
                            <input type="number" class="appFormInput" id="updateQualityRating" name="quality_rating" min="1" max="5" required />
                        </div>
                        <button type="submit" class="appBtn">
                            <i class="fa fa-save"></i> Update Supplier
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include('partials/app-scripts.php'); ?>

</body>
</html>
<?php
session_start();
include('database/connection.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Users - Inventory Management System</title>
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
                        <!-- Users List -->
                        <div class="column column-12">
                            <h1 class="section_Header"><i class="fa fa-list"></i> List of Users</h1>
                            <br>
                            <div class="section_content">
                                <div class="users" id="usersList" style="overflow-y: auto; max-height: 400px;">
                                    <?php include 'database/show-users.php'; ?> <!-- 🔹 Users loaded from show-users.php -->
                                </div>
                            </div>
                        </div> <!-- End Users List -->
                    </div> <!-- End Row -->
                </div>
            </div>
        </div>
    </div>

    <!-- Update User Modal -->
    <div id="updateUserModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Update User</h4>
                </div>
                <div class="modal-body">
                    <form id="updateUserForm" method="POST" class="appForm">
                        <input type="hidden" id="updateUserId" name="id">
                        <div class="appFormInputContainer">
                            <label for="updateFirstName">First Name</label>
                            <input type="text" class="appFormInput" id="updateFirstName" name="first_name" required />
                        </div>
                        <div class="appFormInputContainer">
                            <label for="updateLastName">Last Name</label>
                            <input type="text" class="appFormInput" id="updateLastName" name="last_name" required />
                        </div>
                        <div class="appFormInputContainer">
                            <label for="updateEmail">Email</label>
                            <input type="email" class="appFormInput" id="updateEmail" name="email" required />
                        </div>
                        <button type="submit" class="appBtn">
                            <i class="fa fa-save"></i> Update User
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php include('partials/app-scripts.php'); ?>

</body>
</html>
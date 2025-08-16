<?php
session_start();
include('database/connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    try {
        // Check if email already exists
        $checkQuery = "SELECT id FROM users WHERE email = :email LIMIT 1";
        $stmt = $conn->prepare($checkQuery);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingUser) {
            echo "<script>alert('Error: Email already exists! Please use a different email.'); window.location.href='add-user.php';</script>";
            exit();
        }

        // Insert user if email does not exist
        $query = "INSERT INTO users (first_name, last_name, email, password, created_at) 
                  VALUES (:first_name, :last_name, :email, :password, NOW())";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":first_name", $first_name);
        $stmt->bindParam(":last_name", $last_name);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $password);

        if ($stmt->execute()) {
            echo "<script>alert('User added successfully!'); window.location.href='add-user.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error: Could not add user. Try again!'); window.location.href='add-user.php';</script>";
            exit();
        }
    } catch (PDOException $e) {
        echo "<script>alert('Database error: " . addslashes($e->getMessage()) . "'); window.location.href='add-user.php';</script>";
        exit();
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Add User - Inventory Management System</title>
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
                        <!-- Create User Form -->
                        <div class="column column-12">
                            <h1 class="section_Header"><i class="fa fa-plus"></i> Create User</h1>
                            <br>
                            <div id="UserAddFormContainer">
                                <form id="addUserForm" method="POST" class="appForm">
                                    <div class="appFormInputContainer">
                                        <label for="first_name">First Name</label>
                                        <input type="text" class="appFormInput" id="first_name" name="first_name" required />
                                    </div>
                                    <div class="appFormInputContainer">
                                        <label for="last_name">Last Name</label>
                                        <input type="text" class="appFormInput" id="last_name" name="last_name" required />
                                    </div>
                                    <div class="appFormInputContainer">
                                        <label for="email">Email</label>
                                        <input type="email" class="appFormInput" id="email" name="email" required />
                                    </div>
                                    <div class="appFormInputContainer">
                                        <label for="password">Password</label>
                                        <input type="password" class="appFormInput" id="password" name="password" required />
                                    </div>
                                    <button type="submit" class="appBtn">
                                        <i class="fa fa-plus"></i> Add User
                                    </button>
                                </form>
                            </div>
                        </div>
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

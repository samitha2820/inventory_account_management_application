<?php
session_start();

require 'connection.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate input fields
    if (empty($_POST['first_name']) || empty($_POST['last_name']) || empty($_POST['email']) || empty($_POST['password'])) {
        header('Content-Type: application/json');
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
        exit();
    }

    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $force_insert = isset($_POST['force_insert']); // Check if force insert is requested

    try {
        // Check if user with the same email exists
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

        /*if ($existingUser && !$force_insert) {
            // User already exists - return response asking for confirmation
            header('Content-Type: application/json');
            echo json_encode([
                //"status" => "exists",
                //"message" => "User already exists. Do you want to add it again?",
                //"alert" => "This user already exists!"
            ]);
            exit();
        }*/

        // Insert the user (Auto-Increment handles ID)
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, created_at, updated_at) 
                                VALUES (:first_name, :last_name, :email, :password, NOW(), NOW())");
        $stmt->bindParam(':first_name', $first_name);
        $stmt->bindParam(':last_name', $last_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->execute();

        // Return success response
        header('Content-Type: application/json');
        echo json_encode(["status" => "success", "message" => "User added successfully!"]);
        exit();

    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(["status" => "error", "message" => "Error: " . $e->getMessage()]);
        exit();
    }
} else {
    header('Content-Type: application/json');
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
    exit();
}
?>
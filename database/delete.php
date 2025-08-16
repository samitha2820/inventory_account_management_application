<?php
require 'connection.php';

header("Content-Type: application/json"); // Ensure JSON response

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Changed from DELETE to POST for better compatibility
    if (isset($_POST['id'])) {
        $userId = $_POST['id'];

        try {
            // Start transaction for safe deletion
            $conn->beginTransaction();

            // Optional: Delete related records first (if applicable)
            // Example: Deleting user roles before deleting user
            // $stmt1 = $conn->prepare("DELETE FROM user_roles WHERE user_id = :id");
            // $stmt1->bindParam(':id', $userId, PDO::PARAM_INT);
            // $stmt1->execute();

            // Delete user from the users table
            $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
            $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $conn->commit(); // Commit transaction
                echo json_encode(["status" => "success", "message" => "User deleted successfully."]);
            } else {
                $conn->rollBack(); // Rollback in case of failure
                echo json_encode(["status" => "error", "message" => "User not found or already deleted."]);
            }
        } catch (PDOException $e) {
            $conn->rollBack();
            echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid user ID."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>

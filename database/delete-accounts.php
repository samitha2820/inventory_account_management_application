<?php
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {  // Ensure it's a POST request
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        echo json_encode(["status" => "error", "message" => "Invalid transaction ID."]);
        exit;
    }

    $transactionId = intval($_POST['id']); // Convert to integer for security

    try {
        $stmt = $conn->prepare("DELETE FROM accounts WHERE id = :id");
        $stmt->bindParam(':id', $transactionId, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo json_encode(["status" => "success", "message" => "Transaction deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Transaction not found or already deleted."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>

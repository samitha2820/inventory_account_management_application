<?php
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {  // Ensure it's a POST request
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        echo json_encode(["status" => "error", "message" => "Invalid transaction ID."]);
        exit;
    }

    $transactionId = intval($_POST['id']); // Convert to integer for security

    try {
        $stmt = $conn->prepare("SELECT transaction_id, description, type, credit_amount, debit_amount FROM accounts WHERE transaction_id = :id");
        $stmt->bindParam(':id', $transactionId, PDO::PARAM_INT);
        $stmt->execute();
        $transaction = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($transaction) {
            echo json_encode($transaction);
        } else {
            echo json_encode(["status" => "error", "message" => "Transaction not found."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>

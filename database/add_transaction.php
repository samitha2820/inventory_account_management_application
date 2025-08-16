<?php
require 'connection.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $type = isset($_POST['type']) ? trim($_POST['type']) : '';
    $credit_amount = isset($_POST['credit_amount']) ? floatval($_POST['credit_amount']) : 0;
    $debit_amount = isset($_POST['debit_amount']) ? floatval($_POST['debit_amount']) : 0;

    if (empty($description) || ($type !== 'credit' && $type !== 'debit')) {
        echo json_encode(["status" => "error", "message" => "Invalid input."]);
        exit;
    }

    // Ensure that either credit or debit amount is provided
    if ($type === 'credit' && $credit_amount <= 0) {
        echo json_encode(["status" => "error", "message" => "Credit amount must be greater than zero."]);
        exit;
    } elseif ($type === 'debit' && $debit_amount <= 0) {
        echo json_encode(["status" => "error", "message" => "Debit amount must be greater than zero."]);
        exit;
    }

    try {
        $stmt = $conn->prepare("INSERT INTO accounts (description, type, credit_amount, debit_amount) VALUES (:description, :type, :credit_amount, :debit_amount)");
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $stmt->bindParam(':type', $type, PDO::PARAM_STR);
        $stmt->bindParam(':credit_amount', $credit_amount, PDO::PARAM_STR);
        $stmt->bindParam(':debit_amount', $debit_amount, PDO::PARAM_STR);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Transaction added successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to add transaction."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>

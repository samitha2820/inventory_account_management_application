<?php
session_start();
include('../database/connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $supplier_name = trim($_POST['supplier_name']);
    $on_time_delivery_rate = trim($_POST['on_time_delivery_rate']);
    $quality_rating = trim($_POST['quality_rating']);

    if (empty($supplier_name) || empty($on_time_delivery_rate) || empty($quality_rating)) {
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
        exit();
    }

    try {
        $query = "INSERT INTO suppliers (name, on_time_delivery_rate, quality_rating) 
                  VALUES (:supplier_name, :on_time_delivery_rate, :quality_rating)";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":supplier_name", $supplier_name);
        $stmt->bindParam(":on_time_delivery_rate", $on_time_delivery_rate);
        $stmt->bindParam(":quality_rating", $quality_rating);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Supplier added successfully!"]);
            exit();
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to add supplier."]);
            exit();
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
        exit();
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request."]);
    exit();
}
?>

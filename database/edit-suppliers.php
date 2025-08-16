<?php
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['id']) || empty($_POST['id']) || !isset($_POST['name']) || !isset($_POST['on_time_delivery_rate']) || !isset($_POST['quality_rating'])) {
        echo json_encode(["status" => "error", "message" => "Invalid input data."]);
        exit;
    }

    $supplierId = intval($_POST['id']);
    $name = trim($_POST['name']);
    $onTimeDeliveryRate = floatval($_POST['on_time_delivery_rate']);
    $qualityRating = floatval($_POST['quality_rating']);

    try {
        $stmt = $conn->prepare("UPDATE suppliers SET name = :name, on_time_delivery_rate = :on_time_delivery_rate, quality_rating = :quality_rating WHERE id = :id");
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':on_time_delivery_rate', $onTimeDeliveryRate, PDO::PARAM_STR);
        $stmt->bindParam(':quality_rating', $qualityRating, PDO::PARAM_STR);
        $stmt->bindParam(':id', $supplierId, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo json_encode(["status" => "success", "message" => "Supplier updated successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "No changes made or supplier not found."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>

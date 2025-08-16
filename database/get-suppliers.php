<?php
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        echo json_encode(["status" => "error", "message" => "Invalid supplier ID."]);
        exit;
    }

    $supplierId = intval($_POST['id']);

    try {
        $stmt = $conn->prepare("SELECT id, name, on_time_delivery_rate, quality_rating FROM suppliers WHERE id = :id");
        $stmt->bindParam(':id', $supplierId, PDO::PARAM_INT);
        $stmt->execute();
        $supplier = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($supplier) {
            echo json_encode($supplier);
        } else {
            echo json_encode(["status" => "error", "message" => "Supplier not found."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>

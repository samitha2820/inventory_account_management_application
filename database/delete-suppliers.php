<?php
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        echo json_encode(["status" => "error", "message" => "Invalid supplier ID."]);
        exit;
    }

    $supplierId = intval($_POST['id']);

    try {
        // Delete supplier (Orders will be deleted automatically due to ON DELETE CASCADE)
        $stmtSupplier = $conn->prepare("DELETE FROM suppliers WHERE id = :id");
        $stmtSupplier->bindParam(':id', $supplierId, PDO::PARAM_INT);
        $stmtSupplier->execute();

        if ($stmtSupplier->rowCount() > 0) {
            // Reorder supplier IDs sequentially
            $conn->exec("SET @count = 0;");
            $conn->exec("UPDATE suppliers SET id = @count := @count + 1 ORDER BY id;");
            $conn->exec("ALTER TABLE suppliers AUTO_INCREMENT = (SELECT MAX(id) + 1 FROM suppliers);");

            echo json_encode(["status" => "success", "message" => "Supplier deleted and IDs reordered."]);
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

<?php 
session_start();
require __DIR__ . "/connection.php";  

error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
    exit();
}

// Validate form fields
if (empty($_POST['product_name']) || empty($_POST['description']) || !isset($_FILES['img'])) {
    echo json_encode(["status" => "error", "message" => "All fields are required."]);
    exit();
}

$product_name = $_POST['product_name'];
$description = $_POST['description'];

// Image Upload Handling
$uploadDir = __DIR__ . "/../images/products/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$fileName = time() . "_" . basename($_FILES["img"]["name"]);
$uploadFile = $uploadDir . $fileName;

if (!move_uploaded_file($_FILES["img"]["tmp_name"], $uploadFile)) {
    echo json_encode(["status" => "error", "message" => "Image upload failed!"]);
    exit();
}

$imagePath = "images/products/" . $fileName;

// Insert into database
try {
    // ✅ Corrected SQL Query (Removed `created_by`)
    $stmt = $conn->prepare("INSERT INTO products (product_name, description, img, created_at, updated_at) 
                            VALUES (:product_name, :description, :img, NOW(), NOW())");

    // ✅ Bind only the required parameters
    $stmt->bindParam(':product_name', $product_name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':img', $imagePath);

    $stmt->execute();

    echo json_encode(["status" => "success", "message" => "Product added successfully!"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Error: " . $e->getMessage()]);
}
exit();

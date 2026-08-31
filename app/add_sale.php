<?php
header('Content-Type: application/json');
require '../includes/connection.php';

try {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        throw new Exception('Invalid JSON input.');
    }

    $customerID = $data['customerID'] ?? null;
    $productID = $data['productID'] ?? null;
    $price = $data['price'] ?? null;
    $quantity = $data['quantity'] ?? null;
    $addingDate = $data['addingDate'] ?? null;

    if (!$customerID || !$productID || !is_numeric($price) || !is_numeric($quantity) || !$addingDate) {
        throw new Exception('Invalid input. Please fill all required fields.');
    }

    $customerCheckStmt = $conn->prepare("SELECT customer_id FROM customers WHERE customer_id = ?");
    $customerCheckStmt->bind_param('i', $customerID);
    $customerCheckStmt->execute();
    $customerCheckResult = $customerCheckStmt->get_result();

    if ($customerCheckResult->num_rows === 0) {
        throw new Exception('Invalid CustomerID.');
    }

    $stmt = $conn->prepare("INSERT INTO sales (CustomerID, ProductID, Price, Quantity, SaleDate) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('iiids', $customerID, $productID, $price, $quantity, $addingDate);

    if (!$stmt->execute()) {
        throw new Exception('Database error: ' . $stmt->error);
    }
    echo json_encode(['success' => true, 'message' => 'Sale added successfully!']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
$conn->close();
?>

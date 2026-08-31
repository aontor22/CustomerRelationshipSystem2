<?php

header('Content-Type: application/json');
require_once '../includes/connection.php';

$data = json_decode(file_get_contents('php://input'), true);

$name = $data['name'] ?? null;
$address = $data['address'] ?? null;
$phone = $data['phone'] ?? null;
$addingDate = $data['addingDate'] ?? null;

if ($name && $address && $phone && $addingDate) {
    $stmt = $conn->prepare("INSERT INTO customers (customer_name, address, phone, adding_Date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $address, $phone, $addingDate);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Customer added successfully!']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $stmt->error]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid input.']);
}

?>

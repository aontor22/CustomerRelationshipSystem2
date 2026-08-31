<?php

header('Content-Type: application/json');
require_once '../includes/connection.php';

$data = json_decode(file_get_contents('php://input'), true);

error_log(print_r($data, true)); 

$customerID = $_POST['customerID'] ?? $data['customerID'];
$email = $_POST['email'] ?? $data['email'];
$phone = $_POST['phone'] ?? $data['phone'];
$addingDate = $_POST['addingDate'] ?? $data['addingDate'];

if ($customerID && $email && $phone && $addingDate) {
    $stmt = $conn->prepare("INSERT INTO contacts (customerID, email, phone, addingDate) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('isss', $customerID, $email, $phone, $addingDate);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Contact added successfully!']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $stmt->error]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid input. All fields are required.']);
}


$conn->close();

?>

<?php
header('Content-Type: application/json');
require_once '../includes/connection.php';

$data = json_decode(file_get_contents('php://input'), true);
$customerID = $data['customerID'] ?? null;
$issue = $data['Issue'] ?? null;
$status = $data['Status'] ?? null;
$priority = $data['Priority'] ?? null;

if (!$customerID || !$issue || !$status || !$priority) {
    echo json_encode(['success' => false, 'error' => 'All fields are required.']);
    exit;
}

$customerCheckStmt = $conn->prepare("SELECT customer_id FROM customers WHERE customer_id = ?");
$customerCheckStmt->bind_param('i', $customerID);
$customerCheckStmt->execute();
$customerCheckResult = $customerCheckStmt->get_result();

if ($customerCheckResult->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid CustomerID.']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO support (CustomerID, Issue, Status, Priority) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $customerID, $issue, $status, $priority);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Support ticket added successfully!']);
} else {
    echo json_encode(['success' => false, 'error' => 'Database error.']);
}

$conn->close();
?>

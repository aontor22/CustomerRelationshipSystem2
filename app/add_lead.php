<?php
header('Content-Type: application/json');
require_once '../includes/connection.php';

$data = json_decode(file_get_contents('php://input'), true);

error_log(print_r($data, true));

$leadName = $_POST['Lead_name'] ?? $data['Lead_name'];
$contactID = $_POST['ContactID'] ?? $data['ContactID'];
$status = $_POST['Status'] ?? $data['Status'];
$source = $_POST['Source'] ?? $data['Source'];
$createdAt = $_POST['created_at'] ?? $data['created_at'] ?? date('Y-m-d H:i:s');

if ($leadName && $contactID && $status && $source) {
    $stmt = $conn->prepare("INSERT INTO leads (Lead_name, ContactID, Status, Source, created_at) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('sisss', $leadName, $contactID, $status, $source, $createdAt);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Lead added successfully!']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $stmt->error]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid input. All fields are required.']);
}

$conn->close();
?>

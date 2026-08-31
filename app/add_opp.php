<?php
header('Content-Type: application/json');
require_once '../includes/connection.php';

// Add opportunity for the customers

$data = json_decode(file_get_contents('php://input'), true);

$opportunityName = $_POST['Opportunity_Name'] ?? $data['Opportunity_Name'];
$leadID = $_POST['LeadID'] ?? $data['LeadID'];
$status = $_POST['Status'] ?? $data['Status'];
$probability = $_POST['Probability'] ?? $data['Probability'];
$amount = $_POST['Amount'] ?? $data['Amount'];

$leadCheckStmt = $conn->prepare("SELECT LeadID FROM leads WHERE LeadID = ?");
$leadCheckStmt->bind_param('i', $leadID);
$leadCheckStmt->execute();
$leadCheckResult = $leadCheckStmt->get_result();

if ($leadCheckResult->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid LeadID. Please provide a valid LeadID.']);
    exit;
}

if ($opportunityName && $leadID && $status && is_numeric($probability) && is_numeric($amount)) {
    $stmt = $conn->prepare("INSERT INTO opportunities (Opportunity_Name, LeadID, Status, Probability, Amount) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('sissd', $opportunityName, $leadID, $status, $probability, $amount);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Opportunity added successfully!']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $stmt->error]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid input. Ensure all fields are correctly provided.']);
}

$conn->close();
?>

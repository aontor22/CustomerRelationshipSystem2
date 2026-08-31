<?php
header('Content-Type: application/json');
require_once '../includes/connection.php';

$data = json_decode(file_get_contents('php://input'), true);

$leadID = isset($data['leadID']) ? intval($data['leadID']) : intval($_POST['leadID'] ?? 0);
$campaignName = htmlspecialchars($data['CampaignName'] ?? $_POST['CampaignName'] ?? '');
$channel = htmlspecialchars($data['Channel'] ?? $_POST['Channel'] ?? '');
$cost = isset($data['Cost']) ? floatval($data['Cost']) : floatval($_POST['Cost'] ?? 0);

if (!$leadID || empty($campaignName) || empty($channel) || !$cost) {
    echo json_encode(['success' => false, 'error' => 'All fields are required.']);
    exit;
}

$leadCheckStmt = $conn->prepare("SELECT LeadID FROM leads WHERE LeadID = ?");
$leadCheckStmt->bind_param('i', $leadID);
$leadCheckStmt->execute();
$leadCheckResult = $leadCheckStmt->get_result();

if ($leadCheckResult->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid LeadID. Please provide a valid LeadID.']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO marketing (LeadID, CampaignName, Channel, Cost) VALUES (?, ?, ?, ?)");
$stmt->bind_param('issd', $leadID, $campaignName, $channel, $cost);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Marketing campaign added successfully!']);
} else {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $stmt->error]);
}

$conn->close();
?>

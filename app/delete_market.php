<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('../includes/connection.php');

if (!isset($_GET['id'])) {
    die("Marketing ID is required.");
}

$customerId = $_GET['id'];

// Delete the customer
$sql = "DELETE FROM marketing WHERE CampaignID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customerId);

if ($stmt->execute()) {
    header("Location: marketing.php");
} else {
    echo "Error deleting Marketing: " . $stmt->error;
}
?>
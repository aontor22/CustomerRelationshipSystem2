<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('../includes/connection.php');

if (!isset($_GET['id'])) {
    die("Opportunities ID is required.");
}

$customerId = $_GET['id'];

// Delete the customer
$sql = "DELETE FROM opportunities WHERE OpportunityID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customerId);

if ($stmt->execute()) {
    header("Location: opportunities.php");
} else {
    echo "Error deleting opportunities: " . $stmt->error;
}
?>
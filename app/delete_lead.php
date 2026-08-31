<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('../includes/connection.php');

if (!isset($_GET['id'])) {
    die("Lead ID is required.");
}

$customerId = $_GET['id'];

// Delete the customer
$sql = "DELETE FROM leads WHERE LeadID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customerId);

if ($stmt->execute()) {
    header("Location: leads.php");
} else {
    echo "Error deleting leads: " . $stmt->error;
}
?>


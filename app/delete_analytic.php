<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('../includes/connection.php');

if (!isset($_GET['id'])) {
    die("Analytics ID is required.");
}

$customerId = $_GET['id'];

// Delete the customer
$sql = "DELETE FROM analytics WHERE ReportID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customerId);

if ($stmt->execute()) {
    header("Location: analytics.php");
} else {
    echo "Error deleting Analytics: " . $stmt->error;
}
?>
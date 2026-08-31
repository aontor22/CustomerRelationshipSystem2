<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('../includes/connection.php');

if (!isset($_GET['id'])) {
    die("Sales ID is required.");
}

$customerId = $_GET['id'];

// Delete the customer
$sql = "DELETE FROM sales WHERE SaleID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customerId);

if ($stmt->execute()) {
    header("Location: sales.php");
} else {
    echo "Error deleting Sales: " . $stmt->error;
}
?>
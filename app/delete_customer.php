<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('../includes/connection.php');

if (!isset($_GET['id'])) {
    die("Customer ID is required.");
}

$customerId = $_GET['id'];

// Delete the customer
$sql = "DELETE FROM customers WHERE customer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customerId);

if ($stmt->execute()) {
    header("Location: display_customers.php");
} else {
    echo "Error deleting customer: " . $stmt->error;
}
?>


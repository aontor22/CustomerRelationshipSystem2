<?php
session_start();

require '../includes/connection.php';

if (isset($_SESSION['id'])) {
    $adminId = $_SESSION['id'];

    $sql = "SELECT adminname FROM admins WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $adminId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $adminName = htmlspecialchars($row['adminname']);
    } else {
        $adminName = "Unknown Admin";
    }
} else {
    $adminName = "Guest";
}
?>

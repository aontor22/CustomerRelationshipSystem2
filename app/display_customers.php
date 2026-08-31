<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../includes/connection.php';

$sql = "SELECT * FROM customers ORDER BY customer_id ASC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "
            <tr>
                <td>{$row['customer_id']}</td>
                <td>{$row['customer_name']}</td>
                <td>{$row['address']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['adding_date']}</td>
                <td>
                    <button onclick=\"updateCustomer({$row['customer_id']})\" class=\"btn\">Edit</button>
                    <button onclick=\"deleteCustomer({$row['customer_id']})\" class=\"btn\">Delete</button>
                </td>
            </tr>
        ";
    }
} else {
    echo "
        <tr>
            <td colspan=\"6\" class=\"text-center\">No customers found.</td>
        </tr>
    ";
}

$conn->close();
?>
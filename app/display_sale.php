<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../includes/connection.php';

// Query to fetch data from the sales table
$sql = "SELECT sales.SaleID, sales.CustomerID, customers.customer_name AS CustomerName, 
               sales.ProductID, sales.Price, sales.Quantity, sales.SaleDate
        FROM sales
        LEFT JOIN customers ON sales.CustomerID = customers.customer_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo 
            "<tr>
                <td>" . $row['SaleID'] . "</td>
                <td>" . $row['CustomerID'] . "</td>
                <td>" . $row['ProductID'] . "</td>
                <td>$" . number_format($row['Price'], 2) . "</td>
                <td>" . $row['Quantity'] . "</td>
                <td>" . $row['SaleDate'] . "</td>
                <td>
                    <button onclick=\"updateSale({$row['SaleID']})\" class=\"btn\">Edit</button>
                    <button onclick=\"deleteSale({$row['SaleID']})\" class=\"btn\">Delete</button>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='8'>No sales records found</td></tr>";
}

// Close the connection
$conn->close();
?>

<script>
function updateSale(saleId) {
    if (!saleId) {
        alert("Sale ID is not provided!");
        return;
    }
    window.location.href = `update_sale.php?id=${saleId}`;
}

function deleteSale(saleId) {
    if (confirm("Are you sure you want to delete this sale?")) {
        window.location.href = `delete_sale.php?id=${saleId}`;
    }
}
</script>

<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../includes/connection.php';

// Query to fetch data from the support table
$sql = "SELECT support.TicketID, support.CustomerID, customers.customer_name AS CustomerName, 
               support.Issue, support.Status, support.Priority
        FROM support
        LEFT JOIN customers ON support.CustomerID = customers.customer_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo 
            "<tr>
                <td>" . $row['TicketID'] . "</td>
                <td>" . $row['CustomerID'] . "</td>
                <td>" . $row['Issue'] . "</td>
                <td>" . $row['Status'] . "</td>
                <td>" . $row['Priority'] . "</td>
                <td>
                    <button onclick=\"updateSupport({$row['TicketID']})\" class=\"btn\">Edit</button>
                    <button onclick=\"deleteSupport({$row['TicketID']})\" class=\"btn\">Delete</button>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='7'>No support tickets found</td></tr>";
}

// Close the connection
$conn->close();
?>

<script>
function updateSupport(ticketId) {
    if (!ticketId) {
        alert("Ticket ID is not provided!");
        return;
    }
    window.location.href = `update_support.php?id=${ticketId}`;
}

function deleteSupport(ticketId) {
    if (confirm("Are you sure you want to delete this ticket?")) {
        window.location.href = `delete_support.php?id=${ticketId}`;
    }
}
</script>

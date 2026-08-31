<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../includes/connection.php';

$sql = "SELECT contacts.contactID, contacts.customerID, contacts.email, contacts.phone, contacts.addingDate, customers.customer_name AS customerName
        FROM contacts
        JOIN customers ON contacts.customerID = customers.customer_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo 
            "<tr>
                <td>" . $row['contactID'] . "</td>
                <td>" . $row['customerID'] . "</td>
                <td>" . $row['email'] . "</td>
                <td>" . $row['phone'] . "</td>
                <td>" . $row['addingDate'] . "</td>
                <td>
                    <button onclick=\"updateContact({$row['contactID']})\" class=\"btn\">Edit</button>
                    <button onclick=\"deleteContact({$row['contactID']})\" class=\"btn\">Delete</button>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No contacts found</td></tr>";
}

// Close the connection
$conn->close();
?>

<script>
function updateContact(contactId) {
    if (!contactId) {
        alert("Contact ID is not provided!");
        return;
    }
    window.location.href = `update_contact.php?id=${contactId}`;
}
</script>
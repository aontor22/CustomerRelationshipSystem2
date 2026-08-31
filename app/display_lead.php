<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../includes/connection.php';

// Query to fetch data from the leads table
$sql = "SELECT leads.LeadID, leads.Lead_name, leads.ContactID, leads.Status, leads.Source, leads.created_at, 
        contacts.email AS contactEmail
        FROM leads
        LEFT JOIN contacts ON leads.ContactID = contacts.contactID";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $formattedDate = date("m/d/Y h:i A", strtotime($row['created_at']));
        echo 
            "<tr>
                <td>" . $row['LeadID'] . "</td>
                <td>" . $row['Lead_name'] . "</td>
                <td>" . $row['ContactID'] . "</td>
                <td>" . $row['Status'] . "</td>
                <td>" . $row['Source'] . "</td>
                <td>" . $formattedDate . "</td>
                <td>
                    <button onclick=\"updateLead({$row['LeadID']})\" class=\"btn\">Edit</button>
                    <button onclick=\"deleteLead({$row['LeadID']})\" class=\"btn\">Delete</button>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='8'>No leads found</td></tr>";
}

// Close the connection
$conn->close();
?>

<script>
function updateLead(leadId) {
    if (!leadId) {
        alert("Lead ID is not provided!");
        return;
    }
    window.location.href = `update_lead.php?id=${leadId}`;
}

function deleteLead(leadId) {
    if (confirm("Are you sure you want to delete this lead?")) {
        window.location.href = `delete_lead.php?id=${leadId}`;
    }
}
</script>

<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../includes/connection.php';

// Query to fetch data from the opportunities table
$sql = "SELECT opportunities.OpportunityID, opportunities.Opportunity_Name, opportunities.LeadID, 
               opportunities.Status, opportunities.Probability, opportunities.Amount, 
               leads.Lead_name AS LeadName
        FROM opportunities
        LEFT JOIN leads ON opportunities.LeadID = leads.LeadID";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo 
            "<tr>
                <td>" . $row['OpportunityID'] . "</td>
                <td>" . $row['Opportunity_Name'] . "</td>
                <td>" . $row['LeadID'] . "</td>
                <td>" . $row['Status'] . "</td>
                <td>" . $row['Probability'] . "%</td>
                <td>$" . number_format($row['Amount'], 2) . "</td>
                <td>
                    <button onclick=\"updateOpportunity({$row['OpportunityID']})\" class=\"btn\">Edit</button>
                    <button onclick=\"deleteOpportunity({$row['OpportunityID']})\" class=\"btn\">Delete</button>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='8'>No opportunities found</td></tr>";
}

// Close the connection
$conn->close();
?>

<script>
function updateOpportunity(opportunityId) {
    if (!opportunityId) {
        alert("Opportunity ID is not provided!");
        return;
    }
    window.location.href = `update_opp.php?id=${opportunityId}`;
}

function deleteOpportunity(opportunityId) {
    if (confirm("Are you sure you want to delete this opportunity?")) {
        window.location.href = `delete_opp.php?id=${opportunityId}`;
    }
}
</script>

<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../includes/connection.php';

// Query to fetch data from the marketing table
$sql = "SELECT marketing.CampaignID, marketing.LeadID, leads.Lead_name AS LeadName, 
               marketing.CampaignName, marketing.Channel, marketing.Cost
        FROM marketing
        LEFT JOIN leads ON marketing.LeadID = leads.LeadID";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo 
            "<tr>
                <td>" . $row['CampaignID'] . "</td>
                <td>" . $row['LeadID'] . "</td>
                <td>" . $row['CampaignName'] . "</td>
                <td>" . $row['Channel'] . "</td>
                <td>$" . number_format($row['Cost'], 2) . "</td>
                <td>
                    <button onclick=\"updateMarketing({$row['CampaignID']})\" class=\"btn\">Edit</button>
                    <button onclick=\"deleteMarketing({$row['CampaignID']})\" class=\"btn\">Delete</button>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='7'>No marketing campaigns found</td></tr>";
}

// Close the connection
$conn->close();
?>

<script>
function updateMarketing(campaignId) {
    if (!campaignId) {
        alert("Campaign ID is not provided!");
        return;
    }
    window.location.href = `update_market.php?id=${campaignId}`;
}

function deleteMarketing(campaignId) {
    if (confirm("Are you sure you want to delete this campaign?")) {
        window.location.href = `delete_market.php?id=${campaignId}`;
    }
}
</script>

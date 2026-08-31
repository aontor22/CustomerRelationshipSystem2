<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../includes/connection.php';

// Query to fetch data from the analytics table
$sql = "SELECT analytics.ReportID, analytics.OpportunityID, analytics.SalesID, analytics.MarketingID, 
               opportunities.Opportunity_Name AS OpportunityName, 
               sales.ProductID AS ProductID, 
               marketing.CampaignName AS CampaignName
        FROM analytics
        LEFT JOIN opportunities ON analytics.OpportunityID = opportunities.OpportunityID
        LEFT JOIN sales ON analytics.SalesID = sales.SaleID
        LEFT JOIN marketing ON analytics.MarketingID = marketing.CampaignID";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo 
            "<tr>
                <td>" . $row['ReportID'] . "</td>
                <td>" . $row['OpportunityID'] . " (" . $row['OpportunityName'] . ")</td>
                <td>" . $row['SalesID'] . " (Product ID: " . $row['ProductID'] . ")</td>
                <td>" . $row['MarketingID'] . " (" . $row['CampaignName'] . ")</td>
                <td>
                    <button onclick=\"updateAnalytics({$row['ReportID']})\" class=\"btn\">Edit</button>
                    <button onclick=\"deleteAnalytics({$row['ReportID']})\" class=\"btn\">Delete</button>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No analytics data found</td></tr>";
}

// Close the connection
$conn->close();
?>

<script>
function updateAnalytics(reportId) {
    if (!reportId) {
        alert("Report ID is not provided!");
        return;
    }
    window.location.href = `update_analytic.php?id=${reportId}`;
}

function deleteAnalytics(reportId) {
    if (confirm("Are you sure you want to delete this analytics report?")) {
        window.location.href = `delete_analytic.php?id=${reportId}`;
    }
}
</script>

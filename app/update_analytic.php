<?php 
include '../includes/connection.php';

$id = intval($_GET['id']); // Ensure $id is an integer to avoid SQL injection

if (!$id) {
    echo "No report ID provided.";
    exit;
}

// Fetch the analytic details to populate the form
$sql = "SELECT * FROM analytics WHERE ReportID = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    die("Report not found or query failed: " . mysqli_error($conn));
}

$row = $result->fetch_assoc();
$opportunityID = $row['OpportunityID'];
$salesID = $row['SalesID'];
$marketingID = $row['MarketingID'];

if (isset($_POST['submit'])) {
    $opportunityID = $_POST['opportunityID'];
    $salesID = $_POST['salesID'];
    $marketingID = $_POST['marketingID'];

    // Check if the OpportunityID, SalesID, and MarketingID exist in their respective tables
    $checkOpportunity = "SELECT OpportunityID FROM opportunities WHERE OpportunityID = $opportunityID";
    $checkSales = "SELECT SaleID FROM sales WHERE SaleID = $salesID";
    $checkMarketing = "SELECT CampaignID FROM marketing WHERE CampaignID = $marketingID";

    if (mysqli_num_rows(mysqli_query($conn, $checkOpportunity)) === 0) {
        die("Error: The Opportunity ID does not exist in the opportunities table.");
    }

    if (mysqli_num_rows(mysqli_query($conn, $checkSales)) === 0) {
        die("Error: The Sales ID does not exist in the sales table.");
    }

    if (mysqli_num_rows(mysqli_query($conn, $checkMarketing)) === 0) {
        die("Error: The Marketing ID does not exist in the marketing table.");
    }

    // Update the analytics entry in the database
    $sql = "UPDATE analytics 
            SET OpportunityID = $opportunityID, SalesID = $salesID, MarketingID = $marketingID 
            WHERE ReportID = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "
        <script>
            alert('Analytic report updated successfully!');
            window.location.href = 'analytics.php';
        </script>";
        exit;
    } else {
        die("Error updating analytic report: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Analytic Report</title>
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/customer.css">
    <link rel="stylesheet" href="../assets/css/scrol.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
</head>
<body>
    <main>
        <section class="customer-details">
            <h2>Update Analytic Report</h2>
            <form action="" method="post">
                <label for="reportID">Report ID:</label>
                <input type="number" id="reportID" name="reportID" value="<?php echo $id; ?>" readonly>

                <label for="opportunityID">Opportunity ID:</label>
                <input type="number" id="opportunityID" name="opportunityID" value="<?php echo htmlspecialchars($opportunityID); ?>" required>

                <label for="salesID">Sales ID:</label>
                <input type="number" id="salesID" name="salesID" value="<?php echo htmlspecialchars($salesID); ?>" required>

                <label for="marketingID">Marketing ID:</label>
                <input type="number" id="marketingID" name="marketingID" value="<?php echo htmlspecialchars($marketingID); ?>" required>

                <div class="form-buttons">
                    <button type="submit" name="submit" class="add-btn">Update</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>

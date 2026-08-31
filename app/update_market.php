<?php 
include '../includes/connection.php';

$id = intval($_GET['id']); // Ensure $id is an integer to avoid SQL injection

if (!$id) {
    echo "No Campaign ID provided.";
    exit;
}

// Fetch the campaign details to populate the form
$sql = "SELECT * FROM marketing WHERE CampaignID = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    die("Campaign not found or query failed: " . mysqli_error($conn));
}

$row = $result->fetch_assoc();
$leadID = $row['LeadID'];
$campaignName = $row['CampaignName'];
$channel = $row['Channel'];
$cost = $row['Cost'];

if (isset($_POST['submit'])) {
    $leadID = $_POST['leadID'];
    $campaignName = $_POST['campaignName'];
    $channel = $_POST['channel'];
    $cost = $_POST['cost'];

    // Check if the LeadID exists in the leads table
    $checkLead = "SELECT LeadID FROM leads WHERE LeadID = $leadID";
    $checkLeadResult = mysqli_query($conn, $checkLead);
    if (mysqli_num_rows($checkLeadResult) === 0) {
        die("Error: The Lead ID does not exist in the leads table.");
    }

    // Update the campaign in the database
    $sql = "UPDATE marketing 
            SET LeadID = $leadID, CampaignName = '$campaignName', Channel = '$channel', Cost = $cost 
            WHERE CampaignID = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "
        <script>
            alert('Campaign updated successfully!');
            window.location.href = 'marketing.php';
        </script>";
        exit;
    } else {
        die("Error updating campaign: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Campaign</title>
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/customer.css">
    <link rel="stylesheet" href="../assets/css/scrol.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
</head>
<body>
    <main>
        <section class="customer-details">
            <h2>Update Campaign</h2>
            <form action="" method="post">
                <label for="campaignID">Campaign ID:</label>
                <input type="number" id="campaignID" name="campaignID" value="<?php echo $id; ?>" readonly>

                <label for="leadID">Lead ID:</label>
                <input type="number" id="leadID" name="leadID" value="<?php echo htmlspecialchars($leadID); ?>" required>

                <label for="campaignName">Campaign Name:</label>
                <input type="text" id="campaignName" name="campaignName" value="<?php echo htmlspecialchars($campaignName); ?>" required>

                <label for="channel">Channel:</label>
                <select id="channel" name="channel" required>
                    <option value="Email" <?php if ($channel == 'Email') echo 'selected'; ?>>Email</option>
                    <option value="Social Media" <?php if ($channel == 'Social Media') echo 'selected'; ?>>Social Media</option>
                    <option value="TV" <?php if ($channel == 'TV') echo 'selected'; ?>>TV</option>
                    <option value="Radio" <?php if ($channel == 'Radio') echo 'selected'; ?>>Radio</option>
                    <option value="Print" <?php if ($channel == 'Print') echo 'selected'; ?>>Print</option>
                    <option value="Other" <?php if ($channel == 'Other') echo 'selected'; ?>>Other</option>
                </select>

                <label for="cost">Cost ($):</label>
                <input type="number" id="cost" name="cost" value="<?php echo htmlspecialchars($cost); ?>" step="0.01" min="0" required>

                <div class="form-buttons">
                    <button type="submit" name="submit" class="add-btn">Update</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>

<?php 
include '../includes/connection.php';

$id = intval($_GET['id']); // Ensure $id is an integer to avoid SQL injection

if (!$id) {
    echo "No opportunity ID provided.";
    exit;
}

// Fetch the opportunity details to populate the form
$sql = "SELECT * FROM opportunities WHERE OpportunityID = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    die("Opportunity not found or query failed: " . mysqli_error($conn));
}

$row = $result->fetch_assoc();
$opportunityName = $row['Opportunity_Name'];
$leadID = $row['LeadID'];
$status = $row['Status'];
$probability = $row['Probability'];
$amount = $row['Amount'];

if (isset($_POST['submit'])) {
    $opportunityName = $_POST['opportunityName']; 
    $leadID = $_POST['leadID'];
    $status = $_POST['status'];
    $probability = $_POST['probability'];
    $amount = $_POST['amount'];

    // Check if the LeadID exists in the leads table
    $checkLead = "SELECT LeadID FROM leads WHERE LeadID = $leadID";
    $checkResult = mysqli_query($conn, $checkLead);
    if (mysqli_num_rows($checkResult) === 0) {
        die("Error: The Lead ID does not exist in the leads table.");
    }

    // Update the opportunity in the database
    $sql = "UPDATE opportunities 
            SET Opportunity_Name = '$opportunityName', LeadID = $leadID, Status = '$status', 
                Probability = $probability, Amount = $amount 
            WHERE OpportunityID = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "
        <script>
            alert('Opportunity updated successfully!');
            window.location.href = 'opportunities.php';
        </script>";
        exit;
    } else {
        die("Error updating opportunity: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Opportunity</title>
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/customer.css">
    <link rel="stylesheet" href="../assets/css/scrol.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
</head>
<body>
    <main>
        <section class="customer-details">
            <h2>Update Opportunity</h2>
            <form action="" method="post">
                <label for="opportunityID">Opportunity ID:</label>
                <input type="number" id="opportunityID" name="opportunityID" value="<?php echo $id; ?>" readonly>

                <label for="opportunityName">Opportunity Name:</label>
                <input type="text" id="opportunityName" name="opportunityName" value="<?php echo htmlspecialchars($opportunityName); ?>" required>

                <label for="leadID">Lead ID:</label>
                <input type="number" id="leadID" name="leadID" value="<?php echo htmlspecialchars($leadID); ?>" required>

                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="Open" <?php if ($status == 'Open') echo 'selected'; ?>>Open</option>
                    <option value="Won" <?php if ($status == 'Won') echo 'selected'; ?>>Won</option>
                    <option value="Lost" <?php if ($status == 'Lost') echo 'selected'; ?>>Lost</option>
                </select>

                <label for="probability">Probability (%):</label>
                <input type="number" id="probability" name="probability" value="<?php echo htmlspecialchars($probability); ?>" step="0.01" min="0" max="100" required>

                <label for="amount">Amount ($):</label>
                <input type="number" id="amount" name="amount" value="<?php echo htmlspecialchars($amount); ?>" step="0.01" min="0" required>

                <div class="form-buttons">
                    <button type="submit" name="submit" class="add-btn">Update</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>

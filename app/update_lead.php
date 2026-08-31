<?php  
include '../includes/connection.php';

$id = intval($_GET['id']);

if (!$id) {
    echo "No lead ID provided.";
    exit;
}

$sql = "SELECT * FROM leads WHERE LeadID = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    die("Lead not found or query failed: " . mysqli_error($conn));
}

$row = $result->fetch_assoc();
$leadName = $row['Lead_name'];
$contactID = $row['ContactID'];
$status = $row['Status'];
$source = $row['Source'];
$addingDate = str_replace(' ', 'T', $row['created_at']);

if (isset($_POST['submit'])) {
    $leadName = $_POST['leadName'];
    $contactID = $_POST['contactID'];
    $status = $_POST['status'];
    $source = $_POST['source'];
    $addingDate = str_replace('T', ' ', $_POST['addingDate']);

    $sql = "UPDATE leads SET Lead_name = '$leadName', ContactID = $contactID, Status = '$status', Source = '$source', created_at = '$addingDate' WHERE LeadID = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "
        <script>
            alert('Lead updated successfully!');
            window.location.href = 'leads.php';
        </script>";
        exit;
    } else {
        die("Error updating lead: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Lead</title>
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/customer.css">
    <link rel="stylesheet" href="../assets/css/scrol.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
</head>
<body>
    <main>
        <section class="customer-details">
            <h2>Update Lead</h2>
            <form action="" method="post">
                <label for="leadID">Lead ID:</label>
                <input type="number" id="leadID" name="leadID" value="<?php echo $id; ?>" readonly>

                <label for="leadName">Lead Name:</label>
                <input type="text" id="leadName" name="leadName" value="<?php echo htmlspecialchars($leadName); ?>" required>

                <label for="contactID">Contact ID:</label>
                <input type="number" id="contactID" name="contactID" value="<?php echo htmlspecialchars($contactID); ?>" required>

                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="New" <?php if ($status == 'New') echo 'selected'; ?>>New</option>
                    <option value="In Progress" <?php if ($status == 'In Progress') echo 'selected'; ?>>In Progress</option>
                    <option value="Closed" <?php if ($status == 'Closed') echo 'selected'; ?>>Closed</option>
                </select>

                <label for="source">Source:</label>
                <input type="text" id="source" name="source" value="<?php echo htmlspecialchars($source); ?>" required>

                <label for="addingDate">Created At:</label>
                <input type="datetime-local" id="addingDate" name="addingDate" value="<?php echo $addingDate; ?>" required>

                <div class="form-buttons">
                    <button type="submit" name="submit" class="add-btn">Update</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>

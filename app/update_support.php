<?php 
include '../includes/connection.php';

$id = intval($_GET['id']); // Ensure $id is an integer to avoid SQL injection

if (!$id) {
    echo "No Ticket ID provided.";
    exit;
}

// Fetch the support ticket details to populate the form
$sql = "SELECT * FROM support WHERE TicketID = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    die("Ticket not found or query failed: " . mysqli_error($conn));
}

$row = $result->fetch_assoc();
$customerID = $row['CustomerID'];
$issue = $row['Issue'];
$status = $row['Status'];
$priority = $row['Priority'];

if (isset($_POST['submit'])) {
    $customerID = $_POST['customerID'];
    $issue = $_POST['issue'];
    $status = $_POST['status'];
    $priority = $_POST['priority'];

    // Check if the CustomerID exists in the customers table
    $checkCustomer = "SELECT customer_id FROM customers WHERE customer_id = $customerID";
    $checkCustomerResult = mysqli_query($conn, $checkCustomer);
    if (mysqli_num_rows($checkCustomerResult) === 0) {
        die("Error: The Customer ID does not exist in the customers table.");
    }

    // Update the support ticket in the database
    $sql = "UPDATE support 
            SET CustomerID = $customerID, Issue = '$issue', Status = '$status', Priority = '$priority' 
            WHERE TicketID = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "
        <script>
            alert('Support ticket updated successfully!');
            window.location.href = 'support.php';
        </script>";
        exit;
    } else {
        die("Error updating support ticket: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Support Ticket</title>
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/customer.css">
    <link rel="stylesheet" href="../assets/css/scrol.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
</head>
<body>
    <main>
        <section class="customer-details">
            <h2>Update Support Ticket</h2>
            <form action="" method="post">
                <label for="ticketID">Ticket ID:</label>
                <input type="number" id="ticketID" name="ticketID" value="<?php echo $id; ?>" readonly>

                <label for="customerID">Customer ID:</label>
                <input type="number" id="customerID" name="customerID" value="<?php echo htmlspecialchars($customerID); ?>" required>

                <label for="issue">Issue:</label>
                <textarea id="issue" name="issue" rows="4" required style="width: 100%; height: 100px; resize: none;"><?php echo htmlspecialchars($issue); ?></textarea>

                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="Open" <?php if ($status == 'Open') echo 'selected'; ?>>Open</option>
                    <option value="In Progress" <?php if ($status == 'In Progress') echo 'selected'; ?>>In Progress</option>
                    <option value="Resolved" <?php if ($status == 'Resolved') echo 'selected'; ?>>Resolved</option>
                    <option value="Closed" <?php if ($status == 'Closed') echo 'selected'; ?>>Closed</option>
                </select>

                <label for="priority">Priority:</label>
                <select id="priority" name="priority" required style="margin-bottom: 15px;" >
                    <option value="Low" <?php if ($priority == 'Low') echo 'selected'; ?>>Low</option>
                    <option value="Medium" <?php if ($priority == 'Medium') echo 'selected'; ?>>Medium</option>
                    <option value="High" <?php if ($priority == 'High') echo 'selected'; ?>>High</option>
                    <option value="Urgent" <?php if ($priority == 'Urgent') echo 'selected'; ?>>Urgent</option>
                </select>

                <div class="form-buttons">
                    <button type="submit" name="submit" class="add-btn">Update</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>

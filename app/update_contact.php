<?php
include '../includes/connection.php';

$id = intval($_GET['id']); // Ensure $id is an integer to avoid SQL injection


if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
} else {
    echo "No contact ID provided.";
}

$sql = "SELECT * FROM contacts WHERE contactID = $id";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$row = $result->fetch_assoc();
$customerID = $row['customerID'];
$email = $row['email'];
$phone = $row['phone'];
$addingDate = $row['addingDate'];

if (isset($_POST['submit'])) {
    $customerID = $_POST['customerID'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $addingDate = $_POST['addingDate'];

    $sql = "UPDATE contacts SET customerID = '$customerID', email = '$email', phone = '$phone', addingDate = '$addingDate' WHERE contactID = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "
        <script>
            alert('Contact updated successfully!');
            window.location.href = 'contact.php';
        </script>";
        exit;
    } else {
        die("Error updating contact: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Relationship System</title>
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/customer.css">
    <link rel="stylesheet" href="../assets/css/scrol.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
</head>
<body>
    <main>
        <section class="customer-details">
            <h2>Customer Details</h2>
            <form id="contactForm" action="update_Contact.php?id=<?php echo $id; ?>" method="POST">
                    <label for="contactID">Contact ID:</label>
                    <input type="number" id="contactID" name="contactID" value="<?php echo $id; ?>" readonly>

                    <label for="customerID">Customer ID:</label>
                    <input type="number" id="customerID" name="customerID" value="<?php echo $customerID; ?>" required>

                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" value="<?php echo $email;?>" required>

                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone" value="<?php echo $phone; ?>" required>

                    <label for="addingDate">Adding Date:</label>
                    <input type="date" id="addingDate" name="addingDate" value="<?php echo $addingDate; ?>" required>

                    <div class="form-buttons">
                        <button type="submit" name="submit" class="add-btn" onclick=showSuccessMessage(event)>Update</button>
                    </div>
                </form>
        </section>
    </main>
</body>
</html>

<?php
include '../includes/connection.php';

$id = intval($_GET['id']); // Ensure $id is an integer to avoid SQL injection

$sql = "SELECT * FROM customers WHERE customer_id = $id";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$row = $result->fetch_assoc();
$name = $row['customer_name'];
$address = $row['address'];
$phone = $row['phone'];
$addingDate = $row['adding_date'];

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $addingDate = $_POST['addingDate'];

    $sql = "UPDATE customers SET customer_name = '$name', address = '$address', phone = '$phone', adding_date = '$addingDate' WHERE customer_id = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "
        <script>
            alert('Customer updated successfully!');
            window.location.href = 'customer.php';
        </script>";
        exit;
    } else {
        die("Error updating customer: " . mysqli_error($conn));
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
            <form id="customerForm" action="update_customer.php?id=<?php echo $id; ?>" method="post">
                <label for="customerID">Customer ID:</label>
                <input type="number" id="customerID" name="customerID" value="<?php echo $id; ?>" readonly>

                <label for="customerName">Customer Name:</label>
                <input type="text" id="customerName" name="name" value="<?php echo $name; ?>" required>

                <label for="address">Address:</label>
                <input type="text" id="address" name="address" value="<?php echo $address; ?>" required>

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

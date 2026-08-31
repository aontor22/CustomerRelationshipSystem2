<?php 
include '../includes/connection.php';

$id = intval($_GET['id']); // Ensure $id is an integer to avoid SQL injection

if (!$id) {
    echo "No sale ID provided.";
    exit;
}

// Fetch the sale details to populate the form
$sql = "SELECT * FROM sales WHERE SaleID = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    die("Sale not found or query failed: " . mysqli_error($conn));
}

$row = $result->fetch_assoc();
$customerID = $row['CustomerID'];
$productID = $row['ProductID'];
$price = $row['Price'];
$quantity = $row['Quantity'];
$saleDate = $row['SaleDate'];

if (isset($_POST['submit'])) {
    $customerID = $_POST['customerID'];
    $productID = $_POST['productID'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $saleDate = $_POST['saleDate'];

    // Check if the CustomerID exists in the customers table
    $checkCustomer = "SELECT customer_id FROM customers WHERE customer_id = $customerID";
    $checkCustomerResult = mysqli_query($conn, $checkCustomer);
    if (mysqli_num_rows($checkCustomerResult) === 0) {
        die("Error: The Customer ID does not exist in the customers table.");
    }

    // Update the sale in the database
    $sql = "UPDATE sales 
            SET CustomerID = $customerID, ProductID = $productID, Price = $price, 
                Quantity = $quantity, SaleDate = '$saleDate' 
            WHERE SaleID = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "
        <script>
            alert('Sale updated successfully!');
            window.location.href = 'sales.php';
        </script>";
        exit;
    } else {
        die("Error updating sale: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Sale</title>
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/customer.css">
    <link rel="stylesheet" href="../assets/css/scrol.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
</head>
<body>
    <main>
        <section class="customer-details">
            <h2>Update Sale</h2>
            <form action="" method="post">
                <label for="saleID">Sale ID:</label>
                <input type="number" id="saleID" name="saleID" value="<?php echo $id; ?>" readonly>

                <label for="customerID">Customer ID:</label>
                <input type="number" id="customerID" name="customerID" value="<?php echo htmlspecialchars($customerID); ?>" required>

                <label for="productID">Product ID:</label>
                <input type="number" id="productID" name="productID" value="<?php echo htmlspecialchars($productID); ?>" required>

                <label for="price">Price ($):</label>
                <input type="number" id="price" name="price" value="<?php echo htmlspecialchars($price); ?>" step="0.01" min="0" required>

                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" value="<?php echo htmlspecialchars($quantity); ?>" min="1" required>

                <label for="saleDate">Sale Date:</label>
                <input type="date" id="saleDate" name="saleDate" value="<?php echo htmlspecialchars($saleDate); ?>" required>

                <div class="form-buttons">
                    <button type="submit" name="submit" class="add-btn">Update</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>

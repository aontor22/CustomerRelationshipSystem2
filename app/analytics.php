<?php
session_start();

require '../includes/connection.php';

// Check if the admin is logged in
if (isset($_SESSION['id'])) {
    $adminId = $_SESSION['id'];

    // Query the database for the admin name
    $sql = "SELECT adminname FROM admin WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $adminId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $adminName = htmlspecialchars($row['adminname']);
    } else {
        $adminName = "Unknown Admin";
    }
} else {
    $adminName = "Guest";
}

$sql = "SELECT MAX(ReportID) AS max_id FROM analytics";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$nextCustomerId = $row['max_id'] + 1;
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

    <div class="dashboard-container">
        <!-- Header Section -->
        <header>
            <div class="header-logo">
                <img src="../assets/img/crsm.png" alt="CMS Logo" class="header-logo-img">
            </div>
            <h1>Welcome, Admin! <?php echo $adminName;?></h1>
            <div class="datetime">
                <p id="time"></p>
                <p id="date"></p>
            </div>
        </header>

        <!-- Navigation Bar -->
        
        <nav>
            <ul>
                <li><a href="demo.php" id="dashboard">Dashboard</a></li>
                <li><a href="customer.php" id="customer">Customer</a></li>
                <li><a href="contact.php" id="contacts">Contacts</a></li>
                <li><a href="leads.php" id="leads">Leads</a></li>
                <li><a href="opportunities.php" id="opportunities">Opportunities</a></li>
                <li><a href="sales.php" id="sales">Sales</a></li>
                <li><a href="marketing.php" id="marketing">Marketing</a></li>
                <li><a href="support.php" id="support">Support</a></li>
                <li><a href="analytics.php" id="analytics">Analytics</a></li>
            </ul>
        </nav>
        <main>
            <section class="customer-details">
                <h2>Analytics Details</h2>
                <form id="customerForm" action="add_customers.php" method="post">
                    <label for="reportID">Report ID:</label>
                    <input type="number" id="reportID" name="reportID" value="<?php echo $nextCustomerId; ?>" readonly>

                    <label for="opportunityID">Opportunity ID:</label>
                    <input type="number" id="opportunityID" name="opportunityID" required>

                    <label for="salesID">Sales ID:</label>
                    <input type="number" id="salesID" name="salesID" required>

                    <label for="marketingID">Marketing ID:</label>
                    <input type="number" id="marketingID" name="marketingID" required>

                    <div class="form-buttons">
                        <button type="submit" class="add-btn">Add</button>
                        <button type="reset" class="refresh-btn">Refresh</button>
                    </div>
                </form>
            </section>
            <section class="customer-list">
                <h2>Analytics List</h2>
                <div class="customer-table-container">
                    <table class="table table-bordered" id="analyticsTable">
                        <thead>
                            <tr>
                                <th>Report ID</th>
                                <th>Opportunity ID</th>
                                <th>Sales ID</th>
                                <th>Marketing ID</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="customerTableBody">
                            <?php include 'display_analytic.php'; ?>
                        </tbody>
                    </table>
                </div>
                <div class="table-buttons">
                    <button onclick="analyticsdownloadPDF()" class="print-btn">Print</button>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </section>
        </main>

        <!-- Footer Section -->

        <footer class="footer">
            
            <div class="footer-left">
                <div class="footer-logo">
                    <img src="../assets/img/crsm.png" alt="CMS Logo" class="header-logo-img">
                </div>
                <p>Interactively unleash interactive best practices before technically sound portals.</p>
                <div class="socials">
                    <a href="https://x.com/UdoyChowdhury4"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.facebook.com/Aontor22"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://github.com/aontor22"><i class="fa-brands fa-github"></i></a>
                    <a href="https://www.instagram.com/aontor22/"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <ul class="footer-right">
                <li>
                    <h2 class="h2">Support</h2>
                    <ul class="box">
                        <li><a href="#">Help</a></li>
                        <li><a href="#">Tech Support</a></li>
                        <li><a href="#">Network Status</a></li>
                        <li><a href="#">Contact Support</a></li>
                    </ul>
                </li>
            </ul>
            <div class="footer-bottom">
                <p>Copyrights &copy; 2024. All rights reserved by Udoy Chowdhury.</p>
            </div>
        </footer>
    </div>
    
    <script src="../assets/js/time.js"></script>
    <script src="../assets/js/print.js"></script>
    <script src="https://kit.fontawesome.com/61813eadc5.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
</body>
</html>
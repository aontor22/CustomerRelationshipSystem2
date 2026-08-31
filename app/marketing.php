<?php
session_start();
require '../includes/connection.php';

// Check if the admin is logged in
$adminName = "Guest";
if (isset($_SESSION['id'])) {
    $adminId = $_SESSION['id'];

    // Use prepared statement to fetch admin name
    $stmt = $conn->prepare("SELECT adminname FROM admin WHERE id = ?");
    $stmt->bind_param("i", $adminId);
    $stmt->execute();
    $result = $stmt->get_result();
    $adminName = $result->num_rows > 0 ? htmlspecialchars($result->fetch_assoc()['adminname']) : "Unknown Admin";
}

// Fetch next CampaignID
$nextCustomerId = 1;
$sql = "SELECT MAX(CampaignID) AS max_id FROM marketing";
$result = $conn->query($sql);
if ($result && $row = $result->fetch_assoc()) {
    $nextCustomerId = $row['max_id'] + 1;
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
    <div class="dashboard-container">
        <!-- Header Section -->
        <header>
            <div class="header-logo">
                <img src="../assets/img/crsm.png" alt="CMS Logo" class="header-logo-img">
            </div>
            <h1>Welcome, Admin! <?php echo $adminName; ?></h1>
            <div class="datetime">
                <p id="time"></p>
                <p id="date"></p>
            </div>
        </header>

        <!-- Navigation Bar -->
        <nav>
            <ul>
                <li><a href="demo.php">Dashboard</a></li>
                <li><a href="customer.php">Customer</a></li>
                <li><a href="contact.php">Contacts</a></li>
                <li><a href="leads.php">Leads</a></li>
                <li><a href="opportunities.php">Opportunities</a></li>
                <li><a href="sales.php">Sales</a></li>
                <li><a href="marketing.php">Marketing</a></li>
                <li><a href="support.php">Support</a></li>
                <li><a href="analytics.php">Analytics</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main>
            <section class="customer-details">
                <h2>Marketing Details</h2>
                <form id="customerForm" action="add_market.php" method="post">
                    <label for="CampaignID">Campaign ID:</label>
                    <input type="number" id="CampaignID" name="CampaignID" value="<?php echo $nextCustomerId; ?>" readonly>

                    <label for="leadID">Lead ID:</label>
                    <input type="number" id="leadID" name="leadID" required>

                    <label for="CampaignName">Campaign Name:</label>
                    <input type="text" id="CampaignName" name="CampaignName" required>

                    <label for="Channel">Channel:</label>
                    <input type="text" id="Channel" name="Channel" required>

                    <label for="Cost">Cost ($):</label>
                    <input type="number" id="Cost" name="Cost" required>

                    <div class="form-buttons">
                        <button type="submit" class="add-btn">Add</button>
                        <button type="reset" class="refresh-btn">Refresh</button>
                    </div>
                </form>
            </section>
            <section class="customer-list">
                <h2>Marketing List</h2>
                <div class="customer-table-container">
                    <table class="table table-bordered" id="marketingTable">
                        <thead>
                            <tr>
                                <th>Campaign ID</th>
                                <th>Lead ID</th>
                                <th>Campaign Name</th>
                                <th>Channel</th>
                                <th>Cost ($)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="marketTableBody">
                            <?php include 'display_market.php'; ?>
                        </tbody>
                    </table>
                </div>
                <div class="table-buttons">
                    <button onclick="marketingDownloadPDF()" class="print-btn">Print</button>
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
                <p>Interactively unleash best practices before sound portals.</p>
                <div class="socials">
                    <a href="https://x.com/UdoyChowdhury4"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.facebook.com/Aontor22"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://github.com/aontor22"><i class="fa-brands fa-github"></i></a>
                    <a href="https://www.youtube.com/@CADCraftedCreations"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
            <ul class="footer-right">
                <li>
                    <h2>Support</h2>
                    <ul>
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
    <script src="../assets/js/market.js"></script>
    <script src="../assets/js/print.js"></script>
    <script src="https://kit.fontawesome.com/61813eadc5.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
</body>
</html>

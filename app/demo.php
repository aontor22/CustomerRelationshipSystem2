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

// Query to get the total number of customers
$totalCustomersQuery = "SELECT COUNT(*) AS total FROM customers";
$totalResult = $conn->query($totalCustomersQuery);
$totalCustomers = $totalResult->fetch_assoc()['total'];

// Query to get the number of new customers added today
$newCustomersQuery = "SELECT COUNT(*) AS new_customers FROM customers WHERE DATE(adding_date) = CURDATE()";
$newResult = $conn->query($newCustomersQuery);
$newCustomers = $newResult->fetch_assoc()['new_customers'];

// Query to get total contacts and new contacts today
$totalContactsQuery = "SELECT COUNT(*) AS total FROM contacts";
$totalContactsResult = $conn->query($totalContactsQuery);
$totalContacts = $totalContactsResult->fetch_assoc()['total'];

$newContactsQuery = "SELECT COUNT(*) AS new_contacts FROM contacts WHERE DATE(addingDate) = CURDATE()";
$newContactsResult = $conn->query($newContactsQuery);
$newContacts = $newContactsResult->fetch_assoc()['new_contacts'];

// Query to get total leads, new leads, and their status
$totalLeadsQuery = "SELECT COUNT(*) AS total FROM leads";
$totalLeadsResult = $conn->query($totalLeadsQuery);
$totalLeads = $totalLeadsResult->fetch_assoc()['total'];

$newLeadsQuery = "SELECT COUNT(*) AS new_leads FROM leads WHERE DATE(created_at) = CURDATE()";
$newLeadsResult = $conn->query($newLeadsQuery);
$newLeads = $newLeadsResult->fetch_assoc()['new_leads'];

// Query to get open and closed opportunities
$openOpportunitiesQuery = "SELECT COUNT(*) AS open FROM opportunities WHERE status = 'open'";
$openOpportunitiesResult = $conn->query($openOpportunitiesQuery);
$openOpportunities = $openOpportunitiesResult->fetch_assoc()['open'];

$closedOpportunitiesQuery = "SELECT COUNT(*) AS Won FROM opportunities WHERE status = 'Won'";
$closedOpportunitiesResult = $conn->query($closedOpportunitiesQuery);
$closedOpportunities = $closedOpportunitiesResult->fetch_assoc()['Won'];

// Query to get total sales revenue and new sales
$totalRevenueQuery = "SELECT SUM(Price * Quantity) AS total FROM sales";
$totalRevenueResult = $conn->query($totalRevenueQuery);
$totalRevenue = $totalRevenueResult->fetch_assoc()['total'];

$newSalesQuery = "SELECT COUNT(*) AS new_sales FROM sales WHERE DATE(SaleDate) = CURDATE()";
$newSalesResult = $conn->query($newSalesQuery);
$newSales = $newSalesResult->fetch_assoc()['new_sales'];

// Query to get total campaigns and their cost
$totalCampaignsQuery = "SELECT COUNT(*) AS campaigns FROM marketing";
$totalCampaignsResult = $conn->query($totalCampaignsQuery);
$totalCampaigns = $totalCampaignsResult->fetch_assoc()['campaigns'];

$totalCostQuery = "SELECT SUM(Cost) AS total_cost FROM marketing";
$totalCostResult = $conn->query($totalCostQuery);
$totalCost = $totalCostResult->fetch_assoc()['total_cost'];

// Query to get open and resolved tickets
$openTicketsQuery = "SELECT COUNT(*) AS open_tickets FROM support WHERE status = 'open'";
$openTicketsResult = $conn->query($openTicketsQuery);
$openTickets = $openTicketsResult->fetch_assoc()['open_tickets'];

$resolvedTicketsQuery = "SELECT COUNT(*) AS resolved_tickets FROM support WHERE status = 'resolved'";
$resolvedTicketsResult = $conn->query($resolvedTicketsQuery);
$resolvedTickets = $resolvedTicketsResult->fetch_assoc()['resolved_tickets'];

// Query to get the number of reports generated
$reportsQuery = "SELECT COUNT(*) AS reports FROM analytics";
$reportsResult = $conn->query($reportsQuery);
$reportsGenerated = $reportsResult->fetch_assoc()['reports'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Relationship System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/navbar.css">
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

        <!-- Main Content Section -->
        <main>
            <div class="card-container">
                <div class="card">
                    <h3>Customers</h3>
                    <p>Total Customers: <span><?php echo $totalCustomers; ?></span></p>
                    <p>New Customers: <span><?php echo $newCustomers; ?></span></p>
                </div>
                <div class="card">
                    <h3>Contacts</h3>
                    <p>Total Contacts: <span><?php echo $totalContacts; ?></span></p>
                    <p>New Contacts: <span><?php echo $newContacts; ?></span></p>
                </div>
                <div class="card">
                    <h3>Leads</h3>
                    <p>Total Leads: <span><?php echo $totalLeads; ?></span></p>
                    <p>New Leads: <span><?php echo $newLeads; ?></span></p>
                </div>
                <div class="card">
                    <h3>Opportunities</h3>
                    <p>Open Opportunities: <span><?php echo $openOpportunities; ?></span></p>
                    <p>Closed-Won: <span><?php echo $closedOpportunities; ?></span></p>
                </div>
                <div class="card">
                    <h3>Sales</h3>
                    <p>Total Revenue ($): <span><?php echo number_format($totalRevenue, 2); ?></span></p>
                    <p>New Sales: <span><?php echo $newSales; ?></span></p>
                </div>
                <div class="card">
                    <h3>Marketing</h3>
                    <p>Campaigns: <span><?php echo $totalCampaigns; ?></span></p>
                    <p>Total Cost ($): <span><?php echo number_format($totalCost, 2); ?></span></p>
                </div>
                <div class="card">
                    <h3>Support</h3>
                    <p>Open Tickets: <span><?php echo $openTickets; ?></span></p>
                    <p>Resolved Tickets: <span><?php echo $resolvedTickets; ?></span></p>
                </div>
                <div class="card">
                    <h3>Analytics</h3>
                    <p>Reports Generated: <span><?php echo $reportsGenerated; ?></span></p>
                </div>
            </div>
        </main>
        <div class="inputBox">
            <a href="logout.php"><input type="submit" value="Logout"></a>
        </div>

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
                    <a href="https://www.youtube.com/@CADCraftedCreations"><i class="fa-brands fa-youtube"></i></a>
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
    <script src="https://kit.fontawesome.com/61813eadc5.js" crossorigin="anonymous"></script>
</body>
</html>

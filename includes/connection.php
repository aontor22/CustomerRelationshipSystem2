<?php
$host = "localhost";
$dbname = "crms";
$username = "root";
$password = "";

// Connect to the MySQL server WITHOUT selecting a database yet,
// so that on a brand-new device (fresh XAMPP install) we can create
// the "crms" database ourselves instead of erroring out.
$conn = new mysqli($host, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 1) Create the database if it doesn't exist yet (safe to run every time).
$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($dbname);

// 2) Only build the tables the first time the app ever runs on this
//    machine. We check for one "marker" table instead of re-running every
//    CREATE TABLE statement on every single page load.
$tablesExist = $conn->query("SHOW TABLES LIKE 'customers'");

if ($tablesExist && $tablesExist->num_rows === 0) {
    $statements = [
        "CREATE TABLE IF NOT EXISTS `admin` (
            id INT AUTO_INCREMENT PRIMARY KEY,
            adminname VARCHAR(100) NOT NULL UNIQUE,
            email VARCHAR(150) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL
        )",
        "CREATE TABLE IF NOT EXISTS `admins` (
            id INT AUTO_INCREMENT PRIMARY KEY,
            adminname VARCHAR(100) NOT NULL UNIQUE,
            email VARCHAR(150) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL
        )",
        "CREATE TABLE IF NOT EXISTS `customers` (
            customer_id INT AUTO_INCREMENT PRIMARY KEY,
            customer_name VARCHAR(150) NOT NULL,
            address VARCHAR(255),
            phone VARCHAR(30),
            adding_date DATE
        )",
        "CREATE TABLE IF NOT EXISTS `contacts` (
            contactID INT AUTO_INCREMENT PRIMARY KEY,
            customerID INT NOT NULL,
            email VARCHAR(150),
            phone VARCHAR(30),
            addingDate DATE,
            FOREIGN KEY (customerID) REFERENCES customers(customer_id) ON DELETE CASCADE
        )",
        "CREATE TABLE IF NOT EXISTS `leads` (
            LeadID INT AUTO_INCREMENT PRIMARY KEY,
            Lead_name VARCHAR(150) NOT NULL,
            ContactID INT NOT NULL,
            Status VARCHAR(50),
            Source VARCHAR(100),
            created_at DATETIME,
            FOREIGN KEY (ContactID) REFERENCES contacts(contactID) ON DELETE CASCADE
        )",
        "CREATE TABLE IF NOT EXISTS `marketing` (
            CampaignID INT AUTO_INCREMENT PRIMARY KEY,
            LeadID INT NOT NULL,
            CampaignName VARCHAR(150),
            Channel VARCHAR(100),
            Cost DECIMAL(10,2),
            FOREIGN KEY (LeadID) REFERENCES leads(LeadID) ON DELETE CASCADE
        )",
        "CREATE TABLE IF NOT EXISTS `opportunities` (
            OpportunityID INT AUTO_INCREMENT PRIMARY KEY,
            Opportunity_Name VARCHAR(150),
            LeadID INT NOT NULL,
            Status VARCHAR(50),
            Probability DECIMAL(5,2),
            Amount DECIMAL(12,2),
            FOREIGN KEY (LeadID) REFERENCES leads(LeadID) ON DELETE CASCADE
        )",
        "CREATE TABLE IF NOT EXISTS `sales` (
            SaleID INT AUTO_INCREMENT PRIMARY KEY,
            CustomerID INT NOT NULL,
            ProductID INT,
            Price DECIMAL(10,2),
            Quantity INT,
            SaleDate DATE,
            FOREIGN KEY (CustomerID) REFERENCES customers(customer_id) ON DELETE CASCADE
        )",
        "CREATE TABLE IF NOT EXISTS `support` (
            TicketID INT AUTO_INCREMENT PRIMARY KEY,
            CustomerID INT NOT NULL,
            Issue TEXT,
            Status VARCHAR(50),
            Priority VARCHAR(20),
            FOREIGN KEY (CustomerID) REFERENCES customers(customer_id) ON DELETE CASCADE
        )",
        "CREATE TABLE IF NOT EXISTS `analytics` (
            ReportID INT AUTO_INCREMENT PRIMARY KEY,
            OpportunityID INT,
            SalesID INT,
            MarketingID INT,
            FOREIGN KEY (OpportunityID) REFERENCES opportunities(OpportunityID) ON DELETE SET NULL,
            FOREIGN KEY (SalesID) REFERENCES sales(SaleID) ON DELETE SET NULL,
            FOREIGN KEY (MarketingID) REFERENCES marketing(CampaignID) ON DELETE SET NULL
        )",
    ];

    foreach ($statements as $sql) {
        if (!$conn->query($sql)) {
            die("Auto-setup failed while creating tables: " . $conn->error);
        }
    }

    // 3) Seed one default admin login so you can sign in immediately on a
    //    fresh device instead of being locked out with an empty admin table.
    //    Username: admin   Password: admin123  -- change this after first login.
    $defaultUser = "admin";
    $defaultEmail = "admin@crms.local";
    $defaultHash = password_hash("admin123", PASSWORD_BCRYPT);

    $seed = $conn->prepare("INSERT INTO admin (adminname, email, password) VALUES (?, ?, ?)");
    $seed->bind_param("sss", $defaultUser, $defaultEmail, $defaultHash);
    $seed->execute();

    $seed2 = $conn->prepare("INSERT INTO admins (adminname, email, password) VALUES (?, ?, ?)");
    $seed2->bind_param("sss", $defaultUser, $defaultEmail, $defaultHash);
    $seed2->execute();
}
?>

<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="navbar">
    <ul>
        <li><a href="dashboard.php" class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a></li>
        <li><a href="customer.php" class="<?= $currentPage == 'customer.php' ? 'active' : '' ?>">Customer</a></li>
        <li><a href="contacts.php" class="<?= $currentPage == 'contacts.php' ? 'active' : '' ?>">Contacts</a></li>
        <li><a href="leads.php" class="<?= $currentPage == 'leads.php' ? 'active' : '' ?>">Leads</a></li>
        <li><a href="opportunities.php" class="<?= $currentPage == 'opportunities.php' ? 'active' : '' ?>">Opportunities</a></li>
        <li><a href="sales.php" class="<?= $currentPage == 'sales.php' ? 'active' : '' ?>">Sales</a></li>
        <li><a href="marketing.php" class="<?= $currentPage == 'marketing.php' ? 'active' : '' ?>">Marketing</a></li>
        <li><a href="support.php" class="<?= $currentPage == 'support.php' ? 'active' : '' ?>">Support</a></li>
        <li><a href="analytics.php" class="<?= $currentPage == 'analytics.php' ? 'active' : '' ?>">Analytics</a></li>
    </ul>
</div>

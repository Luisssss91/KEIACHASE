<?php
// Get current page for active state
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Sidebar -->
<div class="sidebar">
    <div class="logo">
        <i class="fas fa-store"></i>
        <h1>KEIA CHASE STORE</h1>
    </div>
    <ul class="nav-links">
        <li class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        </li>
        <li class="<?php echo $current_page == 'inventory.php' ? 'active' : ''; ?>">
            <a href="inventory.php"><i class="fas fa-boxes"></i> Inventory</a>
        </li>
        <li class="<?php echo $current_page == 'orders.php' ? 'active' : ''; ?>">
            <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
        </li>
        <li class="<?php echo $current_page == 'customers.php' ? 'active' : ''; ?>">
            <a href="customers.php"><i class="fas fa-users"></i> Customers</a>
        </li>
        <li class="<?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
            <a href="reports.php"><i class="fas fa-chart-line"></i> Sales Reports</a>
        </li>
        <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
        <li><a href="#"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>
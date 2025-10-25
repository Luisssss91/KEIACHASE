<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';
?>

<?php require_once 'includes/sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content">
    <div class="header">
        <h2>Sales Reports</h2>
        <div class="user-info">
            <img src="https://scontent.fdvo1-2.fna.fbcdn.net/v/t39.30808-1/522709280_122116437560921243_5942889586096430224_n.jpg?stp=dst-jpg_s200x200_tt6&_nc_cat=107&ccb=1-7&_nc_sid=e99d92&_nc_eui2=AeF7zZtJg2VDDV5UQiCuhFt09q4vCZmlG-32ri8JmaUb7RXqSlqqSRJkljMO5hfqLQEbCkcD6Gh8cWnrqZbUgBQM&_nc_ohc=3x2nUjr2KK8Q7kNvwFruRRD&_nc_oc=AdmZN9QlTosxw1_P0SeutAvHE9XN1gXsh1DMKeJZuClUmReRwX8jetv8R1xngfayZrI&_nc_zt=24&_nc_ht=scontent.fdvo1-2.fna&_nc_gid=eMXQ4sgg_Jpl5DSYaOeu-Q&oh=00_AfegSRd_C2Gj5-MREhAq6UYy6NhKiqxi1AAJAjl4FdxiWg&oe=690252C7" alt="User">
            <div>
                <h4>Dev.Suil</h4>
                <p>Store Manager</p>
            </div>
        </div>
    </div>

    <!-- Sales Report Chart -->
    <div class="chart-container">
        <div class="chart-header">
            <h3>Sales Performance</h3>
            <div>
                <button class="btn btn-primary">Daily</button>
                <button class="btn">Weekly</button>
                <button class="btn">Monthly</button>
            </div>
        </div>
        <div class="chart-placeholder">
            <i class="fas fa-chart-bar"></i> Sales Chart Visualization
        </div>
    </div>

    <!-- Top Selling Products -->
    <div class="module-section">
        <div class="section-header">
            <h3>Top Selling Products</h3>
            <button class="btn btn-primary"><i class="fas fa-download"></i> Export Report</button>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Units Sold</th>
                    <th>Total Revenue</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>PRD-001</td>
                    <td>Wireless Bluetooth Headphones</td>
                    <td>Electronics</td>
                    <td>142</td>
                    <td>$11,358.58</td>
                </tr>
                <tr>
                    <td>PRD-004</td>
                    <td>Smart Fitness Tracker</td>
                    <td>Electronics</td>
                    <td>98</td>
                    <td>$4,899.02</td>
                </tr>
                <tr>
                    <td>PRD-002</td>
                    <td>Stainless Steel Water Bottle</td>
                    <td>Home & Kitchen</td>
                    <td>76</td>
                    <td>$1,899.24</td>
                </tr>
                <tr>
                    <td>PRD-003</td>
                    <td>Organic Cotton T-Shirt</td>
                    <td>Clothing</td>
                    <td>63</td>
                    <td>$1,259.37</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Sales Summary -->
    <div class="module-section">
        <div class="section-header">
            <h3>Sales Summary</h3>
            <div>
                <button class="btn">Today</button>
                <button class="btn">This Week</button>
                <button class="btn btn-primary">This Month</button>
                <button class="btn">This Year</button>
            </div>
        </div>
        
        <div class="dashboard-cards">
            <div class="card card-1">
                <div class="card-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3>342</h3>
                <p>Total Orders</p>
            </div>
            <div class="card card-2">
                <div class="card-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <h3>$12,847</h3>
                <p>Total Revenue</p>
            </div>
            <div class="card card-3">
                <div class="card-icon">
                    <i class="fas fa-box"></i>
                </div>
                <h3>879</h3>
                <p>Units Sold</p>
            </div>
            <div class="card card-4">
                <div class="card-icon">
                    <i class="fas fa-user"></i>
                </div>
                <h3>214</h3>
                <p>New Customers</p>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
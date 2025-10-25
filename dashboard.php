<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';

$stats = getDashboardStats();
?>

<?php require_once 'includes/sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content">
    <div class="header">
        <h2>Store Management Dashboard</h2>
        <div class="user-info">
            <img src="https://scontent.fdvo1-2.fna.fbcdn.net/v/t39.30808-1/522709280_122116437560921243_5942889586096430224_n.jpg?stp=dst-jpg_s200x200_tt6&_nc_cat=107&ccb=1-7&_nc_sid=e99d92&_nc_eui2=AeF7zZtJg2VDDV5UQiCuhFt09q4vCZmlG-32ri8JmaUb7RXqSlqqSRJkljMO5hfqLQEbCkcD6Gh8cWnrqZbUgBQM&_nc_ohc=3x2nUjr2KK8Q7kNvwFruRRD&_nc_oc=AdmZN9QlTosxw1_P0SeutAvHE9XN1gXsh1DMKeJZuClUmReRwX8jetv8R1xngfayZrI&_nc_zt=24&_nc_ht=scontent.fdvo1-2.fna&_nc_gid=eMXQ4sgg_Jpl5DSYaOeu-Q&oh=00_AfegSRd_C2Gj5-MREhAq6UYy6NhKiqxi1AAJAjl4FdxiWg&oe=690252C7" alt="User">
            <div>
                <h4>Dev.Suil</h4>
                <p>Store Manager</p>
            </div>
        </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="dashboard-cards">
        <div class="card card-1">
            <div class="card-icon">
                <i class="fas fa-boxes"></i>
            </div>
            <h3><?php echo $stats['total_products']; ?></h3>
            <p>Total Products</p>
        </div>
        <div class="card card-2">
            <div class="card-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h3><?php echo $stats['orders_today']; ?></h3>
            <p>Orders Today</p>
        </div>
        <div class="card card-3">
            <div class="card-icon">
                <i class="fas fa-users"></i>
            </div>
            <h3><?php echo $stats['total_customers']; ?></h3>
            <p>Registered Customers</p>
        </div>
        <div class="card card-4">
            <div class="card-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <h3>₱<?php echo number_format($stats['today_revenue'], 2); ?></h3>
            <p>Today's Revenue</p>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="module-section">
        <div class="section-header">
            <h3>Recent Orders</h3>
            <a href="orders.php" class="btn btn-primary">View All Orders</a>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $orders = getAllOrders();
                $counter = 0;
                foreach($orders as $order) {
                    if ($counter >= 5) break;
                    $status_class = 'status-' . $order['status'];
                    echo "<tr>
                        <td>{$order['order_id']}</td>
                        <td>{$order['customer_name']}</td>
                        <td>" . date('M j, Y', strtotime($order['order_date'])) . "</td>
                        <td>$" . number_format($order['total_amount'], 2) . "</td>
                        <td><span class='status {$status_class}'>" . ucfirst($order['status']) . "</span></td>
                    </tr>";
                    $counter++;
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Low Stock Alert -->
    <div class="module-section">
        <div class="section-header">
            <h3>Inventory Alerts</h3>
        </div>
        
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <strong>Low Stock Alert:</strong> Some products are running low and need restocking.
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $products = getAllProducts();
                $lowStockCount = 0;
                foreach($products as $product) {
                    if ($product['stock'] <= 10 && $product['stock'] > 0) {
                        echo "<tr>
                            <td>{$product['product_id']}</td>
                            <td>{$product['name']}</td>
                            <td>{$product['category']}</td>
                            <td>{$product['stock']}</td>
                            <td><span class='status status-pending'>Low Stock</span></td>
                        </tr>";
                        $lowStockCount++;
                    } elseif ($product['stock'] == 0) {
                        echo "<tr>
                            <td>{$product['product_id']}</td>
                            <td>{$product['name']}</td>
                            <td>{$product['category']}</td>
                            <td>{$product['stock']}</td>
                            <td><span class='status status-cancelled'>Out of Stock</span></td>
                        </tr>";
                        $lowStockCount++;
                    }
                    
                    if ($lowStockCount >= 5) break;
                }
                
                if ($lowStockCount == 0) {
                    echo "<tr><td colspan='5' style='text-align: center;'>No low stock alerts at this time.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
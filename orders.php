<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';

$orders = getAllOrders();
?>

<?php require_once 'includes/sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content">
    <div class="header">
        <h2>Order Management</h2>
        <div class="user-info">
            <img src="https://scontent.fdvo1-2.fna.fbcdn.net/v/t39.30808-1/522709280_122116437560921243_5942889586096430224_n.jpg?stp=dst-jpg_s200x200_tt6&_nc_cat=107&ccb=1-7&_nc_sid=e99d92&_nc_eui2=AeF7zZtJg2VDDV5UQiCuhFt09q4vCZmlG-32ri8JmaUb7RXqSlqqSRJkljMO5hfqLQEbCkcD6Gh8cWnrqZbUgBQM&_nc_ohc=3x2nUjr2KK8Q7kNvwFruRRD&_nc_oc=AdmZN9QlTosxw1_P0SeutAvHE9XN1gXsh1DMKeJZuClUmReRwX8jetv8R1xngfayZrI&_nc_zt=24&_nc_ht=scontent.fdvo1-2.fna&_nc_gid=eMXQ4sgg_Jpl5DSYaOeu-Q&oh=00_AfegSRd_C2Gj5-MREhAq6UYy6NhKiqxi1AAJAjl4FdxiWg&oe=690252C7" alt="User">
            <div>
                <h4>Dev.Suil</h4>
                <p>Store Manager</p>
            </div>
        </div>
    </div>

    <!-- Order Management Module -->
    <div class="module-section">
        <div class="section-header">
            <h3>Recent Orders</h3>
            <button class="btn btn-primary" onclick="openModal('addOrderModal')">
                <i class="fas fa-plus"></i> New Order
            </button>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $order): 
                    $status_class = 'status-' . $order['status'];
                ?>
                <tr>
                    <td><?php echo $order['order_id']; ?></td>
                    <td><?php echo $order['customer_name']; ?></td>
                    <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>
                    <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                    <td><span class="status <?php echo $status_class; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                    <td class="action-buttons">
                        <button class="action-btn action-edit">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button class="action-btn action-delete">
                            <i class="fas fa-print"></i> Print
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Order Modal -->
<div id="addOrderModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Create New Order</h3>
            <span class="close" onclick="closeModal('addOrderModal')">&times;</span>
        </div>
        <form method="POST" action="">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label for="customer">Customer *</label>
                        <select id="customer" name="customer" class="form-control" required>
                            <option value="">Select Customer</option>
                            <?php
                            $customers = getAllCustomers();
                            foreach($customers as $customer) {
                                echo "<option value='{$customer['id']}'>{$customer['name']} ({$customer['customer_id']})</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="order_date">Order Date *</label>
                        <input type="date" id="order_date" name="order_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="products">Select Products</label>
                    <div style="border: 1px solid #ddd; border-radius: 5px; padding: 15px; max-height: 200px; overflow-y: auto;">
                        <?php
                        $products = getAllProducts();
                        foreach($products as $product) {
                            echo "<div style='margin-bottom: 10px;'>
                                <input type='checkbox' id='product_{$product['id']}' name='products[]' value='{$product['id']}'>
                                <label for='product_{$product['id']}'>{$product['name']} - \${$product['price']} (Stock: {$product['stock']})</label>
                            </div>";
                        }
                        ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="status">Order Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" onclick="closeModal('addOrderModal')">Cancel</button>
                <button type="submit" name="add_order" class="btn btn-success">Create Order</button>
            </div>
        </form>
    </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
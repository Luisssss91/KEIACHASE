<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';

$customers = getAllCustomers();
?>

<?php require_once 'includes/sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content">
    <div class="header">
        <h2>Customer Management</h2>
        <div class="user-info">
            <img src="https://scontent.fdvo1-2.fna.fbcdn.net/v/t39.30808-1/522709280_122116437560921243_5942889586096430224_n.jpg?stp=dst-jpg_s200x200_tt6&_nc_cat=107&ccb=1-7&_nc_sid=e99d92&_nc_eui2=AeF7zZtJg2VDDV5UQiCuhFt09q4vCZmlG-32ri8JmaUb7RXqSlqqSRJkljMO5hfqLQEbCkcD6Gh8cWnrqZbUgBQM&_nc_ohc=3x2nUjr2KK8Q7kNvwFruRRD&_nc_oc=AdmZN9QlTosxw1_P0SeutAvHE9XN1gXsh1DMKeJZuClUmReRwX8jetv8R1xngfayZrI&_nc_zt=24&_nc_ht=scontent.fdvo1-2.fna&_nc_gid=eMXQ4sgg_Jpl5DSYaOeu-Q&oh=00_AfegSRd_C2Gj5-MREhAq6UYy6NhKiqxi1AAJAjl4FdxiWg&oe=690252C7" alt="User">
            <div>
                <h4>Dev.Suil</h4>
                <p>Store Manager</p>
            </div>
        </div>
    </div>

    <!-- Customer Management Module -->
    <div class="module-section">
        <div class="section-header">
            <h3>Customer Database</h3>
            <button class="btn btn-primary" onclick="openModal('addCustomerModal')">
                <i class="fas fa-plus"></i> Add Customer
            </button>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Customer ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Registration Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($customers as $customer): ?>
                <tr>
                    <td><?php echo $customer['customer_id']; ?></td>
                    <td><?php echo $customer['name']; ?></td>
                    <td><?php echo $customer['email']; ?></td>
                    <td><?php echo $customer['phone']; ?></td>
                    <td><?php echo date('M j, Y', strtotime($customer['created_at'])); ?></td>
                    <td class="action-buttons">
                        <button class="action-btn action-edit">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="action-btn action-delete">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Customer Modal -->
<div id="addCustomerModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add New Customer</h3>
            <span class="close" onclick="closeModal('addCustomerModal')">&times;</span>
        </div>
        <form method="POST" action="">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label for="customer_name">Full Name *</label>
                        <input type="text" id="customer_name" name="customer_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="customer_email">Email Address</label>
                        <input type="email" id="customer_email" name="customer_email" class="form-control">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="customer_phone">Phone Number</label>
                        <input type="tel" id="customer_phone" name="customer_phone" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="customer_address">Address</label>
                        <input type="text" id="customer_address" name="customer_address" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" onclick="closeModal('addCustomerModal')">Cancel</button>
                <button type="submit" name="add_customer" class="btn btn-success">Add Customer</button>
            </div>
        </form>
    </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
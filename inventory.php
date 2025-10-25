<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_product'])) {
        $product_data = [
            'product_id' => generateProductId(),
            'name' => $_POST['name'],
            'category' => $_POST['category'],
            'stock' => $_POST['stock'],
            'price' => $_POST['price'],
            'description' => $_POST['description']
        ];
        
        if (addProduct($product_data)) {
            $message = "Product added successfully!";
            $message_type = "success";
        } else {
            $message = "Error adding product. Please try again.";
            $message_type = "danger";
        }
    }
    
    if (isset($_POST['update_product'])) {
        $product_id = $_POST['product_id'];
        $product_data = [
            'name' => $_POST['name'],
            'category' => $_POST['category'],
            'stock' => $_POST['stock'],
            'price' => $_POST['price'],
            'description' => $_POST['description']
        ];
        
        if (updateProduct($product_id, $product_data)) {
            $message = "Product updated successfully!";
            $message_type = "success";
        } else {
            $message = "Error updating product. Please try again.";
            $message_type = "danger";
        }
    }
    
    if (isset($_GET['delete_id'])) {
        $delete_id = $_GET['delete_id'];
        if (deleteProduct($delete_id)) {
            $message = "Product deleted successfully!";
            $message_type = "success";
        } else {
            $message = "Error deleting product. Please try again.";
            $message_type = "danger";
        }
    }
}

$products = getAllProducts();
?>

<?php require_once 'includes/sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content">
    <div class="header">
        <h2>Inventory Management</h2>
        <div class="user-info">
            <img src="https://scontent.fdvo1-2.fna.fbcdn.net/v/t39.30808-1/522709280_122116437560921243_5942889586096430224_n.jpg?stp=dst-jpg_s200x200_tt6&_nc_cat=107&ccb=1-7&_nc_sid=e99d92&_nc_eui2=AeF7zZtJg2VDDV5UQiCuhFt09q4vCZmlG-32ri8JmaUb7RXqSlqqSRJkljMO5hfqLQEbCkcD6Gh8cWnrqZbUgBQM&_nc_ohc=3x2nUjr2KK8Q7kNvwFruRRD&_nc_oc=AdmZN9QlTosxw1_P0SeutAvHE9XN1gXsh1DMKeJZuClUmReRwX8jetv8R1xngfayZrI&_nc_zt=24&_nc_ht=scontent.fdvo1-2.fna&_nc_gid=eMXQ4sgg_Jpl5DSYaOeu-Q&oh=00_AfegSRd_C2Gj5-MREhAq6UYy6NhKiqxi1AAJAjl4FdxiWg&oe=690252C7" alt="User">
            <div>
                <h4>Dev.Suil</h4>
                <p>Store Manager</p>
            </div>
        </div>
    </div>

    <!-- Display messages -->
    <?php if (isset($message)): ?>
    <div class="alert alert-<?php echo $message_type; ?>">
        <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
        <div><?php echo $message; ?></div>
    </div>
    <?php endif; ?>

    <!-- Inventory Management Module -->
    <div class="module-section">
        <div class="section-header">
            <h3>Product Inventory</h3>
            <button class="btn btn-primary" onclick="openModal('addProductModal')">
                <i class="fas fa-plus"></i> Add Product
            </button>
        </div>
        
        <!-- Low Stock Alert -->
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <strong>Low Stock Alert:</strong> 
                <?php
                $lowStockCount = 0;
                foreach($products as $product) {
                    if ($product['stock'] <= 10 && $product['stock'] > 0) {
                        $lowStockCount++;
                    }
                }
                echo $lowStockCount . " products are running low and need restocking.";
                ?>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $product): 
                    $status = 'In Stock';
                    $status_class = 'status-completed';
                    
                    if ($product['stock'] <= 10 && $product['stock'] > 0) {
                        $status = 'Low Stock';
                        $status_class = 'status-pending';
                    } elseif ($product['stock'] == 0) {
                        $status = 'Out of Stock';
                        $status_class = 'status-cancelled';
                    }
                ?>
                <tr>
                    <td><?php echo $product['product_id']; ?></td>
                    <td><?php echo $product['name']; ?></td>
                    <td><?php echo $product['category']; ?></td>
                    <td><?php echo $product['stock']; ?></td>
                    <td>$<?php echo number_format($product['price'], 2); ?></td>
                    <td><span class="status <?php echo $status_class; ?>"><?php echo $status; ?></span></td>
                    <td class="action-buttons">
                        <button class="action-btn action-edit" onclick="editProduct(<?php echo $product['id']; ?>)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <a href="inventory.php?delete_id=<?php echo $product['id']; ?>" class="action-btn action-delete" onclick="return confirm('Are you sure you want to delete this product?')">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Product Modal -->
<div id="addProductModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add New Product</h3>
            <span class="close" onclick="closeModal('addProductModal')">&times;</span>
        </div>
        <form method="POST" action="">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Product Name *</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" class="form-control" required>
                            <option value="">Select Category</option>
                            <option value="Phone Case">Phone Case</option>
                            <option value="Clothing">Clothing</option>
                            <option value="Bike Shades">Bike Shades</option>
                            <option value="Perfume">Perfume</option>
                            <option value="Beauty & Personal Care">Beauty & Personal Care</option>
                            <option value="Tempered Class">Tempered Glass</option>
                            <option value="Gcash - CashIn, CashOut">Gcash - CashIn, CashOut</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Price (₱) *</label>
                        <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label for="stock">Stock Quantity *</label>
                        <input type="number" id="stock" name="stock" class="form-control" min="0" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3" placeholder="Enter product description"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" onclick="closeModal('addProductModal')">Cancel</button>
                <button type="submit" name="add_product" class="btn btn-success">Save Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Product Modal -->
<div id="editProductModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Product</h3>
            <span class="close" onclick="closeModal('editProductModal')">&times;</span>
        </div>
        <form method="POST" action="">
            <input type="hidden" id="edit_product_id" name="product_id">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_name">Product Name *</label>
                        <input type="text" id="edit_name" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_category">Category *</label>
                        <select id="edit_category" name="category" class="form-control" required>
                            <option value="">Select Category</option>
                            <option value="Electronics">Electronics</option>
                            <option value="Clothing">Clothing</option>
                            <option value="Home & Kitchen">Home & Kitchen</option>
                            <option value="Sports & Outdoors">Sports & Outdoors</option>
                            <option value="Beauty & Personal Care">Beauty & Personal Care</option>
                            <option value="Books">Books</option>
                            <option value="Toys & Games">Toys & Games</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_price">Price (₱) *</label>
                        <input type="number" id="edit_price" name="price" class="form-control" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_stock">Stock Quantity *</label>
                        <input type="number" id="edit_stock" name="stock" class="form-control" min="0" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" name="description" class="form-control" rows="3" placeholder="Enter product description"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" onclick="closeModal('editProductModal')">Cancel</button>
                <button type="submit" name="update_product" class="btn btn-success">Update Product</button>
            </div>
        </form>
    </div>
</div>

<script src="assets/js/script.js"></script>
<script>
// Function to populate edit form with product data
function editProduct(productId) {
    // In a real application, you would fetch product data via AJAX
    // For this demo, we'll use a simplified approach
    
    // Get product data from the table row
    const row = document.querySelector(`button[onclick="editProduct(${productId})"]`).closest('tr');
    const cells = row.querySelectorAll('td');
    
    document.getElementById('edit_product_id').value = productId;
    document.getElementById('edit_name').value = cells[1].textContent;
    document.getElementById('edit_category').value = cells[2].textContent;
    document.getElementById('edit_stock').value = cells[3].textContent;
    document.getElementById('edit_price').value = cells[4].textContent.replace('$', '');
    
    // For description, we would need to fetch from server in a real app
    document.getElementById('edit_description').value = "Product description would be loaded here";
    
    openModal('editProductModal');
}
</script>
</body>
</html>
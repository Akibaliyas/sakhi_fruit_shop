<?php
require_once '../includes/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    redirect('../login.php');
}

$page_title = 'Manage Products';

// Handle product deletion
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Get image path to delete file
    $img_result = mysqli_query($conn, "SELECT image_path FROM products WHERE id = $id");
    if($img = mysqli_fetch_assoc($img_result)) {
        if(!empty($img['image_path']) && file_exists('../assets/uploads/'.$img['image_path'])) {
            unlink('../assets/uploads/'.$img['image_path']);
        }
    }
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    redirect('products.php?msg=deleted');
}

// Handle status toggle
if(isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $current = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM products WHERE id = $id"));
    $new_status = $current['status'] == 'active' ? 'inactive' : 'active';
    mysqli_query($conn, "UPDATE products SET status = '$new_status' WHERE id = $id");
    redirect('products.php');
}

$products = mysqli_query($conn, "SELECT p.*, c.name as category_name FROM products p 
                                 LEFT JOIN categories c ON p.category_id = c.id 
                                 ORDER BY p.created_at DESC");

include 'includes/admin_header.php';
?>

<div class="admin-container">
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-success">Product deleted successfully!</div>
    <?php endif; ?>
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1><i class="fas fa-boxes" style="color: #ff6b35;"></i> Manage Products</h1>
        <a href="products_add.php" class="btn btn-primary" style="background: #ff6b35; color: white; padding: 0.6rem 1.5rem; border-radius: 8px; text-decoration: none;">
            <i class="fas fa-plus"></i> Add New Product
        </a>
    </div>
    
    <div class="admin-card">
        <?php if(mysqli_num_rows($products) > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price (PKR)</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($product = mysqli_fetch_assoc($products)): ?>
                        <tr>
                            <td>#<?php echo $product['id']; ?></td>
                            <td>
                                <?php if(!empty($product['image_path']) && file_exists('../assets/uploads/'.$product['image_path'])): ?>
                                    <img src="../assets/uploads/<?php echo $product['image_path']; ?>" alt="<?php echo $product['name']; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                <?php else: ?>
                                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #ff6b35, #f7931e); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                                        🍎
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo htmlspecialchars($product['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></td>
                            <td><strong style="color: #ff6b35;">Rs. <?php echo number_format($product['price'], 2); ?></strong></td>
                            <td>
                                <?php if($product['stock_quantity'] <= 0): ?>
                                    <span style="color: #e74c3c;">Out of Stock</span>
                                <?php elseif($product['stock_quantity'] < 10): ?>
                                    <span style="color: #f39c12;"><?php echo $product['stock_quantity']; ?> (Low)</span>
                                <?php else: ?>
                                    <span style="color: #2ecc71;"><?php echo $product['stock_quantity']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $product['status']; ?>">
                                    <?php echo ucfirst($product['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="products_edit.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-primary" style="background: #3498db; color: white; padding: 0.25rem 0.6rem; border-radius: 4px; text-decoration: none;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="products.php?toggle=<?php echo $product['id']; ?>" class="btn btn-sm btn-<?php echo $product['status'] == 'active' ? 'warning' : 'success'; ?>" style="padding: 0.25rem 0.6rem; border-radius: 4px; text-decoration: none; color: white;">
                                        <i class="fas fa-<?php echo $product['status'] == 'active' ? 'pause' : 'play'; ?>"></i>
                                    </a>
                                    <a href="products.php?delete=<?php echo $product['id']; ?>" class="btn btn-sm btn-danger" style="background: #e74c3c; color: white; padding: 0.25rem 0.6rem; border-radius: 4px; text-decoration: none;" onclick="return confirm('Are you sure you want to delete this product?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; padding: 2rem; color: #95a5a6;">
                <i class="fas fa-box-open" style="font-size: 2rem; display: block; margin-bottom: 1rem;"></i>
                No products added yet. <a href="products_add.php">Add your first product</a>
            </p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
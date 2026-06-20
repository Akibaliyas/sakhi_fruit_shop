<?php
require_once '../includes/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    redirect('../login.php');
}

$page_title = 'Manage Orders';

// Update order status
if(isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = sanitize($_POST['status']);
    if(mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$order_id")) {
        $_SESSION['order_msg'] = 'Order status updated successfully!';
    }
    redirect('orders.php');
}

// View single order
$view_order = null;
if(isset($_GET['view'])) {
    $view_id = (int)$_GET['view'];
    $view_result = mysqli_query($conn, "SELECT o.*, u.full_name, u.username, u.phone, u.address, u.email 
                                        FROM orders o 
                                        LEFT JOIN users u ON o.user_id = u.id 
                                        WHERE o.id = $view_id");
    $view_order = mysqli_fetch_assoc($view_result);
}

$orders = mysqli_query($conn, "SELECT o.*, u.full_name, u.username, u.phone 
                               FROM orders o 
                               LEFT JOIN users u ON o.user_id = u.id 
                               ORDER BY o.created_at DESC");

include 'includes/admin_header.php';
?>

<div class="admin-container">
    <?php if(isset($_SESSION['order_msg'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['order_msg']; unset($_SESSION['order_msg']); ?></div>
    <?php endif; ?>
    
    <?php if($view_order): ?>
        <!-- View Order Details -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Order #<?php echo str_pad($view_order['id'], 6, '0', STR_PAD_LEFT); ?></h1>
            <a href="orders.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Orders</a>
        </div>
        
        <div class="admin-grid" style="grid-template-columns: 1fr 1fr;">
            <div class="admin-card">
                <h2>Customer Information</h2>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($view_order['full_name']); ?></p>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($view_order['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($view_order['email']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($view_order['phone']); ?></p>
                <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($view_order['address'])); ?></p>
            </div>
            <div class="admin-card">
                <h2>Order Summary</h2>
                <p><strong>Order Date:</strong> <?php echo date('d M Y H:i', strtotime($view_order['created_at'])); ?></p>
                <p><strong>Total Amount:</strong> <strong style="color: #e74c3c;">₹<?php echo number_format($view_order['total_amount'], 2); ?></strong></p>
                <p><strong>Status:</strong> <span class="status-badge status-<?php echo $view_order['status']; ?>"><?php echo ucfirst($view_order['status']); ?></span></p>
                
                <form method="POST" action="" style="margin-top: 1rem;">
                    <input type="hidden" name="order_id" value="<?php echo $view_order['id']; ?>">
                    <div style="display: flex; gap: 0.5rem;">
                        <select name="status" class="form-control" style="flex: 1; padding: 0.5rem; border-radius: 8px; border: 2px solid #ddd;">
                            <option value="pending" <?php echo $view_order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="processing" <?php echo $view_order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                            <option value="shipped" <?php echo $view_order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                            <option value="delivered" <?php echo $view_order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                            <option value="cancelled" <?php echo $view_order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                        <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="admin-card" style="margin-top: 1.5rem;">
            <h2>Order Items</h2>
            <?php 
            $items = mysqli_query($conn, "SELECT oi.*, p.name, p.image_path FROM order_items oi 
                                          LEFT JOIN products p ON oi.product_id = p.id 
                                          WHERE oi.order_id = {$view_order['id']}");
            ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($item = mysqli_fetch_assoc($items)): ?>
                        <tr>
                            <td>
                                <?php if(!empty($item['image_path']) && file_exists('../assets/uploads/'.$item['image_path'])): ?>
                                    <img src="../assets/uploads/<?php echo $item['image_path']; ?>" style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px; vertical-align: middle; margin-right: 0.5rem;">
                                <?php endif; ?>
                                <?php echo htmlspecialchars($item['name']); ?>
                            </td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>₹<?php echo number_format($item['price'], 2); ?></td>
                            <td>₹<?php echo number_format($item['subtotal'], 2); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align: right; font-weight: bold;">Total:</td>
                        <td style="font-weight: bold; color: #e74c3c;">₹<?php echo number_format($view_order['total_amount'], 2); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
    <?php else: ?>
        <!-- List all orders -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Manage Orders</h1>
        </div>
        
        <div class="admin-card">
            <?php if(mysqli_num_rows($orders) > 0): ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($order = mysqli_fetch_assoc($orders)): ?>
                            <tr>
                                <td>#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($order['full_name']); ?></strong><br>
                                    <small><?php echo htmlspecialchars($order['username']); ?></small>
                                </td>
                                <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td><span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <a href="orders.php?view=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; padding: 2rem; color: #95a5a6;">
                    <i class="fas fa-inbox" style="font-size: 2rem; display: block; margin-bottom: 1rem;"></i>
                    No orders placed yet.
                </p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/admin_footer.php'; ?>
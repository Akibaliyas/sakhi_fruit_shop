<?php
require_once '../includes/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    redirect('../login.php');
}

$page_title = 'Dashboard';

// Get statistics
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"))['count'] ?? 0;
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role='user'"))['count'] ?? 0;
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'] ?? 0;
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE status='delivered'"))['total'] ?? 0;
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status='pending'"))['count'] ?? 0;

// Get recent orders
$recent_orders = mysqli_query($conn, "SELECT o.*, u.full_name, u.username FROM orders o 
                                      LEFT JOIN users u ON o.user_id = u.id 
                                      ORDER BY o.created_at DESC LIMIT 5");

include 'includes/admin_header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: #2ecc71;"><i class="fas fa-boxes"></i></div>
        <div class="stat-info">
            <h3><?php echo $total_products; ?></h3>
            <p>Total Products</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #3498db;"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <h3><?php echo $total_users; ?></h3>
            <p>Total Users</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #f39c12;"><i class="fas fa-shopping-cart"></i></div>
        <div class="stat-info">
            <h3><?php echo $total_orders; ?></h3>
            <p>Total Orders</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #e74c3c;"><i class="fas fa-rupee-sign"></i></div>
        <div class="stat-info">
            <h3>Rs. <?php echo number_format($total_revenue, 2); ?></h3>
            <p>Total Revenue</p>
        </div>
    </div>
</div>

<div class="stats-grid" style="grid-template-columns: 1fr 1fr 1fr;">
    <div class="stat-card" style="background: #fff3cd;">
        <div class="stat-icon" style="background: #f39c12;"><i class="fas fa-clock"></i></div>
        <div class="stat-info">
            <h3><?php echo $pending_orders; ?></h3>
            <p>Pending Orders</p>
        </div>
    </div>
    <div class="stat-card" style="background: #d4edda;">
        <div class="stat-icon" style="background: #28a745;"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <h3><?php echo $total_orders - $pending_orders; ?></h3>
            <p>Completed Orders</p>
        </div>
    </div>
    <div class="stat-card" style="background: #cce5ff;">
        <div class="stat-icon" style="background: #007bff;"><i class="fas fa-box"></i></div>
        <div class="stat-info">
            <h3><?php 
                $low_stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE stock_quantity < 10 AND stock_quantity > 0"))['count'] ?? 0;
                echo $low_stock;
            ?></h3>
            <p>Low Stock Items</p>
        </div>
    </div>
</div>

<div class="admin-card">
    <h2><i class="fas fa-history"></i> Recent Orders</h2>
    <?php if(mysqli_num_rows($recent_orders) > 0): ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order = mysqli_fetch_assoc($recent_orders)): ?>
                    <tr>
                        <td>#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                        <td>Rs. <?php echo number_format($order['total_amount'], 2); ?></td>
                        <td><span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                        <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                        <td><a href="orders.php?view=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">View</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align: center; padding: 2rem; color: #95a5a6;">
            <i class="fas fa-inbox" style="font-size: 2rem; display: block; margin-bottom: 1rem;"></i>
            No orders yet.
        </p>
    <?php endif; ?>
</div>

<div class="admin-card" style="margin-top: 2rem;">
    <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem;">
        <a href="products_add.php" class="btn btn-primary" style="text-align: center; padding: 1rem;">
            <i class="fas fa-plus-circle"></i> Add New Product
        </a>
        <a href="categories.php" class="btn btn-success" style="text-align: center; padding: 1rem;">
            <i class="fas fa-tags"></i> Manage Categories
        </a>
        <a href="orders.php" class="btn btn-warning" style="text-align: center; padding: 1rem;">
            <i class="fas fa-shopping-cart"></i> View All Orders
        </a>
        <a href="../shop.php" class="btn btn-secondary" style="text-align: center; padding: 1rem;">
            <i class="fas fa-store"></i> Visit Shop
        </a>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
// File: user/orders.php
<?php
require_once '../includes/config.php';

if(!isLoggedIn() || isAdmin()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");

include '../includes/header.php';
?>

<div class="container">
    <h1>My Orders</h1>
    
    <?php if(isset($_SESSION['order_success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['order_success']; unset($_SESSION['order_success']); ?></div>
    <?php endif; ?>
    
    <?php if(mysqli_num_rows($orders) > 0): ?>
        <div class="orders-container">
            <?php while($order = mysqli_fetch_assoc($orders)): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <strong>Order #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></strong>
                            <span class="order-date"><?php echo date('d M Y H:i', strtotime($order['created_at'])); ?></span>
                        </div>
                        <span class="status-badge status-<?php echo $order['status']; ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </div>
                    <div class="order-body">
                        <div class="order-total">
                            <span>Total: <strong>₹<?php echo number_format($order['total_amount'], 2); ?></strong></span>
                        </div>
                        <?php 
                        $items = mysqli_query($conn, "SELECT oi.*, p.name FROM order_items oi 
                                                      LEFT JOIN products p ON oi.product_id = p.id 
                                                      WHERE oi.order_id = {$order['id']}");
                        ?>
                        <div class="order-items">
                            <?php while($item = mysqli_fetch_assoc($items)): ?>
                                <div class="order-item">
                                    <span><?php echo $item['name']; ?></span>
                                    <span><?php echo $item['quantity']; ?> × ₹<?php echo number_format($item['price'], 2); ?></span>
                                    <span>₹<?php echo number_format($item['subtotal'], 2); ?></span>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-shopping-bag" style="font-size: 4rem; color: #ccc;"></i>
            <h2>No orders yet</h2>
            <p>Start shopping to place your first order!</p>
            <a href="../shop.php" class="btn btn-primary">Browse Shop</a>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
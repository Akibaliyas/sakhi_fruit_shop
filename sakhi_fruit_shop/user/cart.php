<?php
require_once '../includes/config.php';

if(!isLoggedIn() || isAdmin()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];
$cities = getPakistaniCities();

// Add to cart
if(isset($_GET['add'])) {
    $product_id = (int)$_GET['add'];
    if(!isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] = ['quantity' => 1];
    } else {
        $_SESSION['cart'][$product_id]['quantity']++;
    }
    redirect('cart.php');
}

// Remove from cart
if(isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$product_id]);
    redirect('cart.php');
}

// Update quantity
if(isset($_POST['update_cart'])) {
    foreach($_POST['quantity'] as $product_id => $quantity) {
        if($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id]['quantity'] = (int)$quantity;
        }
    }
    redirect('cart.php');
}

// Place order
if(isset($_POST['place_order'])) {
    if(empty($_SESSION['cart'])) {
        redirect('cart.php');
    }
    
    $city_id = (int)$_POST['city_id'];
    $delivery_charge = getDeliveryCharge($city_id);
    $total = getCartTotal() + $delivery_charge;
    
    // Get user address
    $user_query = mysqli_query($conn, "SELECT address, phone, city FROM users WHERE id = $user_id");
    $user_data = mysqli_fetch_assoc($user_query);
    $city_name = '';
    foreach($cities as $city) {
        if($city['id'] == $city_id) {
            $city_name = $city['name'];
            break;
        }
    }
    
    // Insert order
    $query = "INSERT INTO orders (user_id, total_amount, shipping_address, shipping_city, shipping_phone, status) 
              VALUES ($user_id, $total, '{$user_data['address']}', '$city_name', '{$user_data['phone']}', 'pending')";
    if(mysqli_query($conn, $query)) {
        $order_id = mysqli_insert_id($conn);
        
        foreach($_SESSION['cart'] as $product_id => $item) {
            $quantity = $item['quantity'];
            $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price FROM products WHERE id = $product_id"));
            $price = $product['price'];
            $subtotal = $price * $quantity;
            mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price, subtotal) 
                                 VALUES ($order_id, $product_id, $quantity, $price, $subtotal)");
        }
        
        $_SESSION['cart'] = [];
        $_SESSION['order_success'] = "Order placed successfully! Order #" . str_pad($order_id, 6, '0', STR_PAD_LEFT);
        redirect('orders.php');
    } else {
        $error = "Failed to place order. Please try again.";
    }
}

include '../includes/header.php';
?>

<div class="container">
    <h1>Shopping Cart</h1>
    
    <?php if(isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if(empty($_SESSION['cart'])): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-cart" style="font-size: 4rem; color: #ccc;"></i>
            <h2>Your cart is empty</h2>
            <p>Browse our shop and add your favorite fruits!</p>
            <a href="../shop.php" class="btn btn-primary">Continue Shopping</a>
        </div>
    <?php else: ?>
        <form method="POST" action="">
            <div class="cart-container">
                <div class="cart-items">
                    <?php 
                    $total = 0;
                    foreach($_SESSION['cart'] as $product_id => $item):
                        $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id"));
                        if(!$product) continue;
                        $subtotal = $product['price'] * $item['quantity'];
                        $total += $subtotal;
                    ?>
                        <div class="cart-item">
                            <div class="cart-item-image">
                                <?php if(!empty($product['image_path'])): ?>
                                    <img src="../assets/uploads/<?php echo $product['image_path']; ?>" alt="<?php echo $product['name']; ?>">
                                <?php else: ?>
                                    <img src="../assets/uploads/placeholder.jpg" alt="Placeholder">
                                <?php endif; ?>
                            </div>
                            <div class="cart-item-details">
                                <h3><?php echo $product['name']; ?></h3>
                               <p class="cart-item-price">Rs. <?php echo number_format($product['price'], 2); ?></p> 2); ?></p>
                            </div>
                            <div class="cart-item-quantity">
                                <input type="number" name="quantity[<?php echo $product_id; ?>]" value="<?php echo $item['quantity']; ?>" min="0" max="<?php echo $product['stock_quantity']; ?>">
                            </div>
                            <div class="cart-item-subtotal">
                                Rs. <?php echo number_format($subtotal, 2); ?>
                            </div>
                            <div class="cart-item-actions">
                                <a href="cart.php?remove=<?php echo $product_id; ?>" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="cart-summary">
                    <h2>Order Summary</h2>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>Rs. <?php echo number_format($total, 2); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Delivery City</span>
                        <span>
                            <select name="city_id" style="padding: 0.3rem; border: 1px solid #ddd; border-radius: 4px;" required>
                                <option value="">Select City</option>
                                <?php foreach($cities as $city): ?>
                                    <option value="<?php echo $city['id']; ?>">
                                        <?php echo $city['name']; ?> (Rs. <?php echo number_format($city['delivery_charge'], 0); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </span>
                    </div>
                    
                    <div class="summary-row" id="deliveryRow" style="display: none;">
                        <span>Delivery Charge</span>
                        <span id="deliveryCharge">Rs. 0.00</span>
                    </div>
                    
                    <div class="summary-row total">
                        <span>Total</span>
                        <span id="grandTotal">Rs. <?php echo number_format($total, 2); ?></span>
                    </div>
                    
                    <div class="cart-actions">
                        <button type="submit" name="update_cart" class="btn btn-secondary">Update Cart</button>
                        <button type="submit" name="place_order" class="btn btn-primary" onclick="return confirm('Confirm your order?')">Place Order</button>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<script>
document.querySelector('select[name="city_id"]').addEventListener('change', function() {
    const cityId = this.value;
    const subtotal = <?php echo $total; ?>;
    
    if(cityId) {
        // Fetch delivery charge via AJAX
        fetch('get_delivery_charge.php?city_id=' + cityId)
            .then(response => response.json())
            .then(data => {
                const deliveryCharge = parseFloat(data.charge);
                const total = subtotal + deliveryCharge;
                
                document.getElementById('deliveryRow').style.display = 'flex';
                document.getElementById('deliveryCharge').textContent = 'Rs. ' + deliveryCharge.toFixed(2);
                document.getElementById('grandTotal').textContent = 'Rs. ' + total.toFixed(2);
            });
    } else {
        document.getElementById('deliveryRow').style.display = 'none';
        document.getElementById('grandTotal').textContent = 'Rs. ' + subtotal.toFixed(2);
    }
});
</script>

<?php include '../includes/footer.php'; ?>
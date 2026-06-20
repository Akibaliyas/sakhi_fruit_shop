
<?php
require_once 'includes/config.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($product_id <= 0) {
    header("Location: shop.php");
    exit();
}

$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE p.id = $product_id AND p.status = 'active'";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

if(!$product) {
    header("Location: shop.php");
    exit();
}

// Get related products
$related_query = "SELECT * FROM products WHERE category_id = {$product['category_id']} AND id != $product_id AND status = 'active' LIMIT 4";
$related_products = mysqli_query($conn, $related_query);

include 'includes/header.php';
?>

<div class="container">
    <div class="product-detail-container">
        <div class="product-detail-image">
            <?php 
            $image_path = 'assets/uploads/' . $product['image_path'];
            if(!file_exists($image_path) || empty($product['image_path'])) {
                $image_path = 'assets/uploads/placeholder.jpg';
            }
            ?>
            <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
        <div class="product-detail-info">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <div class="detail-meta">
                <span class="category-tag"><i class="fas fa-tag"></i> <?php echo htmlspecialchars($product['category_name']); ?></span>
                <span class="stock-status <?php echo $product['stock_quantity'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
                    <i class="fas <?php echo $product['stock_quantity'] > 0 ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
                    <?php echo $product['stock_quantity'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
                </span>
            </div>
            <div class="detail-price">Rs. <?php echo number_format($product['price'], 2); ?></div>
            
            <div class="detail-description">
                <h3>Description</h3>
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>
            
            <div class="detail-actions">
                <?php if(isLoggedIn() && !isAdmin()): ?>
                    <?php if($product['stock_quantity'] > 0): ?>
                        <a href="user/cart.php?add=<?php echo $product['id']; ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </a>
                    <?php else: ?>
                        <button class="btn btn-danger btn-lg" disabled>Out of Stock</button>
                    <?php endif; ?>
                <?php elseif(!isLoggedIn()): ?>
                    <a href="login.php" class="btn btn-primary btn-lg">Login to Purchase</a>
                <?php endif; ?>
                <a href="shop.php" class="btn btn-secondary btn-lg">Continue Shopping</a>
            </div>
        </div>
    </div>
    
    <?php if(mysqli_num_rows($related_products) > 0): ?>
        <div class="related-products">
            <h2>You Might Also Like</h2>
            <div class="product-grid">
                <?php while($related = mysqli_fetch_assoc($related_products)): ?>
                    <div class="product-card">
                        <?php if(!empty($related['image_path'])): ?>
                            <img src="assets/uploads/<?php echo $related['image_path']; ?>" alt="<?php echo $related['name']; ?>" class="product-image">
                        <?php else: ?>
                            <img src="assets/uploads/placeholder.jpg" alt="Placeholder" class="product-image">
                        <?php endif; ?>
                        <div class="product-info">
                            <h3 class="product-title"><?php echo $related['name']; ?></h3>
                            <p class="product-price">₹<?php echo number_format($related['price'], 2); ?></p>
                            <a href="product_details.php?id=<?php echo $related['id']; ?>" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
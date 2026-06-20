<?php
require_once 'includes/config.php';
include 'includes/header.php';

$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Get all products with filters
$query = "SELECT p.*, c.name as category_name FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE p.status = 'active'";
          
if($category_filter > 0) {
    $query .= " AND p.category_id = $category_filter";
}

$query .= " ORDER BY p.created_at DESC";
$products = mysqli_query($conn, $query);

// Get categories for filter
$cat_query = "SELECT * FROM categories WHERE status = 'active'";
$categories = mysqli_query($conn, $cat_query);

// Category icons
$category_icons = [
    'Summer Fruits' => 'fa-sun',
    'Winter Fruits' => 'fa-snowflake',
    'Dry Fruits' => 'fa-seedling',
    'Exotic Fruits' => 'fa-globe-asia',
    'Organic' => 'fa-leaf',
    'Fresh Fruits' => 'fa-apple-alt'
];

$category_colors = [
    'Summer Fruits' => '#f39c12',
    'Winter Fruits' => '#3498db',
    'Dry Fruits' => '#8B6914',
    'Exotic Fruits' => '#9b59b6',
    'Organic' => '#27ae60',
    'Fresh Fruits' => '#2ecc71'
];
?>

<div class="container">
    <div class="shop-header">
        <h1>Fresh Fruits</h1>
        <p>Explore our collection of fresh and premium quality fruits</p>
    </div>
    
    <div class="shop-filters">
        <div class="filter-group">
            <label><i class="fas fa-filter"></i> Filter by Category:</label>
            <select onchange="window.location.href='shop.php?category='+this.value">
                <option value="0">All Categories</option>
                <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $category_filter == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
    </div>
    
    <div class="product-grid">
        <?php if(mysqli_num_rows($products) > 0): ?>
            <?php while($product = mysqli_fetch_assoc($products)): ?>
                <div class="product-card">
                    <?php if(!empty($product['image_path']) && file_exists('assets/uploads/'.$product['image_path'])): ?>
                        <img src="assets/uploads/<?php echo $product['image_path']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                    <?php else: ?>
                        <div style="width: 100%; height: 220px; background: linear-gradient(135deg, #2ecc71, #27ae60); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                            <i class="fas fa-apple-alt"></i>
                        </div>
                    <?php endif; ?>
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-price">Rs. <?php echo number_format($product['price'], 2); ?></p>
                        <p class="product-description"><?php echo htmlspecialchars(substr($product['description'] ?? '', 0, 80)); ?>...</p>
                        <div class="product-actions">
                            <a href="product_details.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">View Details</a>
                            <?php if(isLoggedIn() && !isAdmin() && $product['stock_quantity'] > 0): ?>
                                <a href="user/cart.php?add=<?php echo $product['id']; ?>" class="btn btn-success"><i class="fas fa-cart-plus"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-products">
                <i class="fas fa-box-open"></i>
                <p>No products found in this category.</p>
                <a href="shop.php" class="btn btn-primary" style="margin-top: 1rem;">View All Products</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
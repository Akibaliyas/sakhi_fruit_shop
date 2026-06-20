<?php
require_once 'includes/config.php';
include 'includes/header.php';

// Get featured products
$query = "SELECT p.*, c.name as category_name FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE p.status = 'active' 
          ORDER BY p.created_at DESC LIMIT 8";
$result = mysqli_query($conn, $query);

// Get categories with icons
$cat_query = "SELECT * FROM categories WHERE status = 'active' LIMIT 6";
$categories = mysqli_query($conn, $cat_query);

// Define category icons
$category_icons = [
    'Summer Fruits' => 'fa-sun',
    'Winter Fruits' => 'fa-snowflake',
    'Dry Fruits' => 'fa-seedling',
    'Exotic Fruits' => 'fa-globe-asia',
    'Organic' => 'fa-leaf',
    'Fresh Fruits' => 'fa-apple-alt'
];

// Define category colors
$category_colors = [
    'Summer Fruits' => '#f39c12',
    'Winter Fruits' => '#3498db',
    'Dry Fruits' => '#8B6914',
    'Exotic Fruits' => '#9b59b6',
    'Organic' => '#27ae60',
    'Fresh Fruits' => '#2ecc71'
];

// Fruit slider images (you can replace these with actual fruit images)
$slider_images = [
    [
        'image' => 'https://images.unsplash.com/photo-1619566636858-adf3ef46400b?w=1200&h=500&fit=crop',
        'title' => 'Fresh Mangoes',
        'subtitle' => 'Premium Sindhri Mangoes - Sweet & Juicy',
        'color' => '#ff6b35'
    ],
    [
        'image' => 'https://images.unsplash.com/photo-1571327073757-71d13c24de30?w=1200&h=500&fit=crop',
        'title' => 'Organic Fruits',
        'subtitle' => '100% Organic & Chemical Free Fruits',
        'color' => '#27ae60'
    ],
    [
        'image' => 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=1200&h=500&fit=crop',
        'title' => 'Fresh Watermelons',
        'subtitle' => 'Juicy & Refreshing Summer Special',
        'color' => '#e74c3c'
    ],
    [
        'image' => 'https://images.unsplash.com/photo-1490474418585-ba9bad8fd0ea?w=1200&h=500&fit=crop',
        'title' => 'Exotic Fruits',
        'subtitle' => 'Imported Premium Quality Fruits',
        'color' => '#9b59b6'
    ],
    [
        'image' => 'https://images.unsplash.com/photo-1610832958506-aa56368176cf?w=1200&h=500&fit=crop',
        'title' => 'Dry Fruits',
        'subtitle' => 'Premium Quality Dry Fruits from Gilgit',
        'color' => '#8B6914'
    ]
];
?>

<!-- Fruit Slider/Carousel Section -->
<section class="slider-section">
    <div class="slider-container">
        <div class="slider-wrapper" id="sliderWrapper">
            <?php foreach($slider_images as $index => $slide): ?>
                <div class="slider-slide" style="background: linear-gradient(135deg, <?php echo $slide['color']; ?>, <?php echo $slide['color']; ?>dd);">
                    <div class="slider-background" style="background-image: url('<?php echo $slide['image']; ?>');"></div>
                    <div class="slider-overlay"></div>
                    <div class="slider-content">
                        <div class="slider-text">
                            <h1><?php echo $slide['title']; ?></h1>
                            <p><?php echo $slide['subtitle']; ?></p>
                            <div class="slider-fruits">
                                <span>🍎</span>
                                <span>🍊</span>
                                <span>🍋</span>
                                <span>🍇</span>
                                <span>🍉</span>
                            </div>
                            <a href="shop.php" class="btn btn-slider">
                                <i class="fas fa-shopping-bag"></i> Shop Now
                            </a>
                        </div>
                        <div class="slider-emoji">
                            <?php 
                            $emojis = ['🍎', '🍊', '🍋', '🍇', '🍉', '🍓', '🍑', '🥭', '🍍', '🍌'];
                            echo $emojis[$index % count($emojis)];
                            ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Slider Controls -->
        <button class="slider-btn slider-btn-prev" onclick="moveSlider(-1)">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="slider-btn slider-btn-next" onclick="moveSlider(1)">
            <i class="fas fa-chevron-right"></i>
        </button>
        
        <!-- Slider Dots -->
        <div class="slider-dots">
            <?php foreach($slider_images as $index => $slide): ?>
                <span class="slider-dot <?php echo $index === 0 ? 'active' : ''; ?>" onclick="goToSlide(<?php echo $index; ?>)"></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section" style="padding: 3rem 0; background: #f8f9fa;">
    <div class="container">
        <h2 class="section-title" style="color: #ff6b35;">
            <i class="fas fa-tags" style="color: #ff6b35;"></i> Shop by Category
        </h2>
        <div class="category-grid">
            <?php while($cat = mysqli_fetch_assoc($categories)): 
                $icon = isset($category_icons[$cat['name']]) ? $category_icons[$cat['name']] : 'fa-fruit';
                $color = isset($category_colors[$cat['name']]) ? $category_colors[$cat['name']] : '#ff6b35';
            ?>
                <a href="shop.php?category=<?php echo $cat['id']; ?>" class="category-card">
                    <div class="category-icon" style="background: <?php echo $color; ?>;">
                        <i class="fas <?php echo $icon; ?>"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($cat['name']); ?></h3>
                    <p><?php echo htmlspecialchars($cat['description'] ?? ''); ?></p>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="products-section" style="padding: 3rem 0;">
    <div class="container">
        <h2 class="section-title" style="color: #ff6b35;">
            <i class="fas fa-star" style="color: #f7931e;"></i> Featured Products
        </h2>
        <div class="product-grid">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($product = mysqli_fetch_assoc($result)): ?>
                    <div class="product-card">
                        <?php if(!empty($product['image_path']) && file_exists('assets/uploads/'.$product['image_path'])): ?>
                            <img src="assets/uploads/<?php echo $product['image_path']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                        <?php else: ?>
                            <div class="product-placeholder">
                                🍎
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
                    <p>No products available yet. Check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section style="padding: 3rem 0; background: linear-gradient(135deg, #ff6b35, #f7931e); color: white;">
    <div class="container">
        <h2 style="text-align: center; font-size: 2.2rem; margin-bottom: 2rem;">
            <i class="fas fa-heart" style="color: #fff;"></i> Why Choose Sakhi Fruit Shop?
        </h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2rem;">
            <div style="text-align: center; padding: 1.5rem; background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(10px);">
                <div style="font-size: 3rem; margin-bottom: 0.5rem;">🍎</div>
                <h3 style="font-size: 1.1rem; margin-bottom: 0.3rem;">Fresh & Organic</h3>
                <p style="font-size: 0.9rem; opacity: 0.9;">100% fresh fruits from local farms</p>
            </div>
            <div style="text-align: center; padding: 1.5rem; background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(10px);">
                <div style="font-size: 3rem; margin-bottom: 0.5rem;">🚚</div>
                <h3 style="font-size: 1.1rem; margin-bottom: 0.3rem;">Fast Delivery</h3>
                <p style="font-size: 0.9rem; opacity: 0.9;">Same day delivery across Pakistan</p>
            </div>
            <div style="text-align: center; padding: 1.5rem; background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(10px);">
                <div style="font-size: 3rem; margin-bottom: 0.5rem;">💰</div>
                <h3 style="font-size: 1.1rem; margin-bottom: 0.3rem;">Best Prices</h3>
                <p style="font-size: 0.9rem; opacity: 0.9;">Competitive prices guaranteed</p>
            </div>
            <div style="text-align: center; padding: 1.5rem; background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(10px);">
                <div style="font-size: 3rem; margin-bottom: 0.5rem;">⭐</div>
                <h3 style="font-size: 1.1rem; margin-bottom: 0.3rem;">Quality Guarantee</h3>
                <p style="font-size: 0.9rem; opacity: 0.9;">Premium quality fruits only</p>
            </div>
        </div>
    </div>
</section>

<script>
// Slider functionality
let currentSlide = 0;
const totalSlides = <?php echo count($slider_images); ?>;
let autoSlideInterval;

function moveSlider(direction) {
    currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
    updateSlider();
}

function goToSlide(index) {
    currentSlide = index;
    updateSlider();
}

function updateSlider() {
    const wrapper = document.getElementById('sliderWrapper');
    wrapper.style.transform = `translateX(-${currentSlide * 100}%)`;
    
    // Update dots
    document.querySelectorAll('.slider-dot').forEach((dot, index) => {
        dot.classList.toggle('active', index === currentSlide);
    });
}

// Auto-slide
function startAutoSlide() {
    autoSlideInterval = setInterval(() => {
        moveSlider(1);
    }, 5000);
}

function stopAutoSlide() {
    clearInterval(autoSlideInterval);
}

// Pause on hover
document.querySelector('.slider-container').addEventListener('mouseenter', stopAutoSlide);
document.querySelector('.slider-container').addEventListener('mouseleave', startAutoSlide);

// Start auto-slide
startAutoSlide();

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    if (e.key === 'ArrowLeft') moveSlider(-1);
    if (e.key === 'ArrowRight') moveSlider(1);
});
</script>

<?php include 'includes/footer.php'; ?>
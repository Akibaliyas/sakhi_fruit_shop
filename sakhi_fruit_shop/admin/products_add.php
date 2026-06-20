<?php
require_once '../includes/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    redirect('../login.php');
}

$page_title = 'Add New Product';

$categories = mysqli_query($conn, "SELECT * FROM categories WHERE status = 'active'");

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];
    $stock_quantity = (int)$_POST['stock_quantity'];
    $status = sanitize($_POST['status']);
    
    if(empty($name)) {
        $error = 'Product name is required.';
    } elseif($price <= 0) {
        $error = 'Price must be greater than 0.';
    } elseif($category_id <= 0) {
        $error = 'Please select a category.';
    } else {
        $image_path = '';
        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if(in_array($ext, $allowed)) {
                $new_filename = time() . '_' . uniqid() . '.' . $ext;
                if(move_uploaded_file($_FILES['image']['tmp_name'], '../assets/uploads/' . $new_filename)) {
                    $image_path = $new_filename;
                } else {
                    $error = 'Failed to upload image.';
                }
            } else {
                $error = 'Invalid image format.';
            }
        }
        
        if(empty($error)) {
            $query = "INSERT INTO products (name, description, price, category_id, stock_quantity, image_path, status) 
                      VALUES ('$name', '$description', $price, $category_id, $stock_quantity, '$image_path', '$status')";
            if(mysqli_query($conn, $query)) {
                $success = 'Product added successfully!';
                $_POST = array();
            } else {
                $error = 'Failed to add product.';
            }
        }
    }
}

include 'includes/admin_header.php';
?>

<div class="admin-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1><i class="fas fa-plus-circle" style="color: #ff6b35;"></i> Add New Product</h1>
        <a href="products.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Products</a>
    </div>
    
    <?php if($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            <a href="products.php" class="btn btn-sm btn-primary" style="margin-left: 1rem; background: #ff6b35; color: white; padding: 0.3rem 1rem; border-radius: 6px; text-decoration: none;">View All</a>
            <a href="products_add.php" class="btn btn-sm btn-success" style="margin-left: 0.5rem; background: #2ecc71; color: white; padding: 0.3rem 1rem; border-radius: 6px; text-decoration: none;">Add Another</a>
        </div>
    <?php endif; ?>
    
    <div class="admin-card">
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group">
                    <label>Product Name <span style="color: #e74c3c;">*</span></label>
                    <input type="text" name="name" value="<?php echo $_POST['name'] ?? ''; ?>" placeholder="e.g., Mango - Sindhri" required>
                </div>
                
                <div class="form-group">
                    <label>Category <span style="color: #e74c3c;">*</span></label>
                    <select name="category_id" required>
                        <option value="">-- Select Category --</option>
                        <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Price (Pakistani Rupee - PKR) <span style="color: #e74c3c;">*</span></label>
                    <input type="number" step="0.01" name="price" value="<?php echo $_POST['price'] ?? ''; ?>" placeholder="0.00" required min="0.01">
                    <small style="color: #95a5a6; font-size: 0.8rem;">Enter price in Pakistani Rupees (Rs.)</small>
                </div>
                
                <div class="form-group">
                    <label>Stock Quantity <span style="color: #e74c3c;">*</span></label>
                    <input type="number" name="stock_quantity" value="<?php echo $_POST['stock_quantity'] ?? 0; ?>" required min="0">
                </div>
                
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="active" <?php echo (isset($_POST['status']) && $_POST['status'] == 'active') ? 'selected' : 'selected'; ?>>Active</option>
                        <option value="inactive" <?php echo (isset($_POST['status']) && $_POST['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Product Image</label>
                    <div style="border: 2px dashed #ddd; border-radius: 8px; padding: 1.5rem; text-align: center; cursor: pointer; background: #fafafa;" 
                         onclick="document.getElementById('imageUpload').click()">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: #95a5a6;"></i>
                        <p style="color: #95a5a6; margin: 0.5rem 0;">Click to upload image</p>
                        <input type="file" id="imageUpload" name="image" accept="image/*" style="display: none;" onchange="previewImage(this)">
                        <div id="imagePreview" style="display: none; margin-top: 1rem;">
                            <img id="previewImg" src="#" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 2px solid #ff6b35;">
                        </div>
                        <small style="color: #95a5a6;">Recommended: 500x500px. Max 2MB. JPG, PNG, GIF, WEBP</small>
                    </div>
                </div>
                
                <div class="form-group full-width">
                    <label>Description</label>
                    <textarea name="description" rows="6" placeholder="Enter product description..."><?php echo $_POST['description'] ?? ''; ?></textarea>
                </div>
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 2.5rem; padding-top: 2rem; border-top: 2px solid #eee; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary" style="padding: 0.9rem 3.5rem; font-size: 1.1rem; background: #ff6b35; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3);">
                    <i class="fas fa-save"></i> Add Product
                </button>
                <button type="reset" class="btn btn-secondary" style="padding: 0.9rem 2.5rem; font-size: 1.1rem; background: #95a5a6; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 500;">
                    <i class="fas fa-undo"></i> Reset Form
                </button>
                <a href="products.php" class="btn btn-danger" style="padding: 0.9rem 2.5rem; font-size: 1.1rem; background: #e74c3c; color: white; border: none; border-radius: 8px; text-decoration: none; font-weight: 500;">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
            
            <div style="margin-top: 1.5rem; padding: 1rem; background: #f8f9fa; border-radius: 8px; font-size: 0.9rem; color: #666;">
                <i class="fas fa-info-circle" style="color: #ff6b35;"></i>
                <strong>Note:</strong> Fields with <span style="color: #e74c3c;">*</span> are required. All prices are in <strong>Pakistani Rupees (PKR)</strong>.
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.style.display = 'block';
            previewImg.src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'includes/admin_footer.php'; ?>
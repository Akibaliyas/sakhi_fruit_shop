<?php
require_once '../includes/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    redirect('../login.php');
}

$page_title = 'Edit Product';

// Get product ID
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($product_id <= 0) {
    redirect('products.php');
}

// Get product data
$product_result = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id");
$product = mysqli_fetch_assoc($product_result);
if(!$product) {
    redirect('products.php');
}

// Get categories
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
    
    // Validate
    if(empty($name)) {
        $error = 'Product name is required.';
    } elseif($price <= 0) {
        $error = 'Price must be greater than 0.';
    } elseif($category_id <= 0) {
        $error = 'Please select a category.';
    } else {
        // Handle image upload
        $image_path = $product['image_path'];
        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $file_size = $_FILES['image']['size'];
            
            if($file_size > 2 * 1024 * 1024) {
                $error = 'Image size must be less than 2MB.';
            } elseif(!in_array($ext, $allowed)) {
                $error = 'Invalid image format. Allowed: jpg, jpeg, png, gif, webp';
            } else {
                // Delete old image
                if(!empty($product['image_path']) && file_exists('../assets/uploads/'.$product['image_path'])) {
                    unlink('../assets/uploads/'.$product['image_path']);
                }
                
                $new_filename = time() . '_' . uniqid() . '.' . $ext;
                $upload_path = '../assets/uploads/' . $new_filename;
                
                if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $image_path = $new_filename;
                } else {
                    $error = 'Failed to upload image.';
                }
            }
        }
    }
    
    if(empty($error)) {
        $query = "UPDATE products SET 
                  name='$name', 
                  description='$description', 
                  price=$price, 
                  category_id=$category_id, 
                  stock_quantity=$stock_quantity, 
                  image_path='$image_path', 
                  status='$status' 
                  WHERE id=$product_id";
        
        if(mysqli_query($conn, $query)) {
            $success = 'Product updated successfully!';
            // Refresh product data
            $product_result = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id");
            $product = mysqli_fetch_assoc($product_result);
        } else {
            $error = 'Failed to update product: ' . mysqli_error($conn);
        }
    }
}

include 'includes/admin_header.php';
?>

<div class="admin-container">
    <div class="admin-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1><i class="fas fa-edit" style="color: #ff6b35;"></i> Edit Product</h1>
        <a href="products.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Products</a>
    </div>
    
    <?php if($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
    <?php endif; ?>
    
    <div class="admin-card">
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group">
                    <label>Product Name <span style="color: #e74c3c;">*</span></label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Category <span style="color: #e74c3c;">*</span></label>
                    <select name="category_id" required>
                        <option value="">-- Select Category --</option>
                        <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo $product['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Price (Pakistani Rupee - PKR) <span style="color: #e74c3c;">*</span></label>
                    <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required min="0.01">
                    <small style="color: #95a5a6; font-size: 0.8rem;">Price in Pakistani Rupees (Rs.)</small>
                </div>
                
                <div class="form-group">
                    <label>Stock Quantity <span style="color: #e74c3c;">*</span></label>
                    <input type="number" name="stock_quantity" value="<?php echo $product['stock_quantity']; ?>" required min="0">
                </div>
                
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="active" <?php echo $product['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $product['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Product Image</label>
                    <?php if(!empty($product['image_path']) && file_exists('../assets/uploads/'.$product['image_path'])): ?>
                        <div style="margin-bottom: 0.5rem;">
                            <img src="../assets/uploads/<?php echo $product['image_path']; ?>" alt="<?php echo $product['name']; ?>" style="max-width: 150px; max-height: 150px; border-radius: 8px; border: 2px solid #ff6b35;">
                            <p style="font-size: 0.8rem; color: #666;">Current image</p>
                        </div>
                    <?php else: ?>
                        <p style="color: #95a5a6; margin-bottom: 0.5rem;">No image uploaded</p>
                    <?php endif; ?>
                    
                    <div style="border: 2px dashed #ddd; border-radius: 8px; padding: 1.5rem; text-align: center; cursor: pointer; background: #fafafa;" 
                         onclick="document.getElementById('imageUpload').click()">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: #95a5a6;"></i>
                        <p style="color: #95a5a6; margin: 0.5rem 0;">Click to change image</p>
                        <input type="file" id="imageUpload" name="image" accept="image/*" style="display: none;" onchange="previewImage(this)">
                        <div id="imagePreview" style="display: none; margin-top: 1rem;">
                            <img id="previewImg" src="#" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 2px solid #ff6b35;">
                        </div>
                        <small style="color: #95a5a6;">Leave empty to keep current image. Max 2MB. JPG, PNG, GIF, WEBP</small>
                    </div>
                </div>
                
                <div class="form-group full-width">
                    <label>Description</label>
                    <textarea name="description" rows="6"><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 2.5rem; padding-top: 2rem; border-top: 2px solid #eee; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary" style="padding: 0.9rem 3.5rem; font-size: 1.1rem; background: #ff6b35; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3);">
                    <i class="fas fa-save"></i> Update Product
                </button>
                <a href="products.php" class="btn btn-danger" style="padding: 0.9rem 2.5rem; font-size: 1.1rem; background: #e74c3c; color: white; border: none; border-radius: 8px; text-decoration: none; font-weight: 500;">
                    <i class="fas fa-times"></i> Cancel
                </a>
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
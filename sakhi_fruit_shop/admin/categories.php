<?php
require_once '../includes/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    redirect('../login.php');
}

$page_title = 'Manage Categories';

// Handle category deletion
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Check if category has products
    $check = mysqli_query($conn, "SELECT id FROM products WHERE category_id = $id LIMIT 1");
    if(mysqli_num_rows($check) > 0) {
        $error = "Cannot delete category. It has products assigned to it.";
    } else {
        mysqli_query($conn, "DELETE FROM categories WHERE id = $id");
        redirect('categories.php?msg=deleted');
    }
}

// Handle add/edit
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $status = sanitize($_POST['status']);
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    if($id > 0) {
        // Update
        $query = "UPDATE categories SET name='$name', description='$description', status='$status' WHERE id=$id";
        $success_msg = 'Category updated successfully!';
    } else {
        // Insert
        $query = "INSERT INTO categories (name, description, status) VALUES ('$name', '$description', '$status')";
        $success_msg = 'Category added successfully!';
    }
    
    if(mysqli_query($conn, $query)) {
        redirect('categories.php?msg=success');
    } else {
        $error = 'Operation failed: ' . mysqli_error($conn);
    }
}

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");

// Check if editing
$edit_category = null;
if(isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_result = mysqli_query($conn, "SELECT * FROM categories WHERE id = $edit_id");
    $edit_category = mysqli_fetch_assoc($edit_result);
}

include 'includes/admin_header.php';
?>

<div class="admin-container">
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-success">Category deleted successfully!</div>
    <?php endif; ?>
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
        <div class="alert alert-success"><?php echo $success_msg ?? 'Category saved successfully!'; ?></div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Manage Categories</h1>
    </div>
    
    <div class="admin-grid" style="grid-template-columns: 1fr 2fr;">
        <div class="admin-card">
            <h2><?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?></h2>
            <form method="POST" action="">
                <?php if($edit_category): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_category['id']; ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label>Category Name *</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($edit_category['name'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3"><?php echo htmlspecialchars($edit_category['description'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="active" <?php echo (!isset($edit_category) || $edit_category['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo (isset($edit_category) && $edit_category['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo $edit_category ? 'Update' : 'Add'; ?> Category</button>
                <?php if($edit_category): ?>
                    <a href="categories.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        
        <div class="admin-card">
            <h2>All Categories</h2>
            <?php if(mysqli_num_rows($categories) > 0): ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                            <tr>
                                <td>#<?php echo $cat['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($cat['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars(substr($cat['description'] ?? '', 0, 50)); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $cat['status']; ?>">
                                        <?php echo ucfirst($cat['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="categories.php?edit=<?php echo $cat['id']; ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                        <a href="categories.php?delete=<?php echo $cat['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this category?')"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; padding: 2rem; color: #95a5a6;">No categories added yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
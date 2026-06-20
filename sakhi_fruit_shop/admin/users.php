<?php
require_once '../includes/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    redirect('../login.php');
}

$page_title = 'Manage Users';

// Handle user status toggle
if(isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $current = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status, role FROM users WHERE id = $id"));
    if($current['role'] != 'admin') {
        $new_status = $current['status'] == 'active' ? 'inactive' : 'active';
        mysqli_query($conn, "UPDATE users SET status='$new_status' WHERE id=$id");
        $_SESSION['user_msg'] = 'User status updated successfully!';
    }
    redirect('users.php');
}

// Handle user deletion
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT role FROM users WHERE id = $id"));
    if($user['role'] != 'admin') {
        mysqli_query($conn, "DELETE FROM users WHERE id = $id");
        $_SESSION['user_msg'] = 'User deleted successfully!';
    }
    redirect('users.php');
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");

include 'includes/admin_header.php';
?>

<div class="admin-container">
    <?php if(isset($_SESSION['user_msg'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['user_msg']; unset($_SESSION['user_msg']); ?></div>
    <?php endif; ?>
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Manage Users</h1>
    </div>
    
    <div class="admin-card">
        <?php if(mysqli_num_rows($users) > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($user = mysqli_fetch_assoc($users)): ?>
                        <tr>
                            <td>#<?php echo $user['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone'] ?: '-'); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $user['role']; ?>">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $user['status']; ?>">
                                    <?php echo ucfirst($user['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <?php if($user['role'] != 'admin'): ?>
                                        <a href="users.php?toggle=<?php echo $user['id']; ?>" class="btn btn-sm btn-<?php echo $user['status'] == 'active' ? 'warning' : 'success'; ?>">
                                            <i class="fas fa-<?php echo $user['status'] == 'active' ? 'pause' : 'play'; ?>"></i>
                                        </a>
                                        <a href="users.php?delete=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #95a5a6; font-size: 0.8rem;">Protected</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; padding: 2rem; color: #95a5a6;">No users registered yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
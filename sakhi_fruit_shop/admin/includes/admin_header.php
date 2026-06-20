<?php
// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            padding: 1.5rem;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .admin-sidebar .brand {
            font-size: 1.5rem;
            font-weight: bold;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #34495e;
            margin-bottom: 1.5rem;
        }
        .admin-sidebar .brand i {
            color: #2ecc71;
        }
        .admin-sidebar .admin-user {
            padding: 1rem 0;
            border-bottom: 1px solid #34495e;
            margin-bottom: 1.5rem;
        }
        .admin-sidebar .admin-user .avatar {
            font-size: 2.5rem;
            display: block;
            text-align: center;
            color: #2ecc71;
        }
        .admin-sidebar .admin-user .name {
            text-align: center;
            margin-top: 0.5rem;
            font-weight: 500;
        }
        .admin-sidebar .admin-user .role {
            text-align: center;
            font-size: 0.8rem;
            color: #95a5a6;
        }
        .admin-sidebar .nav-item {
            display: block;
            padding: 0.8rem 1rem;
            color: #bdc3c7;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 0.3rem;
            transition: all 0.3s;
        }
        .admin-sidebar .nav-item:hover,
        .admin-sidebar .nav-item.active {
            background: #34495e;
            color: white;
        }
        .admin-sidebar .nav-item i {
            margin-right: 0.8rem;
            width: 20px;
            text-align: center;
        }
        .admin-main {
            margin-left: 250px;
            flex: 1;
            padding: 2rem;
            background: #f0f2f5;
            min-height: 100vh;
        }
        .admin-topbar {
            background: white;
            padding: 1rem 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .admin-topbar h1 {
            font-size: 1.5rem;
            margin: 0;
        }
        .admin-topbar .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .admin-topbar .user-info span {
            color: #666;
        }
        .admin-topbar .user-info .logout-btn {
            color: #e74c3c;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: background 0.3s;
        }
        .admin-topbar .user-info .logout-btn:hover {
            background: #fef0ef;
        }
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 200px;
            }
            .admin-main {
                margin-left: 200px;
                padding: 1rem;
            }
            .admin-sidebar .brand {
                font-size: 1.2rem;
            }
        }
        @media (max-width: 576px) {
            .admin-sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .admin-main {
                margin-left: 0;
            }
            .admin-topbar {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="brand">
                <i class="fas fa-apple-alt"></i> Sakhi Admin
            </div>
            <div class="admin-user">
                <span class="avatar"><i class="fas fa-user-circle"></i></span>
                <div class="name"><?php echo $_SESSION['full_name'] ?? 'Admin'; ?></div>
                <div class="role">Administrator</div>
            </div>
            <nav>
                <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="<?php echo BASE_URL; ?>admin/products.php" class="nav-item <?php echo in_array(basename($_SERVER['PHP_SELF']), ['products.php', 'products_add.php', 'products_edit.php']) ? 'active' : ''; ?>">
                    <i class="fas fa-boxes"></i> Products
                </a>
                <a href="<?php echo BASE_URL; ?>admin/categories.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tags"></i> Categories
                </a>
                <a href="<?php echo BASE_URL; ?>admin/orders.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-cart"></i> Orders
                </a>
                <a href="<?php echo BASE_URL; ?>admin/users.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Users
                </a>
                <hr style="border-color: #34495e; margin: 1rem 0;">
                <a href="<?php echo BASE_URL; ?>index.php" class="nav-item">
                    <i class="fas fa-globe"></i> View Site
                </a>
                <a href="<?php echo BASE_URL; ?>logout.php" class="nav-item" style="color: #e74c3c;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-topbar">
                <h1><?php echo $page_title ?? 'Dashboard'; ?></h1>
                <div class="user-info">
                    <span><i class="fas fa-clock"></i> <?php echo date('d M Y, h:i A'); ?></span>
                    <a href="<?php echo BASE_URL; ?>logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
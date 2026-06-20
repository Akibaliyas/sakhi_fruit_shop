<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .btn {
            display: inline-block;
            padding: 0.6rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s;
            text-align: center;
        }
        .btn-primary { background: #2ecc71 !important; color: #ffffff !important; }
        .btn-primary:hover { background: #27ae60 !important; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3); color: #ffffff !important; }
        .btn-success { background: #28a745 !important; color: #ffffff !important; }
        .btn-success:hover { background: #218838 !important; color: #ffffff !important; }
        .btn-danger { background: #e74c3c !important; color: #ffffff !important; }
        .btn-danger:hover { background: #c0392b !important; color: #ffffff !important; }
        .btn-secondary { background: #6c757d !important; color: #ffffff !important; }
        .btn-secondary:hover { background: #5a6268 !important; color: #ffffff !important; }
        .btn-warning { background: #f39c12 !important; color: #ffffff !important; }
        .btn-warning:hover { background: #d68910 !important; color: #ffffff !important; }
        .btn-sm { padding: 0.25rem 0.75rem !important; font-size: 0.8rem !important; }
        .btn-lg { padding: 0.8rem 2.5rem !important; font-size: 1.1rem !important; }
        .btn-block { width: 100% !important; display: block !important; }
        .btn-hero { background: #ffffff !important; color: #27ae60 !important; padding: 1rem 2.5rem !important; border-radius: 50px !important; font-weight: bold !important; }
        .btn-hero:hover { transform: translateY(-2px) !important; box-shadow: 0 5px 20px rgba(0,0,0,0.2) !important; color: #27ae60 !important; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="<?php echo BASE_URL; ?>">
                    <i class="fas fa-apple-alt"></i> Sakhi Fruit Shop
                </a>
            </div>
            <div class="nav-links" id="navLinks">
                <a href="<?php echo BASE_URL; ?>"><i class="fas fa-home"></i> Home</a>
                <a href="<?php echo BASE_URL; ?>shop.php"><i class="fas fa-store"></i> Shop</a>
                <?php if(isLoggedIn()): ?>
                    <?php if(isAdmin()): ?>
                        <a href="<?php echo BASE_URL; ?>admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo BASE_URL; ?>user/dashboard.php"><i class="fas fa-user"></i> My Account</a>
                        <a href="<?php echo BASE_URL; ?>user/cart.php">
                            <i class="fas fa-shopping-cart"></i> Cart 
                            <span class="cart-badge"><?php echo getCartCount(); ?></span>
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo BASE_URL; ?>logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="<?php echo BASE_URL; ?>register.php"><i class="fas fa-user-plus"></i> Register</a>
                <?php endif; ?>
            </div>
            <div class="menu-toggle" onclick="toggleMenu()">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>
    <main>
<?php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sakhi_fruit_shop');

// Site configuration
define('SITE_NAME', 'Sakhi Fruit Shop');
define('BASE_URL', 'http://localhost/sakhi_fruit_shop/');
define('CURRENCY', 'Rs. ');
define('CURRENCY_SYMBOL', 'Rs');
define('CURRENCY_CODE', 'PKR');

// Connect to database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set timezone to Pakistan
date_default_timezone_set('Asia/Karachi');

// Helper functions
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function getCartCount() {
    if (!isset($_SESSION['cart'])) {
        return 0;
    }
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

function getCartTotal() {
    if (!isset($_SESSION['cart'])) {
        return 0;
    }
    global $conn;
    $total = 0;
    foreach ($_SESSION['cart'] as $product_id => $item) {
        $query = "SELECT price FROM products WHERE id = $product_id";
        $result = mysqli_query($conn, $query);
        if ($row = mysqli_fetch_assoc($result)) {
            $total += $row['price'] * $item['quantity'];
        }
    }
    return $total;
}

function getPakistaniCities() {
    global $conn;
    $cities = [];
    
    // Check if cities table exists
    $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'cities'");
    if(mysqli_num_rows($table_check) == 0) {
        // If table doesn't exist, return default cities
        return [
            ['id' => 1, 'name' => 'Karachi', 'province' => 'Sindh', 'delivery_charge' => 150.00],
            ['id' => 2, 'name' => 'Lahore', 'province' => 'Punjab', 'delivery_charge' => 200.00],
            ['id' => 3, 'name' => 'Islamabad', 'province' => 'Islamabad', 'delivery_charge' => 250.00],
            ['id' => 4, 'name' => 'Rawalpindi', 'province' => 'Punjab', 'delivery_charge' => 250.00],
            ['id' => 5, 'name' => 'Faisalabad', 'province' => 'Punjab', 'delivery_charge' => 200.00],
            ['id' => 6, 'name' => 'Multan', 'province' => 'Punjab', 'delivery_charge' => 200.00],
            ['id' => 7, 'name' => 'Hyderabad', 'province' => 'Sindh', 'delivery_charge' => 150.00],
            ['id' => 8, 'name' => 'Peshawar', 'province' => 'Khyber Pakhtunkhwa', 'delivery_charge' => 300.00],
            ['id' => 9, 'name' => 'Quetta', 'province' => 'Balochistan', 'delivery_charge' => 350.00],
        ];
    }
    
    $query = "SELECT * FROM cities ORDER BY name";
    $result = mysqli_query($conn, $query);
    if($result) {
        while($row = mysqli_fetch_assoc($result)) {
            $cities[] = $row;
        }
    }
    return $cities;
}

function formatPrice($price) {
    return 'Rs. ' . number_format($price, 2);
}

function getDeliveryCharge($city_id) {
    global $conn;
    
    // Check if cities table exists
    $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'cities'");
    if(mysqli_num_rows($table_check) == 0) {
        return 150.00; // Default delivery charge
    }
    
    $query = "SELECT delivery_charge FROM cities WHERE id = $city_id";
    $result = mysqli_query($conn, $query);
    if($result && $row = mysqli_fetch_assoc($result)) {
        return $row['delivery_charge'];
    }
    return 150.00; // Default delivery charge
}
?>
<?php
require_once 'includes/config.php';

if(isLoggedIn()) {
    redirect(isAdmin() ? 'admin/dashboard.php' : 'user/dashboard.php');
}

$error = '';
$success = '';

// Get Pakistani cities
$cities = getPakistaniCities();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = md5($_POST['password']);
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    
    // Check if username exists
    $check = mysqli_query($conn, "SELECT id FROM users WHERE username='$username' OR email='$email'");
    if(mysqli_num_rows($check) > 0) {
        $error = 'Username or email already exists';
    } else {
        $query = "INSERT INTO users (username, email, password, full_name, phone, address, city, role, status) 
                  VALUES ('$username', '$email', '$password', '$full_name', '$phone', '$address', '$city', 'user', 'active')";
        if(mysqli_query($conn, $query)) {
            $success = 'Registration successful! You can now login.';
        } else {
            $error = 'Registration failed. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<div class="form-container">
    <h2>Create New Account</h2>
    <p style="text-align: center; color: #666; margin-bottom: 1.5rem;">Join Sakhi Fruit Shop - Pakistan's Premier Fruit Store</p>
    <?php if($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label><i class="fas fa-user"></i> Full Name *</label>
            <input type="text" name="full_name" placeholder="Enter full name" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-user-tag"></i> Username *</label>
            <input type="text" name="username" placeholder="Choose username" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-envelope"></i> Email *</label>
            <input type="email" name="email" placeholder="Enter email address" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-phone"></i> Phone *</label>
            <input type="text" name="phone" placeholder="e.g., 0300-1234567" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-home"></i> Address *</label>
            <textarea name="address" rows="3" placeholder="Enter your complete address" required></textarea>
        </div>
        <div class="form-group">
            <label><i class="fas fa-city"></i> City *</label>
            <select name="city" required>
                <option value="">Select your city</option>
                <?php foreach($cities as $city): ?>
                    <option value="<?php echo $city['name']; ?>"><?php echo $city['name']; ?> (<?php echo $city['province']; ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label><i class="fas fa-lock"></i> Password *</label>
            <input type="password" name="password" placeholder="Create password (min 6 characters)" required minlength="6">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Register</button>
    </form>
    <p class="form-footer">Already have an account? <a href="login.php">Login here</a></p>
</div>

<?php include 'includes/footer.php'; ?>
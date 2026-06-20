    </main>
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-apple-alt"></i> Sakhi Fruit Shop</h3>
                    <p>Fresh and premium quality fruits delivered across Pakistan.</p>
                    <p style="margin-top: 0.5rem;"><i class="fas fa-map-marker-alt"></i> Serving all major cities</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <a href="<?php echo BASE_URL; ?>"><i class="fas fa-chevron-right"></i> Home</a>
                    <a href="<?php echo BASE_URL; ?>shop.php"><i class="fas fa-chevron-right"></i> Shop</a>
                    <?php if(!isLoggedIn()): ?>
                        <a href="<?php echo BASE_URL; ?>login.php"><i class="fas fa-chevron-right"></i> Login</a>
                        <a href="<?php echo BASE_URL; ?>register.php"><i class="fas fa-chevron-right"></i> Register</a>
                    <?php endif; ?>
                </div>
                <div class="footer-section">
                    <h4>Contact Us</h4>
                    <p><i class="fas fa-phone"></i> +92 300 1234567</p>
                    <p><i class="fas fa-envelope"></i> info@sakhifruit.pk</p>
                    <p><i class="fas fa-map-marker-alt"></i> Karachi, Pakistan</p>
                </div>
                <div class="footer-section">
                    <h4>Delivery Cities</h4>
                    <p><i class="fas fa-city"></i> Karachi, Lahore, Islamabad</p>
                    <p><i class="fas fa-city"></i> Rawalpindi, Faisalabad</p>
                    <p><i class="fas fa-city"></i> Peshawar, Quetta, Hyderabad</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Sakhi Fruit Shop. All rights reserved. Made with <i class="fas fa-heart" style="color: #e74c3c;"></i> in Pakistan</p>
            </div>
        </div>
    </footer>
    <script>
        function toggleMenu() {
            document.getElementById('navLinks').classList.toggle('show');
        }
        
        // Auto-hide alerts
        document.querySelectorAll('.alert').forEach(function(alert) {
            setTimeout(function() {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 500);
            }, 5000);
        });
    </script>
    <script src="<?php echo BASE_URL; ?>assets/js/script.js"></script>
</body>
</html>
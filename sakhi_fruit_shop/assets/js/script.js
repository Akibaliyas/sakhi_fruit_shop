// File: assets/js/script.js
// Mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            navLinks.classList.toggle('show');
        });
    }
});

// Auto-hide alerts after 5 seconds
document.querySelectorAll('.alert').forEach(function(alert) {
    setTimeout(function() {
        alert.style.opacity = '0';
        setTimeout(function() {
            alert.style.display = 'none';
        }, 500);
    }, 5000);
});

// Form validation
document.querySelectorAll('form').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        const required = form.querySelectorAll('[required]');
        let valid = true;
        
        required.forEach(function(field) {
            if (!field.value.trim()) {
                field.style.borderColor = '#e74c3c';
                valid = false;
            } else {
                field.style.borderColor = '#2ecc71';
            }
        });
        
        if (!valid) {
            e.preventDefault();
            alert('Please fill in all required fields.');
        }
    });
});

// Password strength indicator (for registration)
document.querySelector('input[name="password"]')?.addEventListener('input', function() {
    const password = this.value;
    const strength = document.createElement('span');
    strength.className = 'password-strength';
    
    let score = 0;
    if (password.length >= 8) score++;
    if (/[a-z]/.test(password)) score++;
    if (/[A-Z]/.test(password)) score++;
    if (/[0-9]/.test(password)) score++;
    if (/[^a-zA-Z0-9]/.test(password)) score++;
    
    const parent = this.parentElement;
    const existing = parent.querySelector('.password-strength');
    if (existing) existing.remove();
    
    if (password.length > 0) {
        const colors = ['#e74c3c', '#e67e22', '#f1c40f', '#2ecc71', '#2ecc71'];
        const labels = ['Very Weak', 'Weak', 'Medium', 'Strong', 'Very Strong'];
        const color = colors[Math.min(score, 4)];
        const label = labels[Math.min(score, 4)];
        
        strength.textContent = `Strength: ${label}`;
        strength.style.color = color;
        strength.style.fontSize = '0.8rem';
        strength.style.marginTop = '0.25rem';
        parent.appendChild(strength);
    }
});
// Mobile Navigation Toggle
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
});

// Close mobile menu when clicking on a link
document.querySelectorAll('.nav-link').forEach(n => n.addEventListener('click', () => {
    hamburger.classList.remove('active');
    navMenu.classList.remove('active');
}));

// Date Picker Restrictions
document.addEventListener('DOMContentLoaded', function() {
    const pickupDate = document.getElementById('pickup_date');
    const returnDate = document.getElementById('return_date');
    
    if (pickupDate && returnDate) {
        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        pickupDate.min = today;
        returnDate.min = today;
        
        // Update return date min when pickup date changes
        pickupDate.addEventListener('change', function() {
            returnDate.min = this.value;
            if (returnDate.value < this.value) {
                returnDate.value = this.value;
            }
        });
        
        // Calculate total days and amount
        function calculateTotal() {
            if (pickupDate.value && returnDate.value) {
                const pickup = new Date(pickupDate.value);
                const returnD = new Date(returnDate.value);
                const timeDiff = returnD.getTime() - pickup.getTime();
                const dayDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1;
                
                if (dayDiff > 0) {
                    const pricePerDay = document.getElementById('price_per_day')?.value || 0;
                    const totalAmount = dayDiff * pricePerDay;
                    
                    document.getElementById('total_days').textContent = dayDiff;
                    document.getElementById('total_amount').textContent = '$' + totalAmount.toFixed(2);
                    document.getElementById('total_amount_input').value = totalAmount.toFixed(2);
                }
            }
        }
        
        pickupDate.addEventListener('change', calculateTotal);
        returnDate.addEventListener('change', calculateTotal);
    }
});

// Form Validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = '#e74c3c';
            isValid = false;
        } else {
            input.style.borderColor = '#ddd';
        }
    });
    
    return isValid;
}

// Password Strength Check
function checkPasswordStrength(password) {
    const strength = {
        0: "Very Weak",
        1: "Weak",
        2: "Medium",
        3: "Strong",
        4: "Very Strong"
    };
    
    let score = 0;
    if (password.length >= 8) score++;
    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) score++;
    if (password.match(/\d/)) score++;
    if (password.match(/[^a-zA-Z\d]/)) score++;
    
    return strength[score];
}
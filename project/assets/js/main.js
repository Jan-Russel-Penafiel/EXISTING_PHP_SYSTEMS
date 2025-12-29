// Handle date selection
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('date');
    const timeSelect = document.getElementById('time');
    
    if (dateInput && timeSelect) {
        dateInput.addEventListener('change', function() {
            // In a real application, make an AJAX call to check availability
            updateAvailableTimeSlots();
        });
    }
});

// Update available time slots based on selected date
function updateAvailableTimeSlots() {
    const date = document.getElementById('date').value;
    const serviceId = document.getElementById('service').value;
    
    // Make AJAX call to check availability
    fetch(`check_availability.php?date=${date}&service_id=${serviceId}`)
        .then(response => response.json())
        .then(data => {
            const timeSelect = document.getElementById('time');
            timeSelect.innerHTML = '<option value="">Choose a time...</option>';
            
            data.available_slots.forEach(slot => {
                const option = document.createElement('option');
                option.value = slot.time;
                option.textContent = slot.formatted_time;
                timeSelect.appendChild(option);
            });
        })
        .catch(error => console.error('Error:', error));
}

// Form validation
function validateForm() {
    const requiredFields = document.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// Handle payment form
const paymentForm = document.getElementById('payment-form');
if (paymentForm) {
    paymentForm.addEventListener('submit', function(e) {
        e.preventDefault();
        if (validateForm()) {
            // In a real application, integrate with payment gateway
            processPayment();
        }
    });
}

// Process payment
function processPayment() {
    // Simulate payment processing
    const submitButton = document.querySelector('button[type="submit"]');
    submitButton.disabled = true;
    submitButton.textContent = 'Processing...';
    
    setTimeout(() => {
        // Submit the form after "processing"
        document.getElementById('payment-form').submit();
    }, 2000);
}
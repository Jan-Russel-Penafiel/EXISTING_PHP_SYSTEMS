document.addEventListener('DOMContentLoaded', function() {
    // File upload size validation
    document.querySelector('#resume').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const maxSize = 10 * 1024 * 1024; // 10MB
        
        if (file.size > maxSize) {
            alert('File size must be less than 10MB');
            e.target.value = '';
        }
    });

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const phone = document.querySelector('#phone').value;
        const phoneRegex = /^\+?[\d\s-]{10,}$/;
        
        if (!phoneRegex.test(phone)) {
            e.preventDefault();
            alert('Please enter a valid phone number');
        }
    });

    // Auto-save form data
    const formInputs = document.querySelectorAll('input, textarea');
    formInputs.forEach(input => {
        input.addEventListener('change', function() {
            if (input.type !== 'file') {
                localStorage.setItem(`apply_${input.id}`, input.value);
            }
        });
        
        // Restore saved data
        const savedValue = localStorage.getItem(`apply_${input.id}`);
        if (savedValue && input.type !== 'file') {
            input.value = savedValue;
        }
    });
}); 
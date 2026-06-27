document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let hasError = false;
            const requiredInputs = form.querySelectorAll('[required]');
            
            requiredInputs.forEach(input => {
                if (!input.value.trim()) {
                    hasError = true;
                    showInputError(input, 'This field is required');
                } else if (input.type === 'email' && !isValidEmail(input.value)) {
                    hasError = true;
                    showInputError(input, 'Please enter a valid email');
                } else if (input.name === 'confirm_password') {
                    const password = form.querySelector('[name="password"]');
                    if (password && input.value !== password.value) {
                        hasError = true;
                        showInputError(input, 'Passwords do not match');
                    } else {
                        removeInputError(input);
                    }
                } else {
                    removeInputError(input);
                }
            });

            if (hasError) {
                e.preventDefault();
            }
        });
    });

    // Success message handling
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('success')) {
        showToast('Success! Operation completed.', 'success');
    }
    if (urlParams.has('error')) {
        showToast('Error! Please try again.', 'error');
    }

    // Input animations for form fields
    const formInputs = document.querySelectorAll('.form-group input');
    formInputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });
        
        if (input.value) {
            input.parentElement.classList.add('focused');
        }
    });
});

// Helper functions
function showInputError(input, message) {
    const formGroup = input.closest('.form-group');
    let errorElement = formGroup.querySelector('.error-text');
    
    if (!errorElement) {
        errorElement = document.createElement('div');
        errorElement.className = 'error-text';
        errorElement.style.color = '#ff4d4d';
        errorElement.style.fontSize = '14px';
        errorElement.style.marginTop = '5px';
        formGroup.appendChild(errorElement);
    }
    
    errorElement.textContent = message;
    input.style.borderColor = '#ff4d4d';
}

function removeInputError(input) {
    const formGroup = input.closest('.form-group');
    const errorElement = formGroup.querySelector('.error-text');
    
    if (errorElement) {
        formGroup.removeChild(errorElement);
    }
    
    input.style.borderColor = '';
}

function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function showToast(message, type) {
    let toast = document.querySelector('.toast');
    
    if (!toast) {
        toast = document.createElement('div');
        toast.className = `toast ${type}`;
        document.body.appendChild(toast);
    } else {
        toast.className = `toast ${type}`;
    }
    
    toast.textContent = message;
    toast.classList.add('show');
    
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

// Simple client-side validation and sanitization
function initializeFormValidation() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function (event) {
            let isValid = true;
            const inputs = form.querySelectorAll('input[required], textarea[required], input[type="email"], input[type="password"]');

            inputs.forEach(input => {
                input.classList.remove('is-invalid'); // Clear previous invalid states

                if (input.hasAttribute('required') && !input.value.trim()) {
                    isValid = false;
                    input.classList.add('is-invalid');
                    // Add a simple error message next to the input
                    if (!input.nextElementSibling || !input.nextElementSibling.classList.contains('text-danger')) {
                        const errorMessage = document.createElement('div');
                        errorMessage.classList.add('text-danger', 'mt-1');
                        errorMessage.textContent = 'This field is required.';
                        input.parentNode.insertBefore(errorMessage, input.nextSibling);
                    }
                } else if (input.type === 'email' && input.value.trim() && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value.trim())) {
                    isValid = false;
                    input.classList.add('is-invalid');
                    if (!input.nextElementSibling || !input.nextElementSibling.classList.contains('text-danger')) {
                        const errorMessage = document.createElement('div');
                        errorMessage.classList.add('text-danger', 'mt-1');
                        errorMessage.textContent = 'Please enter a valid email address.';
                        input.parentNode.insertBefore(errorMessage, input.nextSibling);
                    }
                
                } else {
                    // Remove any existing error messages
                    if (input.nextElementSibling && input.nextElementSibling.classList.contains('text-danger')) {
                        input.nextElementSibling.remove();
                    }
                }

                // Basic client-side sanitization (example: trim whitespace)
                input.value = input.value.trim();
            });

            if (!isValid) {
                event.preventDefault();
                alert('Please correct the errors in the form.');
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', initializeFormValidation);

// Export for testing purposes
export { initializeFormValidation };

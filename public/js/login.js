// public/js/login.js
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.querySelector('.login-form');

    loginForm.addEventListener('submit', function(event) {
        event.preventDefault();

        // Allow form to submit to the backend for authentication
        loginForm.submit();
    });
});

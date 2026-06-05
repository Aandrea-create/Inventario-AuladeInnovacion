document.querySelector('.toggle-password').addEventListener('click', function () {
    const passwordField = document.querySelector('#password');
    const icon = this.querySelector('i');
    
    // Cambiar tipo de input
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    } else {
        passwordField.type = 'password';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    }
});

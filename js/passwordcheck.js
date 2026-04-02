const password = document.getElementById('password');
const confirmpassword = document.getElementById('confirmpassword');
const passwordMessage = document.getElementById('passwordMessage');

confirmpassword.addEventListener('keyup', function() {
    if (password.value !== confirmpassword.value) {
        passwordMessage.textContent = 'Passwords do not match!';
    } else {
        passwordMessage.textContent = '';
    }
});
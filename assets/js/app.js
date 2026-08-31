// Select the containers for both forms
let signupContainer = document.querySelector('.signup-container');
let signinContainer = document.querySelector('.signin-container');

// Select the links for toggling forms
let loginLink = document.querySelector('.login-link');
let signupLink = document.querySelector('.signup-link');

// Show the login form and hide the signup form
loginLink.onclick = function (e) {
    e.preventDefault();
    signupContainer.classList.add('hide-signup');
    signinContainer.classList.add('show-signin');
    showMessage("Switched to Login form");
};

// Show the signup form and hide the login form
signupLink.onclick = function (e) {
    e.preventDefault();
    signinContainer.classList.remove('show-signin');
    signupContainer.classList.remove('hide-signup');
    showMessage("Switched to Sign Up form");
};

// Function to show feedback messages
function showMessage(message) {
    const feedback = document.createElement('div');
    feedback.textContent = message;
    feedback.style.position = 'fixed';
    feedback.style.top = '10px';
    feedback.style.right = '10px';
    feedback.style.background = 'rgba(0, 0, 0, 0.8)';
    feedback.style.color = '#fff';
    feedback.style.padding = '10px';
    feedback.style.borderRadius = '5px';
    feedback.style.zIndex = '1000';
    feedback.style.transition = 'opacity 0.5s ease';

    document.body.appendChild(feedback);

    setTimeout(() => {
        feedback.style.opacity = '0';
        setTimeout(() => feedback.remove(), 500);
    }, 2000);
}

// signupAlart()

// function signupAlart() {
//     alert("Sign up successful");
//     return;
// }
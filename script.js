const goToSignUpButton = document.getElementById('goToSignUpButton');
const goToSignInButton = document.getElementById('goToSignInButton');
const signInForm = document.getElementById('signIn');
const signUpForm = document.getElementById('signup');

goToSignUpButton.addEventListener('click', function () {
    signInForm.style.display = "none";
    signUpForm.style.display = "block";
});

goToSignInButton.addEventListener('click', function () {
    signInForm.style.display = "block";
    signUpForm.style.display = "none";
});
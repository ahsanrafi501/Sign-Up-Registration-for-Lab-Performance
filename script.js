// script.js
const signUpButton = document.getElementById('signUpButton');
const signInButton = document.getElementById('signInButton');
const signUpForm = document.getElementById('signUp');
const signInForm = document.getElementById('signIn');

// Hide signIn form initially (show signUp)
signInForm.style.display = 'none';

// When clicking "Sign Up" button, show signUp form, hide signIn form
signUpButton.addEventListener('click', () => {
  signUpForm.style.display = 'block';
  signInForm.style.display = 'none';
});

// When clicking "Sign In" button, show signIn form, hide signUp form
signInButton.addEventListener('click', () => {
  signInForm.style.display = 'block';
  signUpForm.style.display = 'none';
});

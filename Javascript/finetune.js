/* =========================================================
   FineTune - Page 1 (Login & Sign-Up) Interactivity
   ========================================================= */

// Toggle between Login and Sign-Up forms on index.php
function showAuthForm(formType) {
    const loginBox = document.getElementById('login-box');
    const signupBox = document.getElementById('signup-box');
    const loginTab = document.getElementById('tab-login');
    const signupTab = document.getElementById('tab-signup');

    if (formType === 'login') {
        loginBox.style.display = 'block';
        signupBox.style.display = 'none';
        loginTab.classList.add('active');
        signupTab.classList.remove('active');
    } else {
        loginBox.style.display = 'none';
        signupBox.style.display = 'block';
        signupTab.classList.add('active');
        loginTab.classList.remove('active');
    }
}

// Validate Sign-Up password length before submitting to PHP
document.addEventListener('DOMContentLoaded', () => {
    const signupForm = document.getElementById('signupForm');
    if (signupForm) {
        signupForm.addEventListener('submit', function (e) {
            const password = document.getElementById('signup_password').value;
            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long.');
            }
        });
    }
});




// Filter Tutor Cards by STEM Subject on tutors.php
function filterTutors(subject, btnElement) {
    const cards = document.querySelectorAll('.tutor-card');
    const buttons = document.querySelectorAll('.filter-btn');

    buttons.forEach(btn => btn.classList.remove('active'));
    if (btnElement) {
        btnElement.classList.add('active');
    }

    cards.forEach(card => {
        const cardSubject = card.getAttribute('data-subject');
        if (subject === 'All' || cardSubject === subject) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}






  // Hourly rate check (must be a valid number greater than 0)
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', function (e) {
            const rateInput = document.getElementById('hourly_rate').value.trim();
            const rate = Number(rateInput);
            if (rateInput === '' || isNaN(rate) || rate <= 0) {
                e.preventDefault();
                alert('Please type a valid hourly rate greater than $0 (numbers only).');
            }
        });
    };




    // Confirm before deleting a tutor profile on manage_profile.php
function confirmDelete() {
    return confirm('Are you sure you want to delete this tutor profile? This action cannot be undone.');
}
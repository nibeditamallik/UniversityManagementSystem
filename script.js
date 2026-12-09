// =================================
// 1. Smooth Scrolling
// =================================

document.querySelectorAll('a[href^="#"]').forEach(function(link) {

    link.addEventListener('click', function(event) {

        const targetId = this.getAttribute('href');

        if (targetId === '#') {
            event.preventDefault();
            return;
        }

        const targetSection = document.querySelector(targetId);

        if (targetSection) {
            event.preventDefault();

            targetSection.scrollIntoView({
                behavior: 'smooth'
            });
        }

    });

});


// =================================
// 2. Navbar Active Link
// =================================

const navLinks = document.querySelectorAll('.nav-links a');

navLinks.forEach(function(link) {

    link.addEventListener('click', function() {

        navLinks.forEach(function(item) {
            item.classList.remove('active');
        });

        this.classList.add('active');

    });

});


// =================================
// 3. Feature Card Hover Effect
// =================================

const featureCards = document.querySelectorAll('.feature-card');

featureCards.forEach(function(card) {

    card.addEventListener('mouseenter', function() {
        this.style.transition = '0.3s ease';
    });

});


// =================================
// 4. Footer Current Year
// =================================

const copyright = document.querySelector('.copyright');

if (copyright) {
    copyright.textContent =
        '© ' + new Date().getFullYear() +
        ' University Management System. All Rights Reserved.';
}
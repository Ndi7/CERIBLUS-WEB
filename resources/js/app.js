import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


/* =====================================
   SCROLL REVEAL ANIMATION
===================================== */

document.addEventListener('DOMContentLoaded', () => {

    const revealElements = document.querySelectorAll('.reveal-item');

    // Jika browser tidak mendukung IntersectionObserver
    if (!('IntersectionObserver' in window)) {
        revealElements.forEach(element => {
            element.classList.add('is-visible');
        });
        return;
    }

    const observer = new IntersectionObserver((entries, observer) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {

                entry.target.classList.add('is-visible');

                // Animasi cukup sekali saat elemen muncul
                observer.unobserve(entry.target);

            }

        });

    }, {
        threshold: 0.15,
        rootMargin: '0px 0px -40px 0px'
    });

    revealElements.forEach(element => {
        observer.observe(element);
    });

});

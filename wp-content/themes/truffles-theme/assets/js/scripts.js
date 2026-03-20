document.addEventListener('DOMContentLoaded', function () {
    const header = document.querySelector('#masthead');
    const menuToggle = document.querySelector('#menu-toggle');
    const sideMenu = document.querySelector('#side-menu');
    const body = document.body;

    // Header Scroll Logic
    function handleScroll() {
        if (window.scrollY > 50) {
            if (header) {
                header.classList.add('bg-white', 'shadow-md', 'py-4');
                header.classList.remove('bg-transparent', 'py-6');

                // Update text colors for sticky state
                header.querySelectorAll('.text-white').forEach(el => {
                    el.classList.add('text-truffle-dark');
                    el.classList.remove('text-white');
                });
                header.querySelectorAll('.border-white\/30').forEach(el => {
                    el.classList.add('border-truffle-dark/30');
                    el.classList.remove('border-white/30');
                });
                header.querySelectorAll('.bg-white').forEach(el => {
                    if (el.tagName === 'SPAN') { // Hamburger lines
                        el.classList.add('bg-truffle-dark');
                        el.classList.remove('bg-white');
                    }
                });
            }
        } else {
            if (header) {
                header.classList.add('bg-transparent', 'py-6');
                header.classList.remove('bg-white', 'shadow-md', 'py-4');

                // Revert text colors
                header.querySelectorAll('.text-truffle-dark').forEach(el => {
                    el.classList.add('text-white');
                    el.classList.remove('text-truffle-dark');
                });
                header.querySelectorAll('.border-truffle-dark\/30').forEach(el => {
                    el.classList.add('border-white/30');
                    el.classList.remove('border-truffle-dark/30');
                });
                header.querySelectorAll('.bg-truffle-dark').forEach(el => {
                    if (el.tagName === 'SPAN') { // Hamburger lines
                        el.classList.add('bg-white');
                        el.classList.remove('bg-truffle-dark');
                    }
                });
            }
        }
    }

    window.addEventListener('scroll', handleScroll);
    handleScroll(); // Init state

    // Mobile Menu Toggle
    if (menuToggle && sideMenu) {
        menuToggle.addEventListener('click', function () {
            const isOpen = sideMenu.classList.contains('translate-x-0');
            if (isOpen) {
                sideMenu.classList.add('translate-x-full');
                sideMenu.classList.remove('translate-x-0');
                body.classList.remove('overflow-hidden');
                // Optional: Change hamburger icon back
            } else {
                sideMenu.classList.add('translate-x-0');
                sideMenu.classList.remove('translate-x-full');
                body.classList.add('overflow-hidden');
                // Optional: Change hamburger icon to close
            }
        });
    }

    // Scroll Animations (Simple Intersection Observer)
    const revealElements = document.querySelectorAll('.reveal-up, .animate');
    const observerOptions = {
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                if (entry.target.classList.contains('reveal-up')) {
                    entry.target.classList.add('active');
                } else if (entry.target.classList.contains('animate')) {
                    entry.target.classList.add('in-view');
                }
            }
        });
    }, observerOptions);

    revealElements.forEach(el => observer.observe(el));
});




const body = document.querySelector('body');
const banner = document.querySelector('section.hero');
const menuTrigger = document.querySelector('button.menu-toggle');

function updateMenuTrigger() {
    const bannerBottomPosition = banner ? banner.offsetHeight : 400;
    let scrollPosition = window.pageYOffset;

    // console.log(bannerBottomPosition, scrollPosition);

    if (menuTrigger) {
        if (scrollPosition > bannerBottomPosition) {
            body.classList.add('sticky-menu');
        } else {
            body.classList.remove('sticky-menu');
        }
    }
}

// Throttle function to improve performance
function throttle(fn, wait) {
    let lastTime = 0;
    return function (...args) {
        const now = new Date().getTime();
        if (now - lastTime >= wait) {
            fn(...args);
            lastTime = now;
        }
    };
}

['resize', 'scroll'].forEach(event => {
    window.addEventListener(event, throttle(updateMenuTrigger, 20));
});
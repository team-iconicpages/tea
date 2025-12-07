// Common JavaScript functions used across all pages

// Mobile Menu Handler (can be used by all pages)
function initMobileMenu() {
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobileMenu');
    const lines = document.querySelectorAll('.hamburger-line');

    if (!hamburger || !mobileMenu || lines.length === 0) {
        return;
    }

    let menuOpen = false;
    let tl, tHam;

    // Initialize GSAP animations if available
    if (typeof gsap !== 'undefined') {
        tl = gsap.timeline({ paused: true });
        tl.to('#mobileMenu', { autoAlpha: 1, height: 'auto', duration: 0.35, ease: 'power2.out' })
            .from('#mobileMenu li', { y: -8, autoAlpha: 0, stagger: 0.05, duration: 0.28 }, '-=0.2');

        tHam = gsap.timeline({ paused: true, defaults: { duration: 0.25, ease: 'power2.inOut' } });
        tHam.to(lines[0], { attr: { d: "M6 6L18 18" } }, 0);
        tHam.to(lines[1], { autoAlpha: 0 }, 0);
        tHam.to(lines[2], { attr: { d: "M6 18L18 6" } }, 0);
    }

    hamburger.addEventListener('click', () => {
        menuOpen = !menuOpen;
        if (menuOpen) {
            if (tHam && tl) {
                tHam.play();
                tl.play();
            }
            mobileMenu.classList.remove('hidden');
            // Animate hamburger icon without GSAP if needed
            if (!tHam) {
                lines[0].setAttribute('d', 'M6 6L18 18');
                lines[1].style.opacity = '0';
                lines[2].setAttribute('d', 'M6 18L18 6');
            }
        } else {
            if (tHam && tl) {
                tHam.reverse();
                tl.reverse();
            }
            setTimeout(() => {
                mobileMenu.classList.add('hidden');
            }, tHam ? 350 : 0);
            // Reset hamburger icon without GSAP if needed
            if (!tHam) {
                lines[0].setAttribute('d', 'M4 7H20');
                lines[1].style.opacity = '1';
                lines[2].setAttribute('d', 'M4 17H20');
            }
        }
    });

    // Close mobile menu when clicking a link
    const mobileLinks = document.querySelectorAll('#mobileMenu a');
    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (menuOpen) {
                menuOpen = false;
                if (tHam && tl) {
                    tHam.reverse();
                    tl.reverse();
                }
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                }, tHam ? 350 : 0);
                // Reset hamburger icon without GSAP if needed
                if (!tHam) {
                    lines[0].setAttribute('d', 'M4 7H20');
                    lines[1].style.opacity = '1';
                    lines[2].setAttribute('d', 'M4 17H20');
                }
            }
        });
    });
}

// Smooth scrolling for navigation links
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const offsetTop = target.offsetTop - 80;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// Navbar scroll behavior
function initNavbarScroll() {
    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;

            if (currentScroll > 100) {
                navbar.style.transform = 'translateY(0)';
                navbar.style.boxShadow = '0 10px 40px rgba(0, 0, 0, 0.1)';
            } else {
                navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.08)';
            }
        });
    }
}

// Initialize common functions when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    initSmoothScroll();
    initNavbarScroll();
});


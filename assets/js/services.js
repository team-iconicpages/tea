// Register GSAP plugins
gsap.registerPlugin(ScrollTrigger);

// Wait for DOM to be ready before accessing elements
document.addEventListener('DOMContentLoaded', () => {
    // 1. Process Steps - GSAP reveal animation
    gsap.utils.toArray('.process-step').forEach((step, index) => {
        gsap.from(step, {
            scrollTrigger: {
                trigger: step,
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            opacity: 0,
            y: 30,
            duration: 0.8,
            delay: index * 0.15,
            ease: 'power2.out'
        });
    });

    // Animate process arrows with Anime.js
    const arrows = document.querySelectorAll('.process-arrow');
    arrows.forEach((arrow, index) => {
        if (typeof anime !== 'undefined') {
            anime({
                targets: arrow,
                scaleX: [0, 1],
                duration: 1000,
                delay: index * 150 + 500,
                easing: 'easeOutQuad'
            });
        }
    });

    // 2. Services List - Card stagger animation
    gsap.from('.service-card', {
        scrollTrigger: {
            trigger: '#services-list',
            start: 'top 70%'
        },
        opacity: 0,
        y: 40,
        duration: 0.8,
        stagger: 0.15,
        ease: 'power2.out'
    });

    // NEW tag pulse animation with Anime.js
    const newTag = document.querySelector('.new-tag');
    if (newTag && typeof anime !== 'undefined') {
        anime({
            targets: newTag,
            scale: [1, 1.15, 1],
            duration: 2000,
            easing: 'easeInOutSine',
            loop: true
        });
    }

    // Smooth scrolling for navigation links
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

    // Navbar scroll behavior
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
});


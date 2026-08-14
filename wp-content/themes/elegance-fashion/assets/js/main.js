/**
 * Elegance Ladies Fashion - Main JavaScript
 * Version: 1.0.0
 */

(function() {
    'use strict';

    // ========================
    // Mobile Menu Toggle
    // ========================
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mainNav = document.getElementById('main-navigation');

    if (mobileToggle && mainNav) {
        mobileToggle.addEventListener('click', function() {
            const isOpen = mainNav.classList.toggle('is-open');
            mobileToggle.setAttribute('aria-expanded', isOpen.toString());
            
            // Animate hamburger bars
            const spans = mobileToggle.querySelectorAll('span');
            if (isOpen) {
                spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                spans[1].style.opacity = '0';
                spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
            } else {
                spans[0].style.transform = '';
                spans[1].style.opacity = '';
                spans[2].style.transform = '';
            }
        });

        // Close menu on outside click
        document.addEventListener('click', function(e) {
            if (!mobileToggle.contains(e.target) && !mainNav.contains(e.target)) {
                mainNav.classList.remove('is-open');
                mobileToggle.setAttribute('aria-expanded', 'false');
                const spans = mobileToggle.querySelectorAll('span');
                spans[0].style.transform = '';
                spans[1].style.opacity = '';
                spans[2].style.transform = '';
            }
        });
    }

    // ========================
    // Smooth Scroll for Anchor Links
    // ========================
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                const headerHeight = document.getElementById('site-header') ? 
                    document.getElementById('site-header').offsetHeight : 80;
                const offsetTop = target.getBoundingClientRect().top + window.scrollY - headerHeight - 20;
                
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });

    // ========================
    // Header Scroll Behaviour
    // ========================
    const header = document.getElementById('site-header');
    if (header) {
        let lastScrollY = window.scrollY;
        
        window.addEventListener('scroll', function() {
            const currentScrollY = window.scrollY;
            
            if (currentScrollY > 100) {
                header.style.boxShadow = '0 4px 30px rgba(200, 99, 126, 0.2)';
            } else {
                header.style.boxShadow = '0 2px 20px rgba(200, 99, 126, 0.1)';
            }
            
            lastScrollY = currentScrollY;
        }, { passive: true });
    }

    // ========================
    // Contact Form Enhancement
    // ========================
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            const submitBtn = contactForm.querySelector('.form-submit-btn');
            if (submitBtn) {
                submitBtn.textContent = '⏳ Sending...';
                submitBtn.disabled = true;
            }
        });

        // Real-time validation feedback
        const requiredInputs = contactForm.querySelectorAll('[required]');
        requiredInputs.forEach(function(input) {
            input.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    this.style.borderColor = '#e74c3c';
                    this.style.boxShadow = '0 0 0 3px rgba(231, 76, 60, 0.1)';
                } else {
                    this.style.borderColor = '#27ae60';
                    this.style.boxShadow = '0 0 0 3px rgba(39, 174, 96, 0.1)';
                }
            });

            input.addEventListener('focus', function() {
                this.style.borderColor = 'var(--color-primary, #c8637e)';
                this.style.boxShadow = '0 0 0 3px rgba(200, 99, 126, 0.1)';
            });
        });
    }

    // ========================
    // Scroll-Reveal Animation (Simple CSS Class Toggle)
    // ========================
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Add initial styles for elements to animate
        const style = document.createElement('style');
        style.textContent = `
            .service-card,
            .category-card,
            .testimonial-card,
            .mvv-card,
            .value-item,
            .service-page-card,
            .process-step {
                opacity: 0;
                transform: translateY(30px);
                transition: opacity 0.6s ease, transform 0.6s ease;
            }
            .service-card.is-visible,
            .category-card.is-visible,
            .testimonial-card.is-visible,
            .mvv-card.is-visible,
            .value-item.is-visible,
            .service-page-card.is-visible,
            .process-step.is-visible {
                opacity: 1;
                transform: translateY(0);
            }
        `;
        document.head.appendChild(style);

        const animatableElements = document.querySelectorAll(
            '.service-card, .category-card, .testimonial-card, .mvv-card, .value-item, .service-page-card, .process-step'
        );

        animatableElements.forEach(function(el, index) {
            // Stagger animation delays
            el.style.transitionDelay = (index % 4) * 0.1 + 's';
            revealObserver.observe(el);
        });
    }

    // ========================
    // Marquee Accessibility (pause on hover)
    // ========================
    const marqueeTrack = document.querySelector('.marquee-track');
    const marqueeStrip = document.querySelector('.marquee-strip');
    if (marqueeTrack && marqueeStrip) {
        marqueeStrip.addEventListener('mouseenter', function() {
            marqueeTrack.style.animationPlayState = 'paused';
        });
        marqueeStrip.addEventListener('mouseleave', function() {
            marqueeTrack.style.animationPlayState = 'running';
        });
    }

})();

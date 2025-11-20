/**
 * UDISE Plus 2025-26 - Main JavaScript
 * Standalone Version - Pure JavaScript (No Dependencies)
 */

(function() {
    'use strict';

    // ===================================
    // UTILITY FUNCTIONS
    // ===================================

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    function isInViewport(element) {
        const rect = element.getBoundingClientRect();
        return (
            rect.top >= 0 &&
            rect.left >= 0 &&
            rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.right <= (window.innerWidth || document.documentElement.clientWidth)
        );
    }

    // ===================================
    // PAGE LOADER
    // ===================================

    window.addEventListener('load', function() {
        const loader = document.getElementById('page-loader');
        if (loader) {
            loader.style.opacity = '0';
            setTimeout(() => {
                loader.style.display = 'none';
            }, 300);
        }
    });

    // ===================================
    // HEADER SCROLL BEHAVIOR
    // ===================================

    const header = document.getElementById('masthead');
    let lastScroll = 0;

    function handleScroll() {
        const currentScroll = window.pageYOffset;

        if (currentScroll > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }

        lastScroll = currentScroll;
    }

    window.addEventListener('scroll', debounce(handleScroll, 10));

    // ===================================
    // MOBILE MENU
    // ===================================

    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mainNavigation = document.getElementById('site-navigation');

    if (mobileMenuToggle && mainNavigation) {
        mobileMenuToggle.addEventListener('click', function() {
            this.classList.toggle('active');
            mainNavigation.classList.toggle('active');

            const isExpanded = this.classList.contains('active');
            this.setAttribute('aria-expanded', isExpanded);

            document.body.style.overflow = isExpanded ? 'hidden' : '';
        });

        document.addEventListener('click', function(event) {
            if (!mainNavigation.contains(event.target) && !mobileMenuToggle.contains(event.target)) {
                mobileMenuToggle.classList.remove('active');
                mainNavigation.classList.remove('active');
                mobileMenuToggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && mainNavigation.classList.contains('active')) {
                mobileMenuToggle.classList.remove('active');
                mainNavigation.classList.remove('active');
                mobileMenuToggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }
        });
    }

    // ===================================
    // BACK TO TOP BUTTON
    // ===================================

    const backToTopButton = document.getElementById('back-to-top');

    if (backToTopButton) {
        function toggleBackToTop() {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('visible');
            } else {
                backToTopButton.classList.remove('visible');
            }
        }

        window.addEventListener('scroll', debounce(toggleBackToTop, 100));

        backToTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // ===================================
    // ANIMATED COUNTERS
    // ===================================

    const statNumbers = document.querySelectorAll('.stat-number[data-count]');
    let countersAnimated = false;

    function animateCounters() {
        if (countersAnimated) return;

        const firstStat = statNumbers[0];
        if (firstStat && isInViewport(firstStat)) {
            countersAnimated = true;

            statNumbers.forEach((stat, index) => {
                const target = parseInt(stat.getAttribute('data-count'));
                const duration = 2000;
                const step = target / (duration / 16);
                let current = 0;

                setTimeout(() => {
                    const timer = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            current = target;
                            clearInterval(timer);
                        }

                        let displayValue = Math.floor(current);
                        if (displayValue >= 1000000) {
                            displayValue = (displayValue / 1000000).toFixed(1) + 'M+';
                        } else if (displayValue >= 1000) {
                            displayValue = (displayValue / 1000).toFixed(1) + 'K+';
                        } else {
                            displayValue = displayValue + '+';
                        }

                        stat.textContent = displayValue;
                    }, 16);
                }, index * 100);
            });
        }
    }

    if (statNumbers.length > 0) {
        window.addEventListener('scroll', debounce(animateCounters, 100));
        animateCounters();
    }

    // ===================================
    // HERO PARTICLE ANIMATION
    // ===================================

    const heroParticles = document.getElementById('hero-particles');

    if (heroParticles) {
        const particleColors = [
            'rgba(255, 255, 255, 0.5)',
            'rgba(255, 255, 255, 0.3)',
            'rgba(96, 165, 250, 0.4)'
        ];

        function createParticle() {
            const particle = document.createElement('div');
            const size = Math.random() * 4 + 2;

            particle.style.position = 'absolute';
            particle.style.width = size + 'px';
            particle.style.height = size + 'px';
            particle.style.background = particleColors[Math.floor(Math.random() * particleColors.length)];
            particle.style.borderRadius = '50%';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.top = '100%';
            particle.style.pointerEvents = 'none';

            const duration = Math.random() * 15 + 10;
            const drift = (Math.random() - 0.5) * 100;

            particle.style.animation = `floatUp ${duration}s linear`;

            const keyframes = `
                @keyframes floatUp {
                    0% {
                        transform: translateY(0) translateX(0);
                        opacity: 0;
                    }
                    10% {
                        opacity: 1;
                    }
                    90% {
                        opacity: 1;
                    }
                    100% {
                        transform: translateY(-100vh) translateX(${drift}px);
                        opacity: 0;
                    }
                }
            `;

            if (!document.getElementById('particle-animations')) {
                const style = document.createElement('style');
                style.id = 'particle-animations';
                style.textContent = keyframes;
                document.head.appendChild(style);
            }

            heroParticles.appendChild(particle);

            setTimeout(() => {
                particle.remove();
            }, duration * 1000);
        }

        const particleInterval = setInterval(createParticle, 300);

        const heroSection = document.querySelector('.hero-section');
        if (heroSection) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) {
                        clearInterval(particleInterval);
                    }
                });
            });
            observer.observe(heroSection);
        }
    }

    // ===================================
    // SMOOTH SCROLL FOR ANCHOR LINKS
    // ===================================

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');

            if (href === '#' || href === '#0') {
                e.preventDefault();
                return;
            }

            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();

                const headerOffset = 80;
                const elementPosition = target.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });

                if (mainNavigation && mainNavigation.classList.contains('active')) {
                    mobileMenuToggle.classList.remove('active');
                    mainNavigation.classList.remove('active');
                    mobileMenuToggle.setAttribute('aria-expanded', 'false');
                    document.body.style.overflow = '';
                }
            }
        });
    });

    // ===================================
    // ANIMATE ON SCROLL (AOS)
    // ===================================

    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = entry.target.getAttribute('data-aos-delay');
                if (delay) {
                    setTimeout(() => {
                        entry.target.classList.add('aos-animate');
                    }, parseInt(delay));
                } else {
                    entry.target.classList.add('aos-animate');
                }
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('[data-aos]').forEach(element => {
        observer.observe(element);
    });

    // ===================================
    // LAZY LOAD IMAGES
    // ===================================

    const lazyImages = document.querySelectorAll('img[loading="lazy"]');

    if ('IntersectionObserver' in window && lazyImages.length > 0) {
        const imageObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.classList.add('loaded');
                    imageObserver.unobserve(img);
                }
            });
        });

        lazyImages.forEach(img => imageObserver.observe(img));
    }

    // ===================================
    // ACTIVE NAVIGATION HIGHLIGHT
    // ===================================

    function highlightActiveNavItem() {
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-menu a[href^="#"]');

        if (sections.length === 0 || navLinks.length === 0) return;

        let current = '';
        const scrollPosition = window.pageYOffset + 100;

        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;

            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                current = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === '#' + current) {
                link.classList.add('active');
            }
        });
    }

    window.addEventListener('scroll', debounce(highlightActiveNavItem, 100));
    highlightActiveNavItem();

    // ===================================
    // PREVENT DEFAULT ON DUMMY LINKS
    // ===================================

    document.querySelectorAll('a[href="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
        });
    });

    // ===================================
    // ACCESSIBILITY ENHANCEMENTS
    // ===================================

    if (mainNavigation) {
        const focusableElements = mainNavigation.querySelectorAll(
            'a[href], button:not([disabled])'
        );

        if (focusableElements.length > 0) {
            const firstFocusable = focusableElements[0];
            const lastFocusable = focusableElements[focusableElements.length - 1];

            mainNavigation.addEventListener('keydown', function(e) {
                if (e.key === 'Tab' && mainNavigation.classList.contains('active')) {
                    if (e.shiftKey) {
                        if (document.activeElement === firstFocusable) {
                            lastFocusable.focus();
                            e.preventDefault();
                        }
                    } else {
                        if (document.activeElement === lastFocusable) {
                            firstFocusable.focus();
                            e.preventDefault();
                        }
                    }
                }
            });
        }
    }

    // ===================================
    // PERFORMANCE MONITORING
    // ===================================

    if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1' || window.location.hostname === '') {
        window.addEventListener('load', function() {
            if (window.performance && window.performance.timing) {
                const perfData = window.performance.timing;
                const pageLoadTime = perfData.loadEventEnd - perfData.navigationStart;
                const connectTime = perfData.responseEnd - perfData.requestStart;
                const renderTime = perfData.domComplete - perfData.domLoading;

                console.log('%c⚡ Performance Metrics', 'color: #10b981; font-weight: bold; font-size: 14px;');
                console.log('Page Load Time:', pageLoadTime + 'ms');
                console.log('Connect Time:', connectTime + 'ms');
                console.log('Render Time:', renderTime + 'ms');
            }
        });
    }

    // ===================================
    // ADD ENTRANCE ANIMATIONS
    // ===================================

    setTimeout(() => {
        document.body.classList.add('loaded');
    }, 100);

    // ===================================
    // CONSOLE MESSAGE
    // ===================================

    console.log('%cUDISE+ 2025-26', 'color: #2563eb; font-weight: bold; font-size: 24px; text-shadow: 2px 2px 4px rgba(0,0,0,0.2);');
    console.log('%cEducational Data Management System', 'color: #6b7280; font-size: 14px;');
    console.log('%cVersion 1.0.0 - Optimized for Performance', 'color: #10b981; font-size: 12px;');
    console.log('%c\nWebsite Features:', 'color: #2563eb; font-weight: bold; font-size: 12px;');
    console.log('✓ Pure JavaScript (No Dependencies)');
    console.log('✓ Optimized for Speed');
    console.log('✓ Fully Responsive');
    console.log('✓ Accessible (WCAG 2.1 AA)');
    console.log('✓ Modern ES6+ Code');

})();

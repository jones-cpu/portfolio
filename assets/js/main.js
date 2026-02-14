(function() {
    'use strict';

    
    // PAGE LOADER — hide after page fully loads
    
    const pageLoader = document.getElementById('page-loader');
    if (pageLoader) {
        window.addEventListener('load', function () {
            setTimeout(function () {
                pageLoader.classList.add('loaded');
            }, 800);
        });
        // Fallback
        setTimeout(function () { pageLoader.classList.add('loaded'); }, 2500);
    }

    
    // SCROLL PROGRESS BAR
    
    const progressBar = document.getElementById('scroll-progress');
    if (progressBar) {
        window.addEventListener('scroll', function () {
            const scrollTop     = window.scrollY;
            const docHeight     = document.documentElement.scrollHeight - window.innerHeight;
            const scrollPercent = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
            progressBar.style.width = scrollPercent + '%';
        }, { passive: true });
    }

    
    // THEME TOGGLE - Dark/Light Mode
    
    const themeToggle = document.getElementById('themeToggle');
    const htmlElement = document.documentElement;

    const currentTheme = localStorage.getItem('theme') || 'light';
    htmlElement.setAttribute('data-theme', currentTheme);

    function updateThemeIcon() {
        if (!themeToggle) return;
        const icon = themeToggle.querySelector('i');
        if (htmlElement.getAttribute('data-theme') === 'dark') {
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
        } else {
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
        }
    }

    updateThemeIcon();

    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            const curr = htmlElement.getAttribute('data-theme');
            const next = curr === 'dark' ? 'light' : 'dark';
            htmlElement.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            updateThemeIcon();
        });
    }

    
    // TYPING ANIMATION
    
    const typingElement = document.querySelector('.typing-text');

    if (typingElement) {
        const phrases = [
            'Computer Science Student',
            'Web Developer',
            'PHP Enthusiast',
            'Coding Instructor',
            'Problem Solver'
        ];

        let phraseIndex = 0;
        let charIndex   = 0;
        let isDeleting  = false;
        let typingSpeed = 100;

        function type() {
            const currentPhrase = phrases[phraseIndex];

            if (isDeleting) {
                typingElement.textContent = currentPhrase.substring(0, charIndex - 1);
                charIndex--;
                typingSpeed = 50;
            } else {
                typingElement.textContent = currentPhrase.substring(0, charIndex + 1);
                charIndex++;
                typingSpeed = 100;
            }

            typingElement.innerHTML += '<span class="typing-cursor"></span>';

            if (!isDeleting && charIndex === currentPhrase.length) {
                typingSpeed  = 2000;
                isDeleting   = true;
            } else if (isDeleting && charIndex === 0) {
                isDeleting   = false;
                phraseIndex  = (phraseIndex + 1) % phrases.length;
                typingSpeed  = 500;
            }

            setTimeout(type, typingSpeed);
        }

        setTimeout(type, 1000);
    }

    
    // NAVBAR SCROLL EFFECT
    
    const navbar = document.getElementById('mainNav');

    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }, { passive: true });
    }

  
    // SCROLL TO TOP BUTTON

    const scrollTopBtn = document.getElementById('scrollTop');

    if (scrollTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                scrollTopBtn.classList.add('visible');
            } else {
                scrollTopBtn.classList.remove('visible');
            }
        }, { passive: true });

        scrollTopBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // SMOOTH SCROLL — anchor links with navbar offset
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '#!') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    const navH   = navbar ? navbar.offsetHeight : 80;
                    const top    = target.getBoundingClientRect().top + window.scrollY - navH - 20;
                    window.scrollTo({ top: top, behavior: 'smooth' });
                }
            }
        });
    });

    // SMOOTH PAGE TRANSITIONS — fade out on nav click
    document.querySelectorAll('a[href]').forEach(function (link) {
        const href = link.getAttribute('href');
        if (href && href.endsWith('.php') && !href.startsWith('http') && !href.startsWith('//')) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                document.body.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                document.body.style.opacity    = '0';
                document.body.style.transform  = 'translateY(-8px)';
                const dest = href;
                setTimeout(function () { window.location.href = dest; }, 300);
            });
        }
    });

    // SCROLL-REVEAL — sections fade & slide in

    (function initReveal() {
        // Auto-add .reveal to common elements
        const selectors = [
            '.section-header',
            '.section-title',
            '.section-subtitle',
            '.project-card',
            '.skill-card',
            '.info-box',
            '.testimonial-card',
            '.contact-card',
            '.faq-item',
            'h2:not(.section-title):not(.t-name)',
            '.about-text',
        ];

        selectors.forEach(function (sel) {
            document.querySelectorAll(sel).forEach(function (el) {
                if (!el.classList.contains('reveal')) {
                    el.classList.add('reveal');
                }
            });
        });

        // Stagger grid children
        document.querySelectorAll(
            '.projects-grid, .skills-grid, .row.g-4, .row.gy-4'
        ).forEach(function (row) {
            row.classList.add('reveal-stagger');
        });

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        document.querySelectorAll('.reveal').forEach(function (el) {
            observer.observe(el);
        });
    })();

    
    // ANIMATE ON SCROLL 

    const animObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

    document.querySelectorAll('.animate-on-scroll').forEach(function(el) {
        animObserver.observe(el);
    });

    // FORM VALIDATION AND SUBMISSION
    
    const contactForm = document.getElementById('contactForm');

    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            contactForm.classList.remove('was-validated');

            if (!contactForm.checkValidity()) {
                contactForm.classList.add('was-validated');
                return;
            }

            const formData      = new FormData(contactForm);
            const submitBtn     = contactForm.querySelector('button[type="submit"]');
            const originalText  = submitBtn.innerHTML;

            submitBtn.disabled  = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

            fetch('send-email.php', { method: 'POST', body: formData })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.success) {
                        showAlert('success', data.message);
                        contactForm.reset();
                        contactForm.classList.remove('was-validated');
                    } else {
                        showAlert('danger', data.message);
                    }
                })
                .catch(function() {
                    showAlert('danger', 'An error occurred. Please try again later.');
                })
                .finally(function() {
                    submitBtn.disabled  = false;
                    submitBtn.innerHTML = originalText;
                });
        });

        // Real-time validation
        contactForm.querySelectorAll('input, textarea').forEach(function(input) {
            input.addEventListener('blur', function() {
                if (contactForm.classList.contains('was-validated')) {
                    this.classList.toggle('is-invalid', !this.checkValidity());
                    this.classList.toggle('is-valid',   this.checkValidity());
                }
            });
            input.addEventListener('input', function() {
                if (this.classList.contains('is-invalid') || this.classList.contains('is-valid')) {
                    this.classList.toggle('is-invalid', !this.checkValidity());
                    this.classList.toggle('is-valid',   this.checkValidity());
                }
            });
        });
    }

    function showAlert(type, message) {
        const alertDiv       = document.createElement('div');
        alertDiv.className   = 'alert alert-' + type;
        alertDiv.innerHTML   = '<i class="fas fa-' + (type === 'success' ? 'check-circle' : 'exclamation-circle') + '"></i> ' + message;
        contactForm.parentNode.insertBefore(alertDiv, contactForm);
        setTimeout(function() {
            alertDiv.style.transition = 'opacity 0.5s';
            alertDiv.style.opacity    = '0';
            setTimeout(function() { alertDiv.remove(); }, 500);
        }, 5000);
        alertDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }


    // SKILL + PROJECT CARD ANIMATIONS
    document.querySelectorAll('.skill-card').forEach(function(card, i) {
        card.style.animationDelay = (i * 0.1) + 's';
        card.classList.add('animate-on-scroll');
    });

    document.querySelectorAll('.project-card').forEach(function(card, i) {
        card.style.animationDelay = (i * 0.15) + 's';
        card.classList.add('animate-on-scroll');
    });

 
    // MOBILE MENU AUTO-CLOSE
    
    const navbarCollapse = document.querySelector('.navbar-collapse');
    document.querySelectorAll('.nav-link').forEach(function(link) {
        link.addEventListener('click', function() {
            if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                new bootstrap.Collapse(navbarCollapse).hide();
            }
        });
    });
    // LAZY LOADING IMAGES
    if ('IntersectionObserver' in window) {
        const imgObserver = new IntersectionObserver(function(entries, obs) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                    }
                    obs.unobserve(img);
                }
            });
        });
        document.querySelectorAll('img[data-src]').forEach(function(img) {
            imgObserver.observe(img);
        });
    }
    // PREVENT FORM RESUBMISSION ON REFRESH
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }

})();
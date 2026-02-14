<?php
require_once 'config.php';
$page_title = 'Home';
require_once 'includes/header.php';
?>

<!--TESTIMONIAL STYLES -->
<style>
/* ---- Section ---- */
.testimonials-section {
    padding: 80px 0;
    background: var(--bg-secondary, #f8fafc);
    position: relative;
    overflow: hidden;
}
[data-theme="dark"] .testimonials-section {
    background: #1a2332;
}

/* ---- Slider Wrapper ---- */
.testimonial-slider-wrapper {
    position: relative;
    max-width: 780px;
    margin: 0 auto 1.5rem;
    padding: 0 64px;
}

/* ---- Slider Track ---- */
.testimonial-slider {
    position: relative;
    min-height: 300px;
}

/* ---- Individual Slide ---- */
.testimonial-slide {
    display: none;
    animation: tFadeIn 0.5s ease;
}
.testimonial-slide.active {
    display: block;
}
@keyframes tFadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ---- Card ---- */
.testimonial-card {
    background: #ffffff;
    border-radius: 20px;
    padding: 2.5rem;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 32px rgba(44, 95, 124, 0.12);
    position: relative;
    overflow: hidden;
}
[data-theme="dark"] .testimonial-card {
    background: #0f1419;
    border-color: #2d3748;
    box-shadow: 0 8px 32px rgba(0,0,0,0.4);
}

/* Bottom accent line */
.testimonial-card::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 4px;
    background: linear-gradient(90deg, #2C5F7C, #E67E22);
}

/* ---- Big Quote Icon ---- */
.t-quote {
    font-size: 2.5rem;
    color: #2C5F7C;
    opacity: 0.2;
    margin-bottom: 1rem;
    line-height: 1;
}

/* ---- Stars ---- */
.t-stars {
    display: flex;
    gap: 5px;
    margin-bottom: 1.25rem;
}
.t-stars i { color: #F39C12; font-size: 1.1rem; }

/* ---- Message ---- */
.t-message {
    font-size: 1.05rem;
    line-height: 1.85;
    color: #4a5568;
    font-style: italic;
    margin-bottom: 1.75rem;
}
[data-theme="dark"] .t-message { color: #e2e8f0; }

/* ---- Author Row ---- */
.t-author {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding-top: 1.25rem;
    border-top: 1px solid #e2e8f0;
}
[data-theme="dark"] .t-author { border-top-color: #2d3748; }

/* ---- Avatar ---- */
.t-avatar {
    width: 56px;
    height: 56px;
    min-width: 56px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2C5F7C, #E67E22);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.1rem;
    font-family: 'Poppins', sans-serif;
    box-shadow: 0 4px 14px rgba(44, 95, 124, 0.35);
    flex-shrink: 0;
}

/* ---- Author Info ---- */
.t-info { display: flex; flex-direction: column; gap: 3px; }
.t-name {
    font-family: 'Poppins', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    color: #1a1a1a;
    display: block;
}
[data-theme="dark"] .t-name { color: #f7fafc; }
.t-role {
    font-size: 0.875rem;
    color: #2C5F7C;
    font-weight: 500;
    display: block;
}
.t-location {
    font-size: 0.8rem;
    color: #718096;
    display: flex;
    align-items: center;
    gap: 4px;
}
.t-location i { color: #E67E22; font-size: 0.75rem; }

/* ---- Prev / Next Arrows ---- */
.t-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-60%);
    width: 46px;
    height: 46px;
    border-radius: 50%;
    border: 2px solid #e2e8f0;
    background: #ffffff;
    color: #2C5F7C;
    font-size: 1rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    z-index: 10;
    box-shadow: 0 2px 8px rgba(44,95,124,0.1);
}
[data-theme="dark"] .t-arrow {
    background: #1a2332;
    border-color: #2d3748;
    color: #4A8AAD;
}
.t-arrow:hover {
    background: #2C5F7C;
    color: #fff;
    border-color: #2C5F7C;
    transform: translateY(-60%) scale(1.1);
}
.t-prev { left: 0; }
.t-next { right: 0; }

/* ---- Dots ---- */
.t-dots {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 1.75rem;
}
.t-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    border: none;
    background: #e2e8f0;
    cursor: pointer;
    transition: all 0.3s ease;
    padding: 0;
}
.t-dot.active {
    width: 28px;
    border-radius: 5px;
    background: linear-gradient(90deg, #2C5F7C, #E67E22);
}
.t-dot:hover { background: #2C5F7C; transform: scale(1.2); }

/* ---- Counter ---- */
.t-counter {
    text-align: center;
    color: #718096;
    font-size: 0.9rem;
    margin-top: 0.75rem;
    font-family: 'Poppins', sans-serif;
}
.t-counter span { color: #2C5F7C; font-weight: 600; }

/* ---- Responsive ---- */
@media (max-width: 768px) {
    .testimonial-slider-wrapper { padding: 0 44px; }
    .t-arrow { width: 36px; height: 36px; font-size: 0.85rem; }
    .testimonial-card { padding: 1.75rem 1.5rem; }
    .t-message { font-size: 0.95rem; }
    .testimonial-slider { min-height: 340px; }
}
@media (max-width: 480px) {
    .testimonial-slider-wrapper { padding: 0 36px; }
    .t-arrow { width: 30px; height: 30px; font-size: 0.8rem; }
    .testimonial-card { padding: 1.5rem 1.25rem; }
    .testimonial-slider { min-height: 380px; }
}
</style>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <img src="assets/images/profile.jpg" alt="Jones Mwamba" class="profile-image">
        <h1 class="animate__animated animate__fadeInUp">Jones Mwamba</h1>
        <div class="typing-text"></div>
        <div class="hero-buttons">
            <a href="projects.php" class="btn-primary-custom">
                <i class="fas fa-briefcase"></i> View My Work
            </a>
            <a href="contact.php" class="btn-outline-custom">
                <i class="fas fa-envelope"></i> Get In Touch
            </a>
        </div>
    </div>
</section>

<!-- Quick About Section -->
<section class="section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 data-aos="fade-right">Welcome to My Portfolio</h2>
                <p class="about-text" data-aos="fade-right" data-aos-delay="100"></p>
                <p class="about-text" data-aos="fade-right" data-aos-delay="200">
                    I'm a passionate Computer Science student from Lusaka, Zambia, dedicated to creating 
                    innovative web solutions and exploring the vast world of technology. My journey in tech 
                    is driven by curiosity, creativity, and a commitment to continuous learning.
                </p>
                <div data-aos="fade-right" data-aos-delay="300">
                    <a href="about.php" class="btn-primary-custom">
                        <i class="fas fa-user"></i> Learn More About Me
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row">
                    <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="100">
                        <div class="info-box text-center">
                            <i class="fas fa-code" style="font-size:3rem;color:var(--primary-color);margin-bottom:15px;"></i>
                            <h4>Web Development</h4>
                            <p>Creating responsive and dynamic websites</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="200">
                        <div class="info-box text-center">
                            <i class="fas fa-graduation-cap" style="font-size:3rem;color:var(--secondary-color);margin-bottom:15px;"></i>
                            <h4>Computer Science</h4>
                            <p>Pursuing excellence in CS education</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="300">
                        <div class="info-box text-center">
                            <i class="fas fa-laptop-code" style="font-size:3rem;color:var(--primary-color);margin-bottom:15px;"></i>
                            <h4>Problem Solving</h4>
                            <p>Tackling challenges with innovative solutions</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="400">
                        <div class="info-box text-center">
                            <i class="fas fa-lightbulb" style="font-size:3rem;color:var(--secondary-color);margin-bottom:15px;"></i>
                            <h4>Innovation</h4>
                            <p>Bringing creative ideas to life</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects Section -->
<section class="section featured-projects">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Featured Projects</h2>
            <p class="section-subtitle">
                A showcase of my recent work in web development and programming
            </p>
        </div>
        <div class="projects-grid">
            <?php
            $projects = [
                [
                    'title'        => 'Personal Portfolio Website',
                    'description'  => 'A modern, responsive portfolio website built with PHP and Bootstrap. Features include dark/light mode toggle, contact form with PHPMailer integration, smooth animations, and fully responsive design across all devices.',
                    'image'        => 'assets/images/portfolio_project.jpg',
                    'technologies' => ['PHP', 'Bootstrap 5', 'JavaScript', 'CSS3', 'PHPMailer'],
                    'github'       => 'https://github.com/jones-cpu/portfolio',
                    'slug'         => 'portfolio-website'
                ],
                [
                    'title'        => 'Student Management System',
                    'description'  => 'A comprehensive web application for managing student records, grades, and attendance. Includes admin dashboard, student profiles, course management, grade tracking, and detailed reporting capabilities.',
                    'image'        => 'assets/images/student_management_system.jpg',
                    'technologies' => ['PHP', 'MySQL', 'Bootstrap', 'JavaScript', 'Chart.js'],
                    'github'       => 'https://github.com/jones-cpu/student-management',
                    'slug'         => 'student-management'
                ],
                [
                    'title'        => 'Authentication System',
                    'description'  => 'A secure user authentication system implementing industry best practices. Features user registration with email verification, secure login, password reset functionality, session management, and protection against common vulnerabilities.',
                    'image'        => 'assets/images/login_system.jpg',
                    'technologies' => ['PHP', 'MySQL', 'JavaScript', 'HTML5/CSS3', 'Bootstrap'],
                    'github'       => 'https://github.com/jones-cpu/auth-system',
                    'slug'         => 'authentication-system'
                ]
            ];
            foreach ($projects as $index => $project):
            ?>
            <div class="project-card animate-on-scroll" style="animation-delay:<?php echo $index * 0.15; ?>s;">
                <div class="project-image-container">
                    <img src="<?php echo $project['image']; ?>" alt="<?php echo $project['title']; ?>" class="project-image">
                </div>
                <div class="project-body">
                    <h3 class="project-title"><?php echo $project['title']; ?></h3>
                    <p class="project-description"><?php echo $project['description']; ?></p>
                    <div class="tech-badges">
                        <?php foreach ($project['technologies'] as $tech): ?>
                            <span class="tech-badge"><?php echo $tech; ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="project-links">
                        <a href="project_details.php?project=<?php echo $project['slug']; ?>" class="btn-project btn-details">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                        <a href="<?php echo $project['github']; ?>" target="_blank" rel="noopener" class="btn-project btn-github">
                            <i class="fab fa-github"></i> GitHub
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5">
            <a href="projects.php" class="btn-primary-custom">
                <i class="fas fa-th"></i> View All Projects
            </a>
        </div>
    </div>
</section>

<!-- TESTIMONIALS SLIDESHOW -->
<section class="testimonials-section">
    <div class="container">

        <!-- Header -->
        <div class="section-header" style="text-align:center; margin-bottom:3rem;">
            <h2 class="section-title">What People Say</h2>
            <p class="section-subtitle">
                Feedback from clients, students, and colleagues I have worked with
            </p>
        </div>

        <?php
        $testimonials = [
            [
                'name'     => 'Chanda Mutale',
                'role'     => 'Small Business Owner',
                'location' => 'Lusaka, Zambia',
                'initials' => 'CM',
                'stars'    => 5,
                'message'  => 'Jones built a professional website for my business in just one week. The design is clean, works perfectly on my phone, and he even taught me how to update it myself. Very talented and reliable developer!'
            ],
            [
                'name'     => 'Bwalya Mutaba',
                'role'     => 'Computer Science Student',
                'location' => 'Copperbelt, Zambia',
                'initials' => 'BM',
                'stars'    => 5,
                'message'  => 'Jones tutored me in PHP and MySQL for two months. He explains things in a very simple way that is easy to understand. I went from knowing nothing to building my own student management system!'
            ],
            [
                'name'     => 'Mwila Kabwe',
                'role'     => 'Freelance Designer',
                'location' => 'Lusaka, Zambia',
                'initials' => 'MK',
                'stars'    => 5,
                'message'  => 'I collaborated with Jones on a client project and was impressed by his code quality. His PHP backend was clean, secure, and well documented. A great developer to work with on any project.'
            ],
            [
                'name'     => 'Natasha Phiri',
                'role'     => 'IT Student',
                'location' => 'Lusaka, Zambia',
                'initials' => 'NP',
                'stars'    => 5,
                'message'  => 'Jones helped me fix bugs in my project the night before my deadline. He was patient, professional, and solved everything quickly. I passed with distinction thanks to his help!'
            ],
            [
                'name'     => 'Emmanuel Zulu',
                'role'     => 'Entrepreneur',
                'location' => 'Ndola, Zambia',
                'initials' => 'EZ',
                'stars'    => 5,
                'message'  => 'Jones created a beautiful portfolio website for me with a contact form that actually sends emails. He delivered on time and the dark mode feature impressed all my clients. Very professional!'
            ],
            [
                'name'     => 'Grace Tembo',
                'role'     => 'Coding Bootcamp Graduate',
                'location' => 'Lusaka, Zambia',
                'initials' => 'GT',
                'stars'    => 5,
                'message'  => 'Taking coding lessons from Jones was the best decision I made. He is patient and genuinely cares about his students understanding. I now build websites confidently because of his teaching!'
            ]
        ];
        $total = count($testimonials);
        ?>

        <!-- Slider Wrapper -->
        <div class="testimonial-slider-wrapper">

            <!-- Slides -->
            <div class="testimonial-slider" id="testimonialSlider">
                <?php foreach ($testimonials as $i => $t): ?>
                <div class="testimonial-slide <?php echo $i === 0 ? 'active' : ''; ?>" data-index="<?php echo $i; ?>">
                    <div class="testimonial-card">

                        <!-- Quote -->
                        <div class="t-quote"><i class="fas fa-quote-left"></i></div>

                        <!-- Stars -->
                        <div class="t-stars">
                            <?php for ($s = 0; $s < $t['stars']; $s++): ?>
                                <i class="fas fa-star"></i>
                            <?php endfor; ?>
                        </div>

                        <!-- Message -->
                        <p class="t-message">"<?php echo $t['message']; ?>"</p>

                        <!-- Author -->
                        <div class="t-author">
                            <div class="t-avatar"><?php echo $t['initials']; ?></div>
                            <div class="t-info">
                                <strong class="t-name"><?php echo $t['name']; ?></strong>
                                <span class="t-role"><?php echo $t['role']; ?></span>
                                <span class="t-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <?php echo $t['location']; ?>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Arrows -->
            <button class="t-arrow t-prev" id="tPrev" aria-label="Previous">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="t-arrow t-next" id="tNext" aria-label="Next">
                <i class="fas fa-chevron-right"></i>
            </button>

            <!-- Dots -->
            <div class="t-dots">
                <?php for ($d = 0; $d < $total; $d++): ?>
                    <button class="t-dot <?php echo $d === 0 ? 'active' : ''; ?>"
                            data-index="<?php echo $d; ?>"
                            aria-label="Slide <?php echo $d + 1; ?>">
                    </button>
                <?php endfor; ?>
            </div>

        </div><!-- end wrapper -->

        <!-- Counter -->
        <div class="t-counter">
            <span id="tCurrent">1</span> of <span><?php echo $total; ?></span>
        </div>

        <!-- CTA -->
        <div style="text-align:center; margin-top:2rem;">
            <p style="color:#718096; margin-bottom:1.5rem;">
                Ready to join my happy clients? Let's work together!
            </p>
            <div class="hero-buttons">
                <a href="contact.php" class="btn-primary-custom">
                    <i class="fas fa-envelope"></i> Hire Me
                </a>
                <a href="about.php" class="btn-outline-custom"
                   style="background:var(--primary-color);color:white;border-color:var(--primary-color);">
                    <i class="fas fa-user"></i> About Me
                </a>
            </div>
        </div>

    </div>
</section>

<!-- Slideshow JavaScript -->
<script>
(function () {
    var slides    = document.querySelectorAll('.testimonial-slide');
    var dots      = document.querySelectorAll('.t-dot');
    var prevBtn   = document.getElementById('tPrev');
    var nextBtn   = document.getElementById('tNext');
    var currentEl = document.getElementById('tCurrent');
    var current   = 0;
    var total     = slides.length;
    var timer     = null;

    function goTo(index) {
        if (index < 0)      index = total - 1;
        if (index >= total) index = 0;

        // Hide all slides
        slides.forEach(function(s) { s.classList.remove('active'); });
        dots.forEach(function(d)   { d.classList.remove('active'); });

        // Show target slide
        current = index;
        slides[current].classList.add('active');
        dots[current].classList.add('active');
        currentEl.textContent = current + 1;
    }

    function startAuto() {
        clearInterval(timer);
        timer = setInterval(function () { goTo(current + 1); }, 5000);
    }

    // Arrow clicks
    prevBtn.addEventListener('click', function () { goTo(current - 1); startAuto(); });
    nextBtn.addEventListener('click', function () { goTo(current + 1); startAuto(); });

    // Dot clicks
    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            goTo(parseInt(this.getAttribute('data-index')));
            startAuto();
        });
    });

    // Touch swipe
    var touchX = 0;
    var slider = document.getElementById('testimonialSlider');
    slider.addEventListener('touchstart', function (e) {
        touchX = e.changedTouches[0].screenX;
    }, { passive: true });
    slider.addEventListener('touchend', function (e) {
        var diff = touchX - e.changedTouches[0].screenX;
        if (Math.abs(diff) > 50) { goTo(diff > 0 ? current + 1 : current - 1); startAuto(); }
    }, { passive: true });

    // Pause on hover
    document.querySelector('.testimonial-slider-wrapper').addEventListener('mouseenter', function () { clearInterval(timer); });
    document.querySelector('.testimonial-slider-wrapper').addEventListener('mouseleave', startAuto);

    // Start
    startAuto();
})();
</script>

<?php require_once 'includes/footer.php'; ?>
<?php
require_once 'config.php';
$page_title = 'My Skills';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="section" style="margin-top: 76px; padding-top: 100px;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">My Skills</h2>
            <p class="section-subtitle">
                Technical skills and technologies I work with to bring ideas to life
            </p>
        </div>
        
        <!-- Skills Grid -->
        <div class="skills-grid">
            <?php
            // Skills data
            $skills = [
                [
                    'name' => 'HTML',
                    'icon' => 'fab fa-html5'
                ],
                [
                    'name' => 'CSS',
                    'icon' => 'fab fa-css3-alt'
                ],
                [
                    'name' => 'JavaScript',
                    'icon' => 'fab fa-js'
                ],
                [
                    'name' => 'PHP',
                    'icon' => 'fab fa-php'
                ],
                [
                    'name' => 'MySQL',
                    'icon' => 'fas fa-database'
                ],
                [
                    'name' => 'C Programming',
                    'icon' => 'fas fa-code'
                ],
                [
                    'name' => 'Networking',
                    'icon' => 'fas fa-network-wired'
                ],
                [
                    'name' => 'MS Office',
                    'icon' => 'fas fa-file-word'
                ]
            ];
            
            foreach ($skills as $skill):
            ?>
            <div class="skill-card animate-on-scroll">
                <div class="skill-icon">
                    <i class="<?php echo $skill['icon']; ?>"></i>
                </div>
                <h4 class="skill-name"><?php echo $skill['name']; ?></h4>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Additional Skills Information -->
        <div class="row mt-5 g-4">
            <div class="col-lg-6 animate-on-scroll">
                <div class="contact-form">
                    <h3><i class="fas fa-laptop-code"></i> Frontend Development</h3>
                    <p>
                        I specialize in creating responsive, user-friendly web interfaces using modern HTML5, CSS3, 
                        and JavaScript. My focus is on clean, semantic code and ensuring cross-browser compatibility 
                        for the best user experience.
                    </p>
                    <ul class="info-list">
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Responsive Design with Bootstrap & Flexbox</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Modern CSS (Variables, Grid, Animations)</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Interactive UIs with JavaScript</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Cross-browser Compatibility</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-6 animate-on-scroll">
                <div class="contact-form">
                    <h3><i class="fas fa-server"></i> Backend Development</h3>
                    <p>
                        On the backend, I work with PHP and MySQL to build robust, secure web applications. 
                        I implement proper authentication, database design, and follow security best practices 
                        to create reliable systems.
                    </p>
                    <ul class="info-list">
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>PHP Application Development</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>MySQL Database Design & Management</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>User Authentication & Security</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-6 animate-on-scroll">
                <div class="contact-form">
                    <h3><i class="fas fa-cogs"></i> Other Technical Skills</h3>
                    <p>
                        Beyond web development, I have knowledge in systems programming with C, computer networking, 
                        and productivity tools. This diverse skill set helps me approach problems from different angles.
                    </p>
                    <ul class="info-list">
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>C Programming & Data Structures</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Computer Networking Fundamentals</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Version Control with Git & GitHub</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Microsoft Office Suite</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-6 animate-on-scroll">
                <div class="contact-form">
                    <h3><i class="fas fa-users"></i> Soft Skills</h3>
                    <p>
                        Technical skills are important, but so are communication, collaboration, and the ability 
                        to explain complex concepts in simple terms. These skills help me work effectively with 
                        clients and students.
                    </p>
                    <ul class="info-list">
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Teaching & Mentoring Beginners</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Problem Analysis & Solution Design</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Clear Communication</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Time Management & Organization</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Learning Journey -->
        <div class="section-header mt-5 pt-5">
            <h3 class="section-title">Continuous Learning</h3>
            <p class="section-subtitle">
                Technology evolves rapidly, and I'm committed to staying current with industry trends and best practices
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 animate-on-scroll">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-book-reader"></i>
                    </div>
                    <h5>Currently Learning</h5>
                    <p>
                        Advanced JavaScript frameworks (React), Modern PHP practices, and Cloud technologies
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 animate-on-scroll">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h5>Future Goals</h5>
                    <p>
                        Master full-stack development, contribute to open source, and build scalable web applications
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 animate-on-scroll">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h5>Collaboration</h5>
                    <p>
                        Always open to collaborating on projects and learning from experienced developers
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Call to Action -->
        <div class="text-center mt-5 pt-5 animate-on-scroll">
            <h3>Ready to Work Together?</h3>
            <p class="section-subtitle">
                I'm available for freelance projects, coding tutoring, and collaboration opportunities
            </p>
            <div class="hero-buttons" style="margin-top: 2rem;">
                <a href="projects.php" class="btn-primary-custom">
                    <i class="fas fa-briefcase"></i> See My Work
                </a>
                <a href="contact.php" class="btn-outline-custom" style="background: var(--primary-color); color: white; border-color: var(--primary-color);">
                    <i class="fas fa-envelope"></i> Get In Touch
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
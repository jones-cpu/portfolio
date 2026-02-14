<?php
require_once 'config.php';
$page_title = 'My Projects';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="section" style="margin-top: 76px; padding-top: 100px;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">My Projects</h2>
            <p class="section-subtitle">
                A collection of web applications and systems I've built to solve real-world problems
            </p>
        </div>
        
        <!-- Projects Grid -->
        <div class="projects-grid">
            <?php
            // All projects data
            $projects = [
                [
                    'title' => 'Personal Portfolio Website',
                    'description' => 'A modern, responsive portfolio website built with PHP and Bootstrap. Features include dark/light mode toggle, contact form with PHPMailer integration, smooth animations, and fully responsive design across all devices.',
                    'image' => 'assets/images/portfolio_project.jpg',
                    'technologies' => ['PHP', 'Bootstrap 5', 'JavaScript', 'CSS3', 'PHPMailer'],
                    'github' => 'https://github.com/jones-cpu/portfolio',
                    'slug' => 'portfolio-website'
                ],
                [
                    'title' => 'Student Management System',
                    'description' => 'A comprehensive web application for managing student records, grades, and attendance. Includes admin dashboard, student profiles, course management, grade tracking, and detailed reporting capabilities.',
                    'image' => 'assets/images/student_management_system.jpg',
                    'technologies' => ['PHP', 'MySQL', 'Bootstrap', 'JavaScript', 'Chart.js'],
                    'github' => 'https://github.com/jones-cpu/student-management',
                    'slug' => 'student-management'
                ],
                [
                    'title' => 'Authentication System',
                    'description' => 'A secure user authentication system implementing industry best practices. Features user registration with email verification, secure login, password reset functionality, session management, and protection against common vulnerabilities.',
                    'image' => 'assets/images/login_system.jpg',
                    'technologies' => ['PHP', 'MySQL', 'JavaScript', 'HTML5/CSS3', 'PHPMailer'],
                    'github' => 'https://github.com/jones-cpu/auth-system',
                    'slug' => 'authentication-system'
                ]
            ];
            
            foreach ($projects as $index => $project):
            ?>
            <div class="project-card animate-on-scroll" style="animation-delay: <?php echo $index * 0.15; ?>s;">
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
        
        <!-- Development Philosophy -->
        <div class="section-header mt-5 pt-5">
            <h3 class="section-title">My Development Approach</h3>
            <p class="section-subtitle">
                The principles and practices that guide my work
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 animate-on-scroll">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h5>Mobile-First Design</h5>
                    <p>
                        Every project is built with responsive design principles, ensuring great user experience on all devices
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 animate-on-scroll">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h5>Security First</h5>
                    <p>
                        Implementing best security practices including input validation, SQL injection prevention, and secure authentication
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 animate-on-scroll">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h5>Clean Code</h5>
                    <p>
                        Writing maintainable, well-documented code that follows industry standards and best practices
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 animate-on-scroll">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h5>User-Centered</h5>
                    <p>
                        Focusing on intuitive interfaces and smooth user experiences that make applications easy to use
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 animate-on-scroll">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <h5>Performance</h5>
                    <p>
                        Optimizing code and assets for fast loading times and smooth performance across all connections
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 animate-on-scroll">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <h5>Efficient Databases</h5>
                    <p>
                        Designing normalized database schemas with proper indexing and optimized queries
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Technologies I Use -->
        <div class="section-header mt-5 pt-5">
            <h3 class="section-title">Technologies & Tools</h3>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-6 animate-on-scroll">
                <div class="contact-form">
                    <h4><i class="fas fa-layer-group"></i> Development Stack</h4>
                    <p>The core technologies I use to build web applications:</p>
                    <div class="tech-badges" style="margin-top: 1.5rem;">
                        <span class="tech-badge">HTML5</span>
                        <span class="tech-badge">CSS3</span>
                        <span class="tech-badge">JavaScript</span>
                        <span class="tech-badge">PHP</span>
                        <span class="tech-badge">MySQL</span>
                        <span class="tech-badge">Bootstrap</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 animate-on-scroll">
                <div class="contact-form">
                    <h4><i class="fas fa-tools"></i> Tools & Services</h4>
                    <p>Additional tools that enhance my development workflow:</p>
                    <div class="tech-badges" style="margin-top: 1.5rem;">
                        <span class="tech-badge">Git/GitHub</span>
                        <span class="tech-badge">XAMPP</span>
                        <span class="tech-badge">VS Code</span>
                        <span class="tech-badge">PHPMailer</span>
                        <span class="tech-badge">Font Awesome</span>
                        <span class="tech-badge">Google Fonts</span>
                        <span class="tech-badge">Chart.js</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Call to Action -->
        <div class="text-center mt-5 pt-5 animate-on-scroll">
            <h3>Interested in Collaborating?</h3>
            <p class="section-subtitle">
                I'm always excited to work on new projects and challenges. Let's discuss how we can work together!
            </p>
            <div class="hero-buttons" style="margin-top: 2rem;">
                <a href="contact.php" class="btn-primary-custom">
                    <i class="fas fa-envelope"></i> Start a Project
                </a>
                <a href="<?php echo GITHUB_URL; ?>" target="_blank" rel="noopener" class="btn-outline-custom" style="background:white; color: black; border-color: var(--text-primary);">
                    <i class="fab fa-github"></i> View on GitHub
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
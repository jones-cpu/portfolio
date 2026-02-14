<?php
require_once 'config.php';
$project_slug = isset($_GET['project']) ? sanitize_input($_GET['project']) : '';

// Project data
$projects_data = [
    'portfolio-website' => [
        'title' => 'Personal Portfolio Website',
        'category' => 'Web Development',
        'date' => 'January 2026',
        'description' => 'A modern, professional portfolio website designed to showcase my skills, projects, and experience. Built with pure PHP (no frameworks) and Bootstrap 5, this responsive website features a clean blue-gray color scheme, dark mode toggle, smooth animations, and a fully functional contact form with email integration.',
        'images' => [
            'assets/images/portfolio-detail-1.jpg',
            'assets/images/portfolio-detail-2.jpg',
            'assets/images/portfolio-detail-3.jpg'
        ],
        'features' => [
            'Fully responsive design that works on all devices and screen sizes',
            'Dark/Light mode toggle with localStorage persistence',
            'Animated typing effect on the hero section',
            'Contact form with PHPMailer and Gmail SMTP integration',
            'Automatic email replies to form submissions',
            'SEO-friendly structure with semantic HTML',
            'Smooth scroll animations and transitions',
            'Professional project showcase with filtering',
            'Integrated Google Maps showing location',
            'FAQ section for common questions',
            'Clean, maintainable PHP code structure'
        ],
        'technologies' => ['PHP', 'Bootstrap 5', 'JavaScript', 'CSS3', 'HTML5', 'PHPMailer', 'Font Awesome', 'Google Fonts'],
        'challenges' => 'The main challenge was creating a visually distinctive design that avoids generic templates while maintaining professional standards. I focused on choosing unique typography (Playfair Display + Poppins), implementing smooth animations, and ensuring the dark mode worked flawlessly across all components.',
        'github' => 'https://github.com/jones-cpu/portfolio'
    ],
    'student-management' => [
        'title' => 'Student Management System',
        'category' => 'Web Application',
        'date' => 'December 2025',
        'description' => 'A comprehensive web-based system for educational institutions to manage student information, track academic performance, and generate reports. The system provides different access levels for administrators, teachers, and students, each with appropriate permissions and features.',
        'images' => [
            'assets/images/student-detail-1.jpg',
            'assets/images/student-detail-2.jpg',
            'assets/images/student-detail-3.jpg'
        ],
        'features' => [
            'Role-based access control (Admin, Teacher, Student)',
            'Student registration and profile management',
            'Course and class management system',
            'Grade entry and tracking with GPA calculation',
            'Attendance tracking with reporting',
            'Dashboard with statistics and charts',
            'Search and filter functionality for records',
            'PDF report generation for transcripts',
            'Responsive design for mobile access',
            'Data export to Excel/CSV formats',
            'Email notifications for important updates'
        ],
        'technologies' => ['PHP', 'MySQL', 'Bootstrap', 'JavaScript', 'Chart.js', 'FPDF', 'jQuery'],
        'challenges' => 'Designing a normalized database schema that efficiently handles the relationships between students, courses, grades, and attendance was crucial. I also implemented proper validation and security measures to protect sensitive student data.',
        'github' => 'https://github.com/jones-cpu/student-management'
    ],
    'authentication-system' => [
        'title' => 'Secure Authentication System',
        'category' => 'Security / Backend',
        'date' => 'November 2025',
        'description' => 'A robust user authentication system implementing modern security best practices. This system can be integrated into any web application requiring user management, providing a secure foundation for user registration, login, and session management.',
        'images' => [
            'assets/images/auth-detail-1.jpg',
            'assets/images/auth-detail-2.jpg',
            'assets/images/auth-detail-3.jpg'
        ],
        'features' => [
            'Secure user registration with email verification',
            'Password hashing using bcrypt algorithm',
            'Login system with "Remember Me" functionality',
            'Password reset via email with secure tokens',
            'Session management and timeout handling',
            'Protection against SQL injection attacks',
            'CSRF token implementation for form security',
            'Rate limiting to prevent brute force attacks',
            'Input validation and sanitization',
            'Secure password requirements enforcement',
            'User profile management',
            'Account activation/deactivation'
        ],
        'technologies' => ['PHP', 'MySQL', 'JavaScript', 'HTML5', 'CSS3', 'PHPMailer', 'Bootstrap'],
        'challenges' => 'Security was the top priority. I implemented multiple layers of protection including prepared statements to prevent SQL injection, password hashing with bcrypt, CSRF tokens, and secure session handling. The system also includes rate limiting and email verification to prevent abuse.',
        'github' => 'https://github.com/jones-cpu/auth-system'
    ],
    'ecommerce-catalog' => [
        'title' => 'E-Commerce Product Catalog',
        'category' => 'Web Application',
        'date' => 'October 2025',
        'description' => 'An online product catalog system with shopping cart functionality. Customers can browse products, use advanced search and filtering, add items to their cart, and view their selections. The system includes an admin panel for product management.',
        'images' => [
            'assets/images/ecommerce-detail-1.jpg',
            'assets/images/ecommerce-detail-2.jpg',
            'assets/images/ecommerce-detail-3.jpg'
        ],
        'features' => [
            'Product catalog with categories and subcategories',
            'Advanced search with multiple filters',
            'Product detail pages with image galleries',
            'Shopping cart with quantity management',
            'Admin panel for product CRUD operations',
            'Category management system',
            'Product image upload and management',
            'Responsive grid layout for product display',
            'AJAX-powered cart updates without page reload',
            'Product sorting (price, name, date)',
            'Wishlist functionality',
            'Related products suggestions'
        ],
        'technologies' => ['PHP', 'MySQL', 'Bootstrap', 'JavaScript', 'AJAX', 'jQuery', 'CSS3'],
        'challenges' => 'Creating a smooth user experience was key. I used AJAX to update the cart without page reloads, implemented efficient database queries for the search and filter system, and ensured the product catalog was fast and responsive even with many items.',
        'github' => 'https://github.com/jones-cpu/ecommerce-catalog'
    ]
];

// Check if project exists
if (!isset($projects_data[$project_slug])) {
    header('Location: projects.php');
    exit;
}

$project = $projects_data[$project_slug];
$page_title = $project['title'];

require_once 'includes/header.php';
?>

<!-- Project Header -->
<div class="project-detail-header">
    <div class="container">
        <h1 class="project-detail-title"><?php echo $project['title']; ?></h1>
        <div class="project-detail-meta">
            <div class="meta-item">
                <i class="fas fa-folder"></i>
                <span><?php echo $project['category']; ?></span>
            </div>
            <div class="meta-item">
                <i class="fas fa-calendar"></i>
                <span><?php echo $project['date']; ?></span>
            </div>
            <div class="meta-item">
                <a href="<?php echo $project['github']; ?>" target="_blank" rel="noopener" style="color: white;">
                    <i class="fab fa-github"></i>
                    <span>View on GitHub</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Project Content -->
<section class="project-detail-content">
    <div class="container">
        <!-- Project Gallery -->
        <div class="project-gallery animate-on-scroll">
            <?php foreach ($project['images'] as $image): ?>
                <img src="<?php echo $image; ?>" alt="<?php echo $project['title']; ?> Screenshot" class="gallery-image">
            <?php endforeach; ?>
        </div>
        
        <!-- Project Overview -->
        <div class="detail-section animate-on-scroll">
            <h3>Project Overview</h3>
            <p><?php echo $project['description']; ?></p>
        </div>
        
        <!-- Key Features -->
        <div class="detail-section animate-on-scroll">
            <h3>Key Features</h3>
            <ul class="features-list">
                <?php foreach ($project['features'] as $feature): ?>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $feature; ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        
        <!-- Technologies Used -->
        <div class="detail-section animate-on-scroll">
            <h3>Technologies Used</h3>
            <div class="tech-badges" style="margin-top: 1.5rem;">
                <?php foreach ($project['technologies'] as $tech): ?>
                    <span class="tech-badge" style="font-size: 1rem; padding: 0.5rem 1.25rem; margin: 0.5rem;"><?php echo $tech; ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Challenges & Solutions -->
        <div class="detail-section animate-on-scroll">
            <h3>Challenges & Solutions</h3>
            <p><?php echo $project['challenges']; ?></p>
        </div>
        
        <!-- Project Links -->
        <div class="detail-section animate-on-scroll">
            <h3>View Project</h3>
            <div class="hero-buttons">
                <a href="<?php echo $project['github']; ?>" target="_blank" rel="noopener" class="btn-primary-custom">
                    <i class="fab fa-github"></i> View on GitHub
                </a>
                <a href="projects.php" class="btn-outline-custom" style="background: var(--primary-color); color: white; border-color: var(--primary-color);">
                    <i class="fas fa-arrow-left"></i> Back to Projects
                </a>
            </div>
        </div>
        
        <!-- Contact CTA -->
        <div class="text-center mt-5 pt-5 animate-on-scroll">
            <div class="contact-form" style="max-width: 700px; margin: 0 auto;">
                <h3>Interested in Similar Projects?</h3>
                <p class="section-subtitle">
                    I'd love to discuss how I can help bring your project ideas to life. Whether you need a web application, 
                    authentication system, or custom solution, let's talk!
                </p>
                <div class="hero-buttons" style="margin-top: 2rem;">
                    <a href="contact.php" class="btn-primary-custom">
                        <i class="fas fa-envelope"></i> Get In Touch
                    </a>
                    <a href="projects.php" class="btn-outline-custom" style="background: var(--bg-tertiary); color: var(--text-primary); border-color: var(--border-color);">
                        <i class="fas fa-th"></i> View All Projects
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
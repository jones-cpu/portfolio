<?php
// Determine current page
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Jones Mwamba - Computer Science Student & Developer Portfolio">
    <meta name="keywords" content="Jones Mwamba, Web Developer, Computer Science, PHP, JavaScript, Lusaka, Zambia">
    <meta name="author" content="Jones Mwamba">
    
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/logo.png">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Animation Library -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <style>
        #mainNav.navbar 
        {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            z-index: 99999 !important;
            opacity: 1 !important;
            visibility: visible !important;
            transform: translateY(0) !important;
            animation: none !important;
            display: flex !important;
        }
        html[data-theme="dark"] #mainNav.navbar 
        {
            background-color: rgba(15, 20, 25, 0.97) !important;
        }

        /* Light mode navbar background */
        html:not([data-theme="dark"]) #mainNav.navbar {
            background-color: rgba(255, 255, 255, 0.97) !important;
        }
        .logo-img 
        {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary-color, #2C5F7C);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: block;
        }

        .navbar-brand:hover .logo-img {
            transform: scale(1.08) rotate(-3deg);
            box-shadow: 0 4px 16px rgba(44, 95, 124, 0.35);
        }
        /* ---- Nav Icons ---- */
        .nav-link {
            display: flex !important;
            align-items: center;
            gap: 6px;
        }

        .nav-link .nav-icon {
            font-size: 0.85rem;
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .nav-link:hover .nav-icon,
        .nav-link.active .nav-icon {
            transform: translateY(-2px);
            color: #E67E22;
        }

        /* Mobile menu */
        @media (max-width: 991px) {
            .nav-link {
                padding: 0.6rem 1rem;
                border-radius: 8px;
            }
            .nav-link:hover {
                background: rgba(44, 95, 124, 0.08);
            }
            .nav-link .nav-icon {
                width: 20px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg" id="mainNav">
        <div class="container">

            <a class="navbar-brand" href="index.php" title="Jones Mwamba - Home">

                <?php if (file_exists('assets/images/logo.png')): ?>
                    <img src="assets/images/logo.png"
                         alt="Jones Mwamba Logo"
                         class="logo-img">
                <?php else: ?>
                    <span class="logo-text"></span>
                <?php endif; ?>

            </a>

            <!-- Mobile Hamburger -->
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav"
                    aria-controls="navbarNav"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Nav Links -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">

                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'index') ? 'active' : ''; ?>"
                           href="index.php">
                            <i class="fas fa-house nav-icon"></i>
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'about') ? 'active' : ''; ?>"
                           href="about.php">
                            <i class="fas fa-user nav-icon"></i>
                            About
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'skills') ? 'active' : ''; ?>"
                           href="skills.php">
                            <i class="fas fa-code nav-icon"></i>
                            Skills
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'projects') ? 'active' : ''; ?>"
                           href="projects.php">
                            <i class="fas fa-briefcase nav-icon"></i>
                            Projects
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'contact') ? 'active' : ''; ?>"
                           href="contact.php">
                            <i class="fas fa-envelope nav-icon"></i>
                            Contact
                        </a>
                    </li>

                    <!-- Dark Mode Toggle -->
                    <li class="nav-item ms-3">
                        <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">
                            <i class="fas fa-moon"></i>
                        </button>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
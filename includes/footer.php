<?php
/**
 * Footer - Jones Mwamba Portfolio
 */
?>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row gy-4">

            <!-- Col 1: About + Social -->
            <div class="col-lg-4 col-md-6">
                <h5 class="footer-heading">Jones Mwamba</h5>
                <p class="footer-text">
                    Computer Science student passionate about web development 
                    and teaching coding to beginners. Building innovative 
                    solutions and sharing knowledge.
                </p>
                <div class="social-links">
                    <a href="<?php echo GITHUB_URL; ?>" target="_blank" rel="noopener" aria-label="GitHub" title="GitHub">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="<?php echo LINKEDIN_URL; ?>" target="_blank" rel="noopener" aria-label="LinkedIn" title="LinkedIn">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="<?php echo FACEBOOK_URL; ?>" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="https://wa.me/<?php echo WHATSAPP; ?>" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="mailto:<?php echo EMAIL; ?>" aria-label="Email" title="Send Email">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>

            <!-- Col 3: Services -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">Services</h5>
                <ul class="footer-links">
                    <li><a href="projects.php"><i class="fas fa-chevron-right"></i> Web Development</a></li>
                    <li><a href="projects.php"><i class="fas fa-chevron-right"></i> PHP Applications</a></li>
                    <li><a href="about.php"><i class="fas fa-chevron-right"></i> Coding Tutoring</a></li>
                    <li><a href="contact.php"><i class="fas fa-chevron-right"></i> Consultation</a></li>
                </ul>
            </div>

            <!-- Col 4: Contact Info -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">Get In Touch</h5>
                <ul class="footer-contact">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo LOCATION; ?></span>
                    </li>
                    <li>
                        <i class="fas fa-phone"></i>
                        <a href="tel:<?php echo PHONE; ?>"><?php echo PHONE; ?></a>
                    </li>
                    <li>
                        <i class="fab fa-whatsapp"></i>
                        <a href="https://wa.me/<?php echo WHATSAPP; ?>" target="_blank" rel="noopener">WhatsApp Chat</a>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:<?php echo EMAIL; ?>"><?php echo EMAIL; ?></a>
                    </li>
                </ul>
            </div>

        </div><!-- end row -->

        <!-- Divider Line -->
        <hr class="footer-divider">

        <!-- Centered Copyright -->
        <p class="copyright">
            &copy; <?php echo date('Y'); ?> Jones Mwamba. All rights reserved.
        </p>

    </div>
</footer>

<!-- Scroll to Top Button -->
<button class="scroll-top" id="scrollTop" aria-label="Scroll to top">
    <i class="fas fa-arrow-up"></i>
</button>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="assets/js/main.js"></script>
</body>
</html>
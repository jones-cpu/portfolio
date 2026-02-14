<?php
require_once 'config.php';
$page_title = 'Contact Me';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="section" style="margin-top: 76px; padding-top: 100px;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Get In Touch</h2>
            <p class="section-subtitle">
                Have a project in mind or want to learn coding? I'd love to hear from you!
            </p>
        </div>
        
        <!-- Contact Info Cards -->
        <div class="contact-info-cards">
            <div class="contact-info-card animate-on-scroll">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h5>Email</h5>
                <p><a href="mailto:<?php echo EMAIL; ?>"><?php echo EMAIL; ?></a></p>
            </div>
            
            <div class="contact-info-card animate-on-scroll">
                <div class="contact-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h5>Phone / WhatsApp</h5>
                <p><a href="tel:<?php echo PHONE; ?>"><?php echo PHONE; ?></a></p>
            </div>
            
            <div class="contact-info-card animate-on-scroll">
                <div class="contact-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h5>Location</h5>
                <p><?php echo LOCATION; ?></p>
            </div>
            
            <div class="contact-info-card animate-on-scroll">
                <div class="contact-icon">
                    <i class="fab fa-github"></i>
                </div>
                <h5>GitHub</h5>
                <p><a href="<?php echo GITHUB_URL; ?>" target="_blank" rel="noopener">jones-cpu</a></p>
            </div>
        </div>
        
        <!-- Contact Form and Social Links -->
        <div class="row g-4 mt-4">
            <div class="col-lg-8 animate-on-scroll">
                <div class="contact-form">
                    <h3><i class="fas fa-paper-plane"></i> Send Me a Message</h3>
                    <p>Fill out the form below and I'll get back to you as soon as possible.</p>
                    
                    <form id="contactForm" method="POST" novalidate>
                        <?php echo csrf_field(); ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="form-label">Full Name </label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Full Name" required>
                                    <div class="invalid-feedback">Please enter your name.</div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email" class="form-label">Email Address </label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="subject" class="form-label">Subject </label>
                            <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" required>
                            <div class="invalid-feedback">Please enter a subject.</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="message" class="form-label">Message </label>
                            <textarea class="form-control" id="message" name="message" rows="6" placeholder="Enter your Message here..." required></textarea>
                            <div class="invalid-feedback">Please enter your message.</div>
                        </div>
                        
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Social Links -->
                <div class="contact-form animate-on-scroll">
                    <h3><i class="fas fa-share-alt"></i> Connect With Me</h3>
                    <p>Find me on social media and professional networks.</p>
                    
                    <ul class="info-list" style="margin-top: 1.5rem;">
                        <li>
                            <i class="fab fa-linkedin" style="color: #0077B5;"></i>
                            <a href="<?php echo LINKEDIN_URL; ?>" target="_blank" rel="noopener">LinkedIn Profile</a>
                        </li>
                        <li>
                            <i class="fab fa-github" style="color: #333;"></i>
                            <a href="<?php echo GITHUB_URL; ?>" target="_blank" rel="noopener">GitHub - jones-cpu</a>
                        </li>
                        <li>
                            <i class="fab fa-facebook" style="color: #1877F2;"></i>
                            <a href="<?php echo FACEBOOK_URL; ?>" target="_blank" rel="noopener">Facebook Profile</a>
                        </li>
                        <li>
                            <i class="fab fa-whatsapp" style="color: #25D366;"></i>
                            <a href="https://wa.me/<?php echo WHATSAPP; ?>" target="_blank" rel="noopener">WhatsApp Chat</a>
                        </li>
                        <li>
                            <i class="fas fa-envelope" style="color: var(--accent-color);"></i>
                            <a href="mailto:<?php echo EMAIL; ?>">Email Me</a>
                        </li>
                    </ul>
                </div>
                
                <!-- Availability -->
                <div class="contact-form animate-on-scroll mt-4">
                    <h3><i class="fas fa-clock"></i> Availability</h3>
                    <p>I typically respond to messages within 24 hours.</p>
                    
                    <div class="info-list" style="margin-top: 1.5rem;">
                        <p style="margin: 0; color: var(--text-secondary);">
                            <strong style="color: var(--text-primary);">Available for:</strong><br>
                            • Freelance projects<br>
                            • Coding tutoring<br>
                            • Collaborations<br>
                            • Technical consultations
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Google Map -->
        <div class="map-container animate-on-scroll">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d246158.47896320598!2d28.154824349999998!3d-15.4166707!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1940f4a2a0b5b3c1%3A0x5a3a6b3e3b3a3b3a!2sLusaka%2C%20Zambia!5e0!3m2!1sen!2s!4v1234567890123!5m2!1sen!2s" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                title="Lusaka, Zambia Location">
            </iframe>
        </div>
        
        <!-- FAQ Section -->
        <div class="faq-section animate-on-scroll">
            <div class="section-header">
                <h3 class="section-title">Frequently Asked Questions</h3>
                <p class="section-subtitle">
                    Quick answers to common questions about my services and projects
                </p>
            </div>
            
            <div class="accordion" id="faqAccordion">
                <?php
                // FAQ data
                $faqs = [
                    [
                        'question' => 'What services do you offer?',
                        'answer' => 'I offer web development services including custom website design and development, PHP application development, MySQL database design, responsive frontend development with HTML/CSS/JavaScript, and website maintenance. I also provide coding tutoring for beginners who want to learn programming, HTML, CSS, JavaScript, PHP, or MySQL.'
                    ],
                    [
                        'question' => 'What is your typical project timeline?',
                        'answer' => 'Project timelines vary depending on complexity and requirements. A simple portfolio website typically takes 1-2 weeks, while more complex applications like student management systems may take 3-4 weeks. I always provide a detailed timeline estimate after understanding your specific requirements and will keep you updated throughout the development process.'
                    ],
                    [
                        'question' => 'Do you provide website maintenance and support?',
                        'answer' => 'Yes! I offer ongoing maintenance and support services for websites I develop. This includes bug fixes, content updates, security patches, and feature enhancements. I believe in building long-term relationships with my clients and am committed to ensuring your website continues to perform optimally.'
                    ],
                    [
                        'question' => 'Can you help me learn to code?',
                        'answer' => 'Absolutely! I\'m passionate about teaching coding to beginners. I offer personalized one-on-one tutoring sessions covering HTML, CSS, JavaScript, PHP, MySQL, and basic programming concepts. I tailor my teaching approach to your learning style and pace, making complex concepts easy to understand with practical, hands-on examples.'
                    ],
                ];
                
                foreach ($faqs as $index => $faq):
                ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button <?php echo $index === 0 ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?php echo $index; ?>">
                            <?php echo $faq['question']; ?>
                        </button>
                    </h2>
                    <div id="faq<?php echo $index; ?>" class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <?php echo $faq['answer']; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Final CTA -->
        <div class="text-center mt-5 pt-5 animate-on-scroll">
            <h3>Ready to Start Your Project?</h3>
            <p class="section-subtitle">
                Let's turn your ideas into reality. I'm here to help you succeed!
            </p>
            <a href="mailto:<?php echo EMAIL; ?>" class="btn-primary-custom" style="margin-top: 1.5rem;">
                <i class="fas fa-envelope"></i> Email Me Now
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
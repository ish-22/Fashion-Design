<!-- ========================== FOOTER ========================== -->
<footer id="site-footer" role="contentinfo">
    <div class="footer-top">
        <div class="container">
            <div class="footer-grid">
                <!-- Brand Column -->
                <div class="footer-brand">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" style="margin-bottom:1.2rem; display:inline-flex;">
                        <div class="logo-icon">E</div>
                        <div class="logo-text">
                            <span class="logo-name" style="color:white;">Elegance</span>
                            <span class="logo-tagline">Ladies Fashion</span>
                        </div>
                    </a>
                    <p>Your premier destination for exclusive ladies fashion in Sri Lanka. We bring you the finest collections in casual, party, office wear and accessories — because every woman deserves to look extraordinary.</p>
                    <div class="footer-social" aria-label="Social media links">
                        <a href="#" class="social-link" aria-label="Facebook" title="Follow us on Facebook">📘</a>
                        <a href="#" class="social-link" aria-label="Instagram" title="Follow us on Instagram">📸</a>
                        <a href="#" class="social-link" aria-label="Twitter" title="Follow us on Twitter">🐦</a>
                        <a href="#" class="social-link" aria-label="Pinterest" title="Follow us on Pinterest">📌</a>
                        <a href="#" class="social-link" aria-label="YouTube" title="Subscribe on YouTube">▶️</a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <nav class="footer-links" aria-label="Footer quick links">
                        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                        <?php
                        $footer_pages = array(
                            'about-us'   => 'About Us',
                            'services'   => 'Services',
                            'contact-us' => 'Contact Us',
                        );
                        foreach ($footer_pages as $slug => $label) {
                            $page = get_page_by_path($slug);
                            if ($page) {
                                echo '<a href="' . esc_url(get_permalink($page->ID)) . '">' . esc_html($label) . '</a>';
                            }
                        }
                        ?>
                    </nav>
                </div>

                <!-- Collections -->
                <div class="footer-col">
                    <h4>Collections</h4>
                    <nav class="footer-links" aria-label="Fashion collections links">
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('services'))); ?>">Casual Wear</a>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('services'))); ?>">Party Wear</a>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('services'))); ?>">Office Wear</a>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('services'))); ?>">Accessories</a>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('services'))); ?>">New Arrivals</a>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('services'))); ?>">Seasonal Sale</a>
                    </nav>
                </div>

                <!-- Contact -->
                <div class="footer-col">
                    <h4>Contact Us</h4>
                    <div class="footer-contact-info">
                        <div class="contact-item">
                            <span class="contact-item-icon">📍</span>
                            <div class="contact-item-text">
                                <strong>Address</strong>
                                125, Galle Road, Colombo 03, Sri Lanka
                            </div>
                        </div>
                        <div class="contact-item">
                            <span class="contact-item-icon">📞</span>
                            <div class="contact-item-text">
                                <strong>Phone</strong>
                                +94 11 234 5678
                            </div>
                        </div>
                        <div class="contact-item">
                            <span class="contact-item-icon">✉️</span>
                            <div class="contact-item-text">
                                <strong>Email</strong>
                                info@eleganceladiesfashion.local
                            </div>
                        </div>
                        <div class="contact-item">
                            <span class="contact-item-icon">🕐</span>
                            <div class="contact-item-text">
                                <strong>Hours</strong>
                                Mon–Sat: 9:00 AM – 6:00 PM<br>
                                Sunday: Closed
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr class="footer-divider">

    <div class="container">
        <div class="footer-bottom">
            <p class="footer-copyright">
                &copy; <?php echo date('Y'); ?> <strong>Elegance Ladies Fashion</strong>. All Rights Reserved. 
                Crafted with ❤️ in Sri Lanka.
            </p>
            <nav class="footer-bottom-links" aria-label="Legal links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Sitemap</a>
            </nav>
        </div>
    </div>
</footer>
<!-- ========================== END FOOTER ========================== -->

<?php wp_footer(); ?>
</body>
</html>

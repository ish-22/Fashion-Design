<?php
/**
 * Template Name: Contact Us Page
 */
get_header();
$contact_success = isset($_GET['contact']) && $_GET['contact'] === 'success';
?>

<main id="main-content" role="main">

<!-- Page Banner -->
<section class="page-banner" aria-label="Contact Us Page Banner">
    <div class="container">
        <div class="page-banner-content">
            <span class="section-label" style="margin-bottom:0.5rem;">We'd Love to Hear From You</span>
            <h1>Contact Us</h1>
            <div class="breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo home_url('/'); ?>">Home</a>
                <span class="breadcrumb-separator" aria-hidden="true">›</span>
                <span aria-current="page">Contact Us</span>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section section-padding" id="contact-info-form">
    <div class="container">
        <div class="contact-grid">
            
            <!-- Contact Information -->
            <div>
                <div class="contact-info-card">
                    <h3>Get In Touch</h3>
                    <p>Visit our boutique or reach out through any of the channels below. Our friendly team is always happy to help you with your fashion needs.</p>
                    
                    <div class="contact-detail-items">
                        <div class="contact-detail-item">
                            <div class="contact-detail-icon" aria-hidden="true">📍</div>
                            <div class="contact-detail-text">
                                <strong>Our Location</strong>
                                <span>125, Galle Road, Colombo 03,<br>Sri Lanka</span>
                            </div>
                        </div>
                        <div class="contact-detail-item">
                            <div class="contact-detail-icon" aria-hidden="true">📞</div>
                            <div class="contact-detail-text">
                                <strong>Phone Number</strong>
                                <a href="tel:+94112345678">+94 11 234 5678</a>
                            </div>
                        </div>
                        <div class="contact-detail-item">
                            <div class="contact-detail-icon" aria-hidden="true">✉️</div>
                            <div class="contact-detail-text">
                                <strong>Email Address</strong>
                                <a href="mailto:info@eleganceladiesfashion.local">info@eleganceladiesfashion.local</a>
                            </div>
                        </div>
                        <div class="contact-detail-item">
                            <div class="contact-detail-icon" aria-hidden="true">📱</div>
                            <div class="contact-detail-text">
                                <strong>WhatsApp</strong>
                                <a href="tel:+94771234567">+94 77 123 4567</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Business Hours -->
                    <div class="hours-table">
                        <h4>🕐 Business Hours</h4>
                        <div class="hours-row">
                            <span class="day">Monday – Friday</span>
                            <span class="time">9:00 AM – 6:00 PM</span>
                        </div>
                        <div class="hours-row">
                            <span class="day">Saturday</span>
                            <span class="time">9:00 AM – 4:00 PM</span>
                        </div>
                        <div class="hours-row">
                            <span class="day">Sunday</span>
                            <span class="closed">Closed</span>
                        </div>
                        <div class="hours-row">
                            <span class="day">Public Holidays</span>
                            <span class="closed">Closed</span>
                        </div>
                    </div>
                    
                    <!-- Social Media -->
                    <div class="social-connect">
                        <h4>Follow Us</h4>
                        <div class="social-icons" aria-label="Social media links">
                            <a href="#" class="social-icon-btn" aria-label="Follow on Facebook" title="Facebook">📘</a>
                            <a href="#" class="social-icon-btn" aria-label="Follow on Instagram" title="Instagram">📸</a>
                            <a href="#" class="social-icon-btn" aria-label="Follow on Twitter" title="Twitter">🐦</a>
                            <a href="#" class="social-icon-btn" aria-label="Follow on Pinterest" title="Pinterest">📌</a>
                            <a href="#" class="social-icon-btn" aria-label="Subscribe on YouTube" title="YouTube">▶️</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div>
                <div class="contact-form-card">
                    <h3>Send Us a Message</h3>
                    <p>Fill in the form below and one of our fashion consultants will get back to you within 24 hours.</p>
                    
                    <?php if ($contact_success): ?>
                    <div style="background:#d4edda; border:1px solid #c3e6cb; color:#155724; padding:16px 20px; border-radius:var(--radius-md); font-size:0.9rem; margin-bottom:20px; display:flex; align-items:center; gap:10px;" role="alert">
                        ✅ <strong>Thank you!</strong> Your message has been sent successfully. We'll get back to you within 24 hours.
                    </div>
                    <?php endif; ?>
                    
                    <form id="contact-form" method="POST" action="" novalidate>
                        <?php wp_nonce_field('elegance_contact', 'elegance_contact_nonce'); ?>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact_name">Full Name <span style="color:var(--color-primary)">*</span></label>
                                <input type="text" 
                                       id="contact_name" 
                                       name="contact_name" 
                                       placeholder="e.g. Priya Seneviratne" 
                                       required 
                                       autocomplete="name">
                            </div>
                            <div class="form-group">
                                <label for="contact_email">Email Address <span style="color:var(--color-primary)">*</span></label>
                                <input type="email" 
                                       id="contact_email" 
                                       name="contact_email" 
                                       placeholder="e.g. priya@example.com" 
                                       required 
                                       autocomplete="email">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact_phone">Phone Number</label>
                                <input type="tel" 
                                       id="contact_phone" 
                                       name="contact_phone" 
                                       placeholder="+94 71 234 5678" 
                                       autocomplete="tel">
                            </div>
                            <div class="form-group">
                                <label for="contact_subject">Subject <span style="color:var(--color-primary)">*</span></label>
                                <select id="contact_subject" name="contact_subject" required>
                                    <option value="">Select a subject...</option>
                                    <option value="Fashion Inquiry">Fashion Inquiry</option>
                                    <option value="Style Consultation">Style Consultation Booking</option>
                                    <option value="Casual Wear">Casual Wear</option>
                                    <option value="Party Wear">Party Wear</option>
                                    <option value="Office Wear">Office Wear</option>
                                    <option value="Accessories">Accessories</option>
                                    <option value="New Arrivals">New Arrivals</option>
                                    <option value="General Enquiry">General Enquiry</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="contact_message">Your Message <span style="color:var(--color-primary)">*</span></label>
                            <textarea id="contact_message" 
                                      name="contact_message" 
                                      placeholder="Tell us how we can help you today... (minimum 20 characters)" 
                                      required 
                                      minlength="20"
                                      rows="6"></textarea>
                        </div>
                        
                        <div class="form-group" style="display:flex; align-items:center; gap:10px; margin-bottom:24px;">
                            <input type="checkbox" id="contact_agree" name="contact_agree" required style="width:auto; accent-color:var(--color-primary);">
                            <label for="contact_agree" style="font-size:0.85rem; font-weight:400; color:var(--color-text-light); margin:0;">
                                I agree to the <a href="#" style="color:var(--color-primary);">Privacy Policy</a> and consent to being contacted.
                            </label>
                        </div>
                        
                        <button type="submit" class="form-submit-btn" id="submit-contact-form">
                            📨 Send Message
                        </button>
                        
                        <p style="font-size:0.8rem; color:var(--color-text-light); text-align:center; margin-top:16px;">
                            🔒 Your information is safe with us. We respect your privacy.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Map Section -->
<section class="map-section section-padding" id="location-map">
    <div class="container">
        <span class="section-label">Find Us</span>
        <h2 class="section-title">Our Location in Colombo</h2>
        <p class="section-subtitle">
            We are conveniently located on Galle Road in the heart of Colombo 03, Sri Lanka.<br>
            Easy parking available. Accessible by public transport.
        </p>
        
        <div class="map-container" role="region" aria-label="Google Map showing Elegance Ladies Fashion location in Colombo">
            <!-- 
                Google Map embedded using OpenStreetMap iframe (works without API key).
                Location: Colombo 03, Galle Road, Sri Lanka
                To use Google Maps instead, replace with:
                <iframe src="https://www.google.com/maps/embed?pb=YOUR_EMBED_URL" ...></iframe>
                Note: Google Maps embed may need an API key for production use.
            -->
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.0693835698744!2d79.84694371534027!3d6.912491895003494!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2597fd2b0c12f%3A0x7f2adc3efdb8f3c3!2sGalle%20Rd%2C%20Colombo%2003%2C%20Sri%20Lanka!5e0!3m2!1sen!2slk!4v1678000000000!5m2!1sen!2slk"
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                title="Elegance Ladies Fashion location on Google Maps - Galle Road, Colombo 03, Sri Lanka">
            </iframe>
        </div>
        
        <div style="display:flex; gap:28px; justify-content:center; flex-wrap:wrap; margin-top:2.5rem;">
            <div style="display:flex; align-items:center; gap:10px; background:white; padding:16px 24px; border-radius:var(--radius-md); box-shadow:var(--shadow-sm); border:1px solid var(--color-border);">
                <span style="font-size:1.3rem;" aria-hidden="true">📍</span>
                <div>
                    <strong style="display:block; font-size:0.82rem; color:var(--color-dark); text-transform:uppercase; letter-spacing:0.5px;">Address</strong>
                    <span style="font-size:0.9rem; color:var(--color-text-light);">125, Galle Road, Colombo 03</span>
                </div>
            </div>
            <div style="display:flex; align-items:center; gap:10px; background:white; padding:16px 24px; border-radius:var(--radius-md); box-shadow:var(--shadow-sm); border:1px solid var(--color-border);">
                <span style="font-size:1.3rem;" aria-hidden="true">🚌</span>
                <div>
                    <strong style="display:block; font-size:0.82rem; color:var(--color-dark); text-transform:uppercase; letter-spacing:0.5px;">Public Transport</strong>
                    <span style="font-size:0.9rem; color:var(--color-text-light);">Bus Routes 100, 101, 138</span>
                </div>
            </div>
            <div style="display:flex; align-items:center; gap:10px; background:white; padding:16px 24px; border-radius:var(--radius-md); box-shadow:var(--shadow-sm); border:1px solid var(--color-border);">
                <span style="font-size:1.3rem;" aria-hidden="true">🚗</span>
                <div>
                    <strong style="display:block; font-size:0.82rem; color:var(--color-dark); text-transform:uppercase; letter-spacing:0.5px;">Parking</strong>
                    <span style="font-size:0.9rem; color:var(--color-text-light);">Free parking available on premises</span>
                </div>
            </div>
        </div>
    </div>
</section>

</main>

<?php get_footer(); ?>

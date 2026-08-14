<?php
/**
 * Homepage Template - front-page.php
 * Template Name: Home Page
 */

// Online image URLs (Unsplash - free to use)
define('IMG_HERO',    'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=600&q=80');
define('IMG_WHY',     'https://images.unsplash.com/photo-1487222477894-8943e31ef7b2?w=600&q=80');
define('IMG_CAT1',    'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400&q=80');
define('IMG_CAT2',    'https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=400&q=80');
define('IMG_CAT3',    'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=400&q=80');
define('IMG_CAT4',    'https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=400&q=80');

get_header();
?>

<main id="main-content" role="main">

<!-- ========================== HERO SECTION ========================== -->
<section class="hero-section" id="hero" aria-label="Hero Section">
    <div class="hero-bg-overlay"></div>
    <div class="hero-shapes">
        <div class="hero-circle hero-circle-1"></div>
        <div class="hero-circle hero-circle-2"></div>
        <div class="hero-circle hero-circle-3"></div>
    </div>

    <div class="hero-container">
        <div class="hero-content">
            <div class="hero-badge">✨ New Collection 2026</div>
            <h1 class="hero-title">
                Discover Your<br>
                <span class="highlight">Elegant Style</span><br>
                With Confidence
            </h1>
            <p class="hero-description">
                Elevate your wardrobe with Sri Lanka's premier ladies fashion destination. 
                From exquisite casual wear to stunning party collections — crafted for the modern woman.
            </p>
            <div class="hero-actions">
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('services'))); ?>" 
                   class="btn btn-primary" id="hero-explore-btn">
                    🛍️ Explore Collections
                </a>
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('about-us'))); ?>" 
                   class="btn btn-outline" style="color:rgba(255,255,255,0.85); border-color:rgba(255,255,255,0.3);" id="hero-about-btn">
                    ✦ Our Story
                </a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="stat-number">10+</div>
                    <div class="stat-label">Years of Excellence</div>
                </div>
                <div class="hero-stat">
                    <div class="stat-number">5K+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
                <div class="hero-stat">
                    <div class="stat-number">200+</div>
                    <div class="stat-label">Fashion Styles</div>
                </div>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-image-frame">
                <img src="<?php echo IMG_HERO; ?>" 
                     alt="Elegance Ladies Fashion - Premium Fashion Collections" 
                     class="hero-image-main"
                     width="420" height="520"
                     crossorigin="anonymous">
                <div class="hero-card-floating hero-card-1">
                    <div class="card-icon">👗</div>
                    <div class="card-text">
                        <strong>New Arrivals</strong>
                        <span>2026 Collection is Live!</span>
                    </div>
                </div>
                <div class="hero-card-floating hero-card-2">
                    <div class="rating-stars">★★★★★</div>
                    <div class="rating-text">4.9/5 Rating</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================== MARQUEE STRIP ========================== -->
<div class="marquee-strip" aria-hidden="true">
    <div class="marquee-track">
        <?php
        $items = ['New Collection 2026', 'Casual Wear', 'Party Wear', 'Office Wear', 'Accessories', 'Free Consultation', 'Premium Quality', 'Trendy Designs', 'Custom Styling'];
        $all_items = array_merge($items, $items);
        foreach ($all_items as $item):
        ?>
            <span class="marquee-item">
                <span class="marquee-dot"></span>
                <?php echo esc_html($item); ?>
            </span>
        <?php endforeach; ?>
    </div>
</div>

<!-- ========================== FEATURED SERVICES ========================== -->
<section class="services-section section-padding" id="featured-services" aria-label="Featured Services">
    <div class="container">
        <span class="section-label">What We Offer</span>
        <h2 class="section-title">Our Fashion Services</h2>
        <p class="section-subtitle">From everyday casual wear to special occasion outfits — we have everything to make you shine.</p>
        
        <div class="services-grid">
            <?php
            $services = array(
                array('icon' => '👗', 'title' => 'Casual Wear', 'desc' => 'Comfortable yet stylish everyday outfits designed for the modern woman who values both fashion and practicality.'),
                array('icon' => '✨', 'title' => 'Party Wear', 'desc' => 'Dazzle at every event with our stunning collection of evening gowns, cocktail dresses, and special occasion wear.'),
                array('icon' => '💼', 'title' => 'Office Wear', 'desc' => 'Professional and polished office attire that ensures you look confident and stylish in every business setting.'),
                array('icon' => '💎', 'title' => 'Accessories', 'desc' => 'Complete your look with our curated collection of bags, jewellery, scarves, and fashion accessories.'),
                array('icon' => '🎨', 'title' => 'Custom Styling', 'desc' => 'Personal styling consultations to help you discover your unique fashion identity and build the perfect wardrobe.'),
                array('icon' => '🌸', 'title' => 'Seasonal Collections', 'desc' => 'Stay on trend with our regularly updated seasonal collections featuring the latest global fashion trends.'),
            );
            foreach ($services as $service):
            ?>
            <div class="service-card">
                <div class="service-icon" aria-hidden="true"><?php echo $service['icon']; ?></div>
                <h3><?php echo esc_html($service['title']); ?></h3>
                <p><?php echo esc_html($service['desc']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align:center; margin-top:3rem;">
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('services'))); ?>" 
               class="btn btn-outline" id="view-all-services-btn">
                View All Services &rarr;
            </a>
        </div>
    </div>
</section>

<!-- ========================== FASHION CATEGORIES ========================== -->
<section class="categories-section section-padding" id="collections" aria-label="Fashion Collections">
    <div class="container">
        <span class="section-label">Browse Our Collections</span>
        <h2 class="section-title">Shop by Category</h2>
        <p class="section-subtitle">Explore our carefully curated fashion categories designed for every occasion in your life.</p>
        
        <div class="categories-grid">
            <?php
            $categories = array(
                array('img' => IMG_CAT1, 'label' => 'Collection', 'name' => 'Casual Wear',  'count' => '45+ Styles'),
                array('img' => IMG_CAT2, 'label' => 'Collection', 'name' => 'Party Wear',   'count' => '38+ Styles'),
                array('img' => IMG_CAT3, 'label' => 'Collection', 'name' => 'Office Wear',  'count' => '52+ Styles'),
                array('img' => IMG_CAT4, 'label' => 'Collection', 'name' => 'Accessories',  'count' => '80+ Items'),
            );
            foreach ($categories as $cat):
            ?>
            <div class="category-card">
                <img src="<?php echo esc_url($cat['img']); ?>" 
                     alt="<?php echo esc_attr($cat['name']); ?> Collection at Elegance Ladies Fashion"
                     loading="lazy">
                <div class="category-overlay">
                    <span class="category-label"><?php echo esc_html($cat['label']); ?></span>
                    <h3 class="category-name"><?php echo esc_html($cat['name']); ?></h3>
                    <span class="category-count"><?php echo esc_html($cat['count']); ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ========================== WHY CHOOSE US ========================== -->
<section class="why-us-section section-padding" id="why-choose-us" aria-label="Why Choose Elegance Fashion">
    <div class="container">
        <div class="why-us-grid">
            <div class="why-us-visual">
                <img src="<?php echo IMG_WHY; ?>" 
                     alt="Elegant fashion model showcasing Elegance Ladies Fashion collection"
                     class="why-us-image-main"
                     loading="lazy">
                <div class="why-us-badge">
                    <div class="badge-number">10+</div>
                    <div class="badge-text">Years of Fashion Excellence</div>
                </div>
            </div>
            <div class="why-us-content">
                <span class="section-label">Why Choose Us</span>
                <h2 class="section-title" style="text-align:left; margin-bottom:0.75rem;">Sri Lanka's Most Trusted Ladies Fashion Brand</h2>
                <p style="color:var(--color-text-light); margin-bottom:1rem; line-height:1.8;">
                    At Elegance Ladies Fashion, we believe every woman deserves to look and feel extraordinary. 
                    With over a decade of fashion expertise, we curate the finest collections tailored specifically 
                    for Sri Lankan women — combining international trends with local sensibilities.
                </p>
                <div class="features-list">
                    <?php
                    $features = array(
                        array('icon' => '👑', 'title' => 'Premium Quality Guaranteed', 'desc' => 'Every piece in our collection is carefully selected for quality, comfort, and style.'),
                        array('icon' => '🎯', 'title' => 'Expert Personal Styling', 'desc' => 'Our in-house stylists help you find the perfect outfit for every occasion.'),
                        array('icon' => '🔄', 'title' => 'Easy Exchange Policy', 'desc' => 'Shop with confidence knowing we offer hassle-free exchanges on all purchases.'),
                        array('icon' => '🌟', 'title' => 'Exclusive Designs', 'desc' => "Unique and exclusive designs you won't find anywhere else in Sri Lanka."),
                    );
                    foreach ($features as $feature):
                    ?>
                    <div class="feature-item">
                        <div class="feature-icon" aria-hidden="true"><?php echo $feature['icon']; ?></div>
                        <div class="feature-text">
                            <h4><?php echo esc_html($feature['title']); ?></h4>
                            <p><?php echo esc_html($feature['desc']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('about-us'))); ?>" 
                   class="btn btn-primary" id="learn-more-about-btn">
                    Learn More About Us &rarr;
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ========================== TESTIMONIALS ========================== -->
<section class="testimonials-section section-padding" id="testimonials" aria-label="Customer Testimonials">
    <div class="container">
        <span class="section-label">Happy Customers</span>
        <h2 class="section-title">What Our Customers Say</h2>
        <p class="section-subtitle">Join thousands of satisfied customers who trust Elegance Ladies Fashion for their fashion needs.</p>
        
        <div class="testimonials-grid">
            <?php
            $testimonials = array(
                array('stars' => '★★★★★', 'text' => 'Elegance Ladies Fashion completely transformed my wardrobe! The quality is exceptional and the styling advice I received was incredibly helpful. Highly recommend to every woman in Sri Lanka!', 'initial' => 'P', 'name' => 'Priya Seneviratne', 'location' => 'Colombo'),
                array('stars' => '★★★★★', 'text' => 'I found the most beautiful office wear collection here. The clothes are professional, elegant, and perfectly suited for the Sri Lankan climate. I receive compliments every single day!', 'initial' => 'A', 'name' => 'Amara Jayawardena', 'location' => 'Kandy'),
                array('stars' => '★★★★★', 'text' => 'The party wear selection is absolutely stunning! I wore one of their gowns to a wedding and felt like a queen. The personal styling session was worth every minute. Will definitely return!', 'initial' => 'N', 'name' => 'Nadia Fernando', 'location' => 'Galle'),
            );
            foreach ($testimonials as $t):
            ?>
            <div class="testimonial-card">
                <div class="testimonial-stars" aria-label="5 out of 5 stars"><?php echo $t['stars']; ?></div>
                <p class="testimonial-text">"<?php echo esc_html($t['text']); ?>"</p>
                <div class="testimonial-author">
                    <div class="author-avatar" aria-hidden="true"><?php echo $t['initial']; ?></div>
                    <div class="author-info">
                        <strong><?php echo esc_html($t['name']); ?></strong>
                        <span><?php echo esc_html($t['location']); ?>, Sri Lanka</span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ========================== CTA SECTION ========================== -->
<section class="cta-section section-padding" id="cta" aria-label="Call to Action">
    <div class="container">
        <div class="cta-content">
            <span class="section-label" style="color:rgba(255,255,255,0.6);">Ready to Shop?</span>
            <h2>Discover Your Perfect Style Today</h2>
            <p>Visit our boutique in Colombo or get in touch for a personalized styling consultation. Your dream wardrobe is just one step away.</p>
            <div style="display:flex; gap:20px; justify-content:center; flex-wrap:wrap;">
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact-us'))); ?>" 
                   class="btn btn-primary" id="cta-contact-btn">
                    📞 Contact Us Now
                </a>
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('services'))); ?>" 
                   class="btn btn-white" id="cta-services-btn">
                    👗 View Collections
                </a>
            </div>
        </div>
    </div>
</section>

</main>

<?php get_footer(); ?>

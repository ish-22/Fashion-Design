<?php
/**
 * Template Name: Services Page
 */

// Online image URLs for services
$service_images = array(
    'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=500&q=80',  // Fashion collections
    'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=500&q=80', // Casual wear
    'https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=500&q=80', // Party wear
    'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=500&q=80', // Office wear
    'https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=500&q=80', // Accessories
    'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=500&q=80', // Consultation
    'https://images.unsplash.com/photo-1487222477894-8943e31ef7b2?w=500&q=80', // Styling
    'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=500&q=80', // Seasonal
);

get_header();
?>

<main id="main-content" role="main">

<!-- Page Banner -->
<section class="page-banner" aria-label="Services Page Banner">
    <div class="container">
        <div class="page-banner-content">
            <span class="section-label" style="margin-bottom:0.5rem;">What We Offer</span>
            <h1>Our Fashion Services</h1>
            <div class="breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo home_url('/'); ?>">Home</a>
                <span class="breadcrumb-separator" aria-hidden="true">&rsaquo;</span>
                <span aria-current="page">Services</span>
            </div>
        </div>
    </div>
</section>

<!-- Services Intro -->
<section class="services-intro section-padding" id="services-intro">
    <div class="container" style="text-align:center; max-width:750px;">
        <span class="section-label">Complete Fashion Solutions</span>
        <h2 class="section-title">Everything for the Modern Woman</h2>
        <p class="section-subtitle">At Elegance Ladies Fashion, we offer a comprehensive range of fashion services tailored to meet every aspect of your style journey — from building your everyday wardrobe to preparing for life's most special moments.</p>
    </div>
</section>

<!-- Services Grid -->
<section class="services-page-section" id="all-services" style="padding-bottom:90px;">
    <div class="container">
        <div class="services-page-grid">
            <?php
            $services = array(
                array(
                    'icon'  => '💃',
                    'title' => 'Ladies Fashion Collections',
                    'desc'  => 'Explore our flagship fashion collections featuring the latest international and local trends. We carefully source and curate every piece to ensure it meets our high standards of quality, fit, and style. Our collections are updated every season to keep you ahead of the fashion curve.',
                    'tag'   => '🌟 Bestseller'
                ),
                array(
                    'icon'  => '☀️',
                    'title' => 'Casual Wear',
                    'desc'  => 'Discover our extensive casual wear range featuring comfortable yet stylish tops, trousers, dresses, skirts, and jumpsuits. Perfect for everyday wear, weekend outings, and casual social events. Our casual collection combines comfort with contemporary style for the busy modern woman.',
                    'tag'   => '💝 Most Popular'
                ),
                array(
                    'icon'  => '✨',
                    'title' => 'Party Wear',
                    'desc'  => 'Shine at every celebration with our show-stopping party wear collection. From elegant evening gowns to chic cocktail dresses, sequined mini dresses to sophisticated formal wear — we have the perfect outfit for every special occasion, party, wedding, and gala event.',
                    'tag'   => '🎉 Premium'
                ),
                array(
                    'icon'  => '💼',
                    'title' => 'Office Wear',
                    'desc'  => 'Command the boardroom with our professional office wear collection. Sophisticated blazers, tailored trousers, elegant blouses, smart pencil skirts, and complete workwear sets that combine professionalism with modern style. Look polished and confident in every business setting.',
                    'tag'   => '👔 Professional'
                ),
                array(
                    'icon'  => '💎',
                    'title' => 'Accessories',
                    'desc'  => 'Complete your perfect look with our stunning accessories collection. Beautiful handbags, stylish clutches, elegant jewellery sets, fashionable scarves, trendy belts, sunglasses, and much more. The perfect finishing touch to elevate any outfit from ordinary to extraordinary.',
                    'tag'   => '✨ New Arrivals'
                ),
                array(
                    'icon'  => '🎨',
                    'title' => 'Custom Fashion Consultation',
                    'desc'  => 'Book a one-on-one personal fashion consultation with our expert stylists. We assess your body type, lifestyle, colour palette, and personal preferences to create a tailored style roadmap. Whether you need a complete wardrobe overhaul or styling for a specific event, we are here to guide you.',
                    'tag'   => '🌸 Book Now'
                ),
                array(
                    'icon'  => '💅',
                    'title' => 'Styling Assistance',
                    'desc'  => 'Receive personalised in-store styling assistance from our trained fashion consultants. Mix and match outfits, discover new combinations from your existing wardrobe, and get expert advice on colours, patterns, and silhouettes that best flatter your unique figure and personal style.',
                    'tag'   => '👑 Expert Service'
                ),
                array(
                    'icon'  => '🌸',
                    'title' => 'Seasonal Collections',
                    'desc'  => 'Stay ahead of the trends with our exclusive seasonal collections launched each quarter. Our seasonal drops feature hand-picked fashion items inspired by global runway trends, adapted for the Sri Lankan climate and lifestyle. Limited edition pieces make these collections especially sought-after.',
                    'tag'   => '🔥 Trending'
                ),
            );
            foreach ($services as $i => $s):
            ?>
            <div class="service-page-card">
                <div style="overflow:hidden; height:220px;">
                    <img src="<?php echo esc_url($service_images[$i]); ?>" 
                         alt="<?php echo esc_attr($s['title']); ?> at Elegance Ladies Fashion"
                         class="service-card-image"
                         loading="lazy"
                         style="width:100%; height:100%; object-fit:cover;">
                </div>
                <div class="service-card-body">
                    <div class="service-card-icon" aria-hidden="true"><?php echo $s['icon']; ?></div>
                    <h3><?php echo esc_html($s['title']); ?></h3>
                    <p><?php echo esc_html($s['desc']); ?></p>
                    <span class="service-tag"><?php echo $s['tag']; ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Our Process -->
<section class="process-section section-padding bg-light" id="our-process">
    <div class="container">
        <span class="section-label">How It Works</span>
        <h2 class="section-title">Your Fashion Journey With Us</h2>
        <p class="section-subtitle">Getting your perfect fashion from Elegance is easy, enjoyable, and completely personalised.</p>
        
        <div class="process-grid">
            <?php
            $steps = array(
                array('num' => '1', 'title' => 'Browse &amp; Discover',   'desc' => 'Explore our wide range of collections — online or in our boutique.'),
                array('num' => '2', 'title' => 'Style Consultation', 'desc' => 'Speak with our expert stylists for personalised recommendations.'),
                array('num' => '3', 'title' => 'Try &amp; Select',        'desc' => 'Try your selected outfits and find the perfect fit and style.'),
                array('num' => '4', 'title' => 'Look Fabulous',   'desc' => 'Walk out looking and feeling your absolute best — guaranteed!'),
            );
            foreach ($steps as $step):
            ?>
            <div class="process-step">
                <div class="step-number" aria-hidden="true"><?php echo $step['num']; ?></div>
                <h4><?php echo $step['title']; ?></h4>
                <p><?php echo esc_html($step['desc']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Services CTA -->
<section class="services-cta-section section-padding" id="services-cta" style="background:linear-gradient(135deg, var(--color-primary-light), white);">
    <div class="container" style="text-align:center;">
        <span class="section-label">Ready to Shop?</span>
        <h2 class="section-title">Start Your Fashion Journey Today</h2>
        <p class="section-subtitle">Visit our boutique in Colombo or contact us to book a personal styling consultation.</p>
        <div style="display:flex; gap:20px; justify-content:center; flex-wrap:wrap; margin-top:2.5rem;">
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact-us'))); ?>" 
               class="btn btn-primary" id="services-cta-contact-btn">
                📞 Book a Consultation
            </a>
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('about-us'))); ?>" 
               class="btn btn-outline" id="services-cta-about-btn">
                ✦ Learn About Us
            </a>
        </div>
    </div>
</section>

</main>

<?php get_footer(); ?>

<?php
/**
 * Template Name: About Us Page
 */

// Online image URLs
define('ABOUT_IMG_MAIN',   'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=700&q=80');
define('ABOUT_IMG_SEC',    'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=500&q=80');
define('ABOUT_VALUES_IMG', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=80');
define('TEAM_1',           'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200&q=80');
define('TEAM_2',           'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200&q=80');
define('TEAM_3',           'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?w=200&q=80');
define('TEAM_4',           'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=200&q=80');

get_header();
?>

<main id="main-content" role="main">

<!-- Page Banner -->
<section class="page-banner" aria-label="About Us Page Banner">
    <div class="container">
        <div class="page-banner-content">
            <span class="section-label" style="margin-bottom:0.5rem;">Est. 2014</span>
            <h1>About Elegance Ladies Fashion</h1>
            <div class="breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo home_url('/'); ?>">Home</a>
                <span class="breadcrumb-separator" aria-hidden="true">&rsaquo;</span>
                <span aria-current="page">About Us</span>
            </div>
        </div>
    </div>
</section>

<!-- About Intro -->
<section class="about-intro-section section-padding" id="about-intro">
    <div class="container">
        <div class="about-intro-grid">
            <div class="about-image-collage">
                <img src="<?php echo ABOUT_IMG_MAIN; ?>" 
                     alt="Elegance Ladies Fashion boutique interior" 
                     class="about-img-main">
                <img src="<?php echo ABOUT_IMG_SEC; ?>" 
                     alt="Fashion consultation at Elegance Ladies Fashion"
                     class="about-img-secondary">
                <div class="about-experience-badge">
                    <div class="years">10+</div>
                    <div class="years-text">Years of Fashion Excellence</div>
                </div>
            </div>
            <div class="about-content">
                <span class="section-label">Our Story</span>
                <h2 class="section-title" style="text-align:left; margin-bottom:1rem;">
                    Sri Lanka's Premier Ladies Fashion Destination
                </h2>
                <p style="color:var(--color-text-light); line-height:1.9; margin-bottom:1.2rem;">
                    Founded in 2014, <strong>Elegance Ladies Fashion</strong> was born from a simple yet powerful vision: 
                    to make premium, trend-forward fashion accessible to every woman in Sri Lanka. 
                    What began as a small boutique on Galle Road, Colombo has grown into one of the country's most 
                    trusted women's fashion brands.
                </p>
                <p style="color:var(--color-text-light); line-height:1.9; margin-bottom:1.2rem;">
                    Over a decade, we have served more than <strong>5,000 satisfied customers</strong> across Sri Lanka, 
                    offering carefully curated collections that blend international fashion trends with Sri Lankan 
                    elegance and cultural sensibility.
                </p>
                <p style="color:var(--color-text-light); line-height:1.9; margin-bottom:2rem;">
                    Our dedicated team of experienced fashion stylists and consultants works tirelessly to ensure 
                    every customer walks out feeling confident, beautiful, and absolutely fabulous.
                </p>
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact-us'))); ?>" 
                   class="btn btn-primary" id="about-contact-btn">
                    📍 Visit Our Boutique
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Mission Vision Values -->
<section class="mvv-section section-padding bg-light" id="mission-vision-values">
    <div class="container">
        <span class="section-label">Our Foundation</span>
        <h2 class="section-title">Mission, Vision &amp; Values</h2>
        <p class="section-subtitle">The principles that drive us to be the best ladies fashion brand in Sri Lanka.</p>
        
        <div class="mvv-grid">
            <div class="mvv-card">
                <div class="mvv-icon" aria-hidden="true">🎯</div>
                <h3>Our Mission</h3>
                <p>To empower every woman in Sri Lanka to express her unique personality and confidence through premium, trend-forward fashion that is accessible, inclusive, and exquisitely crafted.</p>
            </div>
            <div class="mvv-card">
                <div class="mvv-icon" aria-hidden="true">🔭</div>
                <h3>Our Vision</h3>
                <p>To become the most beloved and trusted women's fashion destination in South Asia — celebrated for our quality, creativity, and unwavering commitment to making every customer feel extraordinary.</p>
            </div>
            <div class="mvv-card">
                <div class="mvv-icon" aria-hidden="true">⭐</div>
                <h3>Our Promise</h3>
                <p>We promise to deliver only the finest fashion experiences — from our carefully selected collections to our warm, personalised customer service that treats every client like royalty.</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Values -->
<section class="values-section section-padding" id="our-values">
    <div class="container">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:80px; align-items:center;">
            <div>
                <span class="section-label">What We Stand For</span>
                <h2 class="section-title" style="text-align:left; margin-bottom:1rem;">Our Core Values</h2>
                <p style="color:var(--color-text-light); line-height:1.9; margin-bottom:2rem;">
                    Our values are the foundation of everything we do — from the collections we curate to the way 
                    we treat every customer who walks through our doors.
                </p>
                <div class="values-grid">
                    <?php
                    $values = array(
                        array('icon' => '💎', 'title' => 'Quality First',    'desc' => 'We never compromise on quality. Every item passes our strict quality standards.'),
                        array('icon' => '🌸', 'title' => 'Inclusivity',      'desc' => 'Fashion is for every woman, regardless of size, age, or background.'),
                        array('icon' => '🎨', 'title' => 'Creativity',       'desc' => 'We constantly innovate and bring fresh, exciting styles to our customers.'),
                        array('icon' => '🤝', 'title' => 'Integrity',        'desc' => 'Honest pricing, genuine advice, and transparent business practices always.'),
                        array('icon' => '🌏', 'title' => 'Sustainability',   'desc' => 'Committed to ethical fashion sourcing and environmentally responsible practices.'),
                        array('icon' => '💝', 'title' => 'Customer First',   'desc' => 'Your satisfaction is our highest priority — always and without exception.'),
                    );
                    foreach ($values as $v):
                    ?>
                    <div class="value-item">
                        <span class="value-icon" aria-hidden="true"><?php echo $v['icon']; ?></span>
                        <div class="value-text">
                            <h4><?php echo esc_html($v['title']); ?></h4>
                            <p><?php echo esc_html($v['desc']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div>
                <img src="<?php echo ABOUT_VALUES_IMG; ?>" 
                     alt="Our values - quality fashion and customer service at Elegance"
                     style="width:100%; border-radius:var(--radius-xl); object-fit:cover; height:550px; box-shadow:var(--shadow-lg);"
                     loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- Why Customers Choose Us -->
<section class="why-customers-section section-padding bg-light" id="why-customers-choose-us">
    <div class="container">
        <span class="section-label">Customer Trust</span>
        <h2 class="section-title">Why Customers Choose Elegance</h2>
        <p class="section-subtitle">Thousands of women across Sri Lanka trust us for their fashion needs. Here's why.</p>
        
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:28px; margin-top:3rem;">
            <?php
            $reasons = array(
                array('icon' => '👑', 'num' => '200+', 'title' => 'Exclusive Designs',  'desc' => 'Over 200 exclusive fashion styles available only at Elegance Ladies Fashion.'),
                array('icon' => '🌟', 'num' => '5K+',  'title' => 'Happy Customers',    'desc' => 'More than 5,000 satisfied customers have trusted us with their fashion journey.'),
                array('icon' => '💅', 'num' => '10+',  'title' => 'Expert Stylists',    'desc' => 'Our team of 10+ professional stylists provides personalised fashion guidance.'),
                array('icon' => '🏆', 'num' => '15+',  'title' => 'Fashion Awards',     'desc' => 'Recognised with over 15 fashion industry awards for excellence and innovation.'),
            );
            foreach ($reasons as $r):
            ?>
            <div class="service-card" style="text-align:center;">
                <div style="font-size:2.5rem; margin-bottom:0.75rem;" aria-hidden="true"><?php echo $r['icon']; ?></div>
                <div style="font-family:var(--font-heading); font-size:2rem; font-weight:700; color:var(--color-primary); margin-bottom:0.5rem;"><?php echo $r['num']; ?></div>
                <h3><?php echo esc_html($r['title']); ?></h3>
                <p><?php echo esc_html($r['desc']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Our Team -->
<section class="team-section section-padding" id="our-team">
    <div class="container">
        <span class="section-label">Meet the Team</span>
        <h2 class="section-title">The Elegance Fashion Family</h2>
        <p class="section-subtitle">Our passionate team of fashion experts is dedicated to bringing you the best fashion experience.</p>
        
        <div class="team-grid">
            <?php
            $team = array(
                array('img' => TEAM_1, 'name' => 'Sachini Perera',     'role' => 'Founder & Creative Director'),
                array('img' => TEAM_2, 'name' => 'Malini Jayasinghe',  'role' => 'Head Fashion Stylist'),
                array('img' => TEAM_3, 'name' => 'Dilani Rodrigo',     'role' => 'Collection Manager'),
                array('img' => TEAM_4, 'name' => 'Tharushi Silva',     'role' => 'Customer Experience Lead'),
            );
            foreach ($team as $member):
            ?>
            <div class="team-card">
                <img src="<?php echo esc_url($member['img']); ?>" 
                     alt="<?php echo esc_attr($member['name']); ?> - <?php echo esc_attr($member['role']); ?>"
                     class="team-photo"
                     loading="lazy">
                <h4><?php echo esc_html($member['name']); ?></h4>
                <p class="team-role"><?php echo esc_html($member['role']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

</main>

<?php get_footer(); ?>

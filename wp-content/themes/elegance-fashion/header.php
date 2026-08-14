<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Elegance Ladies Fashion - Premium women's fashion boutique in Colombo, Sri Lanka. Discover our exclusive collections of casual wear, party wear, office wear, and accessories.">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ========================== HEADER ========================== -->
<header id="site-header">
    <div class="header-inner">
        <!-- Logo -->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" aria-label="Elegance Ladies Fashion - Home">
            <div class="logo-icon">E</div>
            <div class="logo-text">
                <span class="logo-name">Elegance</span>
                <span class="logo-tagline">Ladies Fashion</span>
            </div>
        </a>

        <!-- Navigation -->
        <nav class="main-nav" id="main-navigation" aria-label="Primary Navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-menu',
                'fallback_cb'    => 'elegance_fallback_menu',
            ));
            ?>
        </nav>

        <!-- CTA Button -->
        <div class="header-cta">
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact-us'))); ?>" class="btn btn-primary" id="header-contact-btn">
                📍 Visit Us
            </a>
        </div>

        <!-- Mobile Toggle -->
        <button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="Toggle mobile menu" aria-expanded="false" aria-controls="main-navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>
<!-- ========================== END HEADER ========================== -->
<?php
// Fallback menu when no menu is assigned
function elegance_fallback_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . home_url('/') . '">HOME</a></li>';
    $pages = array('about-us' => 'ABOUT US', 'services' => 'SERVICES', 'contact-us' => 'CONTACT US');
    foreach ($pages as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page) {
            echo '<li><a href="' . get_permalink($page->ID) . '">' . $label . '</a></li>';
        }
    }
    echo '</ul>';
}
?>

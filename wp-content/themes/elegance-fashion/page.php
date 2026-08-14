<?php
/**
 * The template for displaying all pages
 */
get_header();
?>

<main id="main-content" role="main">
    <!-- Page Banner -->
    <section class="page-banner" aria-label="Page Banner">
        <div class="container">
            <div class="page-banner-content">
                <h1><?php the_title(); ?></h1>
                <div class="breadcrumb" aria-label="Breadcrumb">
                    <a href="<?php echo home_url('/'); ?>">Home</a>
                    <span class="breadcrumb-separator" aria-hidden="true">›</span>
                    <span aria-current="page"><?php the_title(); ?></span>
                </div>
            </div>
        </div>
    </section>
    
    <?php while (have_posts()) : the_post(); ?>
    <article id="page-<?php the_ID(); ?>" <?php post_class('section-padding'); ?>>
        <div class="container">
            <div class="wp-entry-content" style="max-width:860px; margin:0 auto;">
                <?php the_content(); ?>
            </div>
        </div>
    </article>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>

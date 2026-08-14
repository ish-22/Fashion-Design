<?php
/**
 * The main template file - fallback for all content
 */
get_header(); ?>

<main id="main-content" role="main">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <div class="page-banner">
                <div class="container">
                    <div class="page-banner-content">
                        <h1><?php the_title(); ?></h1>
                        <div class="breadcrumb">
                            <a href="<?php echo home_url('/'); ?>">Home</a>
                            <span class="breadcrumb-separator">›</span>
                            <span><?php the_title(); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container section-padding">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; else : ?>
        <div class="container section-padding">
            <p>Nothing found. Please check back later.</p>
        </div>
    <?php endif; ?>
</main>

<?php get_footer(); ?>

<?php
/**
 * The template for displaying the front page
 *
 * @package Blog_Plus_CMS_Pro
 * @since 1.0
 */

get_header();

// Remove sidebar for front page
add_filter('body_class', function($classes) {
    $classes[] = 'no-sidebar';
    return $classes;
});
?>

<section class="hero">
    <div class="hero-content">
        <h1><?php bloginfo('name'); ?></h1>
        <p><?php bloginfo('description'); ?></p>
    </div>
</section>

<!-- Featured Image Gallery -->
<section class="featured-gallery-section">
    <div class="gallery-container">
        <div class="gallery-header">
            <h2>Premium Solutions for Your Success</h2>
            <p class="gallery-subtitle">Explore innovative strategies and exceptional results that drive business growth</p>
        </div>
        <div class="featured-gallery">
            <div class="gallery-item">
                <div class="gallery-overlay">
                    <div class="overlay-content">
                        <h3>Discover Excellence</h3>
                        <p>Unlock innovative solutions tailored to your business needs and aspirations</p>
                        <a href="#" class="gallery-btn">Learn More</a>
                    </div>
                </div>
                <img src="<?php echo esc_url(get_template_directory_uri() . '/../images/image2.png'); ?>" alt="Featured">
            </div>
        </div>
    </div>
</section>

<?php 
// Get featured posts
$featured_args = array(
    'posts_per_page' => 3,
    'meta_key'       => '_featured',
    'meta_value'     => '1',
);

$featured_query = new WP_Query($featured_args);

if ($featured_query->have_posts()) {
    echo '<section class="featured-posts">';
    echo '<h2>Featured Insights & Resources</h2>';
    echo '<div class="featured-grid">';
    
    while ($featured_query->have_posts()) {
        $featured_query->the_post();
        ?>
        <div class="featured-item">
            <article>
                <?php
                if (has_post_thumbnail()) {
                    echo '<div class="featured-image">';
                    the_post_thumbnail('medium');
                    echo '</div>';
                }
                ?>
                <h3><?php the_title(); ?></h3>
                <div class="featured-excerpt">
                    <?php the_excerpt(); ?>
                </div>
                <a href="<?php the_permalink(); ?>" class="read-more">Read More →</a>
            </article>
        </div>
        <?php
    }
    
    echo '</div>';
    echo '</section>';
    
    wp_reset_postdata();
}
?>

<?php get_template_part('loop'); ?>

<?php
the_posts_pagination(array(
    'mid_size'           => 2,
    'prev_text'          => esc_html__('« Previous', 'blog-cms-pro'),
    'next_text'          => esc_html__('Next »', 'blog-cms-pro'),
    'screen_reader_text' => esc_html__('Posts pagination', 'blog-cms-pro'),
));
?>

<?php get_footer(); ?>
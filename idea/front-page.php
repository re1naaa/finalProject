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

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1><?php bloginfo('name'); ?></h1>
        <p><?php bloginfo('description'); ?></p>
        <div class="hero-buttons">
            <?php
            $blog_page = get_page_by_path('blog');
            $blog_url = $blog_page ? get_permalink($blog_page->ID) : home_url('/blog');
            ?>
            <a href="<?php echo esc_url($blog_url); ?>" class="btn btn-primary">Explore Our Blog</a>
            <?php
            $services_page = get_page_by_path('services');
            $services_url = $services_page ? get_permalink($services_page->ID) : home_url('/services');
            ?>
            <a href="<?php echo esc_url($services_url); ?>" class="btn btn-secondary">Get Started</a>
        </div>
    </div>
</section>

<!-- Featured Gallery Section -->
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
                        <?php
                        $about_page = get_page_by_path('about');
                        $about_url = $about_page ? get_permalink($about_page->ID) : home_url('/about');
                        ?>
                        <a href="<?php echo esc_url($about_url); ?>" class="gallery-btn">Learn More</a>
                    </div>
                </div>
                <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=900&h=600&fit=crop&q=80" alt="Premium Solutions">
            </div>
            <div class="gallery-item">
                <div class="gallery-overlay">
                    <div class="overlay-content">
                        <h3>Expert Insights</h3>
                        <p>Industry-leading knowledge and best practices shared by our team</p>
                        <?php
                        $blog_page = get_page_by_path('blog');
                        $blog_url = $blog_page ? get_permalink($blog_page->ID) : home_url('/blog');
                        ?>
                        <a href="<?php echo esc_url($blog_url); ?>" class="gallery-btn">Explore</a>
                    </div>
                </div>
                <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=900&h=600&fit=crop&q=80" alt="Expert Insights">
            </div>
            <div class="gallery-item">
                <div class="gallery-overlay">
                    <div class="overlay-content">
                        <h3>Growth Strategies</h3>
                        <p>Proven methods to scale your business and achieve sustainable success</p>
                        <?php
                        $services_page = get_page_by_path('services');
                        $services_url = $services_page ? get_permalink($services_page->ID) : home_url('/services');
                        ?>
                        <a href="<?php echo esc_url($services_url); ?>" class="gallery-btn">Discover</a>
                    </div>
                </div>
                <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=900&h=600&fit=crop&q=80" alt="Growth Strategies">
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="stats-container">
        <div class="stat-box">
            <div class="stat-number">500+</div>
            <div class="stat-label">Happy Clients</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">1000+</div>
            <div class="stat-label">Projects Completed</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">15+</div>
            <div class="stat-label">Years Experience</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">99%</div>
            <div class="stat-label">Client Satisfaction</div>
        </div>
    </div>
</section>

<!-- Featured Posts Section -->
<?php 
$featured_args = array(
    'posts_per_page' => 3,
    'meta_key'       => '_featured',
    'meta_value'     => '1',
);

$featured_query = new WP_Query($featured_args);

if ($featured_query->have_posts()) {
    echo '<section class="featured-posts" id="featured-posts">';
    echo '<div class="featured-header">';
    echo '<h2>Featured Insights & Resources</h2>';
    echo '<p class="featured-subtitle">Discover the latest articles and insights from our experts</p>';
    echo '</div>';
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
                <div class="featured-meta">
                    <span class="meta-date"><?php echo esc_html(get_the_date()); ?></span>
                    <span class="meta-author">by <?php the_author(); ?></span>
                </div>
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

<!-- Latest Articles Section -->
<section class="latest-articles-section">
    <div class="articles-container">
        <div class="articles-header">
            <h2>Latest Articles</h2>
            <p class="articles-subtitle">Stay informed with our newest published content</p>
        </div>
        
        <?php 
        $latest_args = array(
            'posts_per_page' => 6,
            'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,
        );
        
        $latest_query = new WP_Query($latest_args);
        
        if ($latest_query->have_posts()) {
            echo '<div class="articles-grid">';
            
            while ($latest_query->have_posts()) {
                $latest_query->the_post();
                get_template_part('parts/content');
            }
            
            echo '</div>';
            
            the_posts_pagination(array(
                'mid_size'           => 2,
                'prev_text'          => esc_html__('← Previous', 'blog-cms-pro'),
                'next_text'          => esc_html__('Next →', 'blog-cms-pro'),
                'screen_reader_text' => esc_html__('Articles pagination', 'blog-cms-pro'),
            ));
            
            wp_reset_postdata();
        }
        ?>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-content">
        <h2>Ready to Transform Your Business?</h2>
        <p>Join hundreds of satisfied clients who have experienced our exceptional services</p>
        <div class="cta-buttons">
            <?php
            $contact_page = get_page_by_path('contact');
            $contact_url = $contact_page ? get_permalink($contact_page->ID) : home_url('/contact');
            ?>
            <a href="<?php echo esc_url($contact_url); ?>" class="btn btn-primary btn-large">Get Started Today</a>
            <a href="<?php echo esc_url($contact_url); ?>" class="btn btn-outline btn-large">Schedule a Demo</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
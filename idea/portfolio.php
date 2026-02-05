<?php
/**
 * The template for displaying the Portfolio page
 *
 * @package Blog_Plus_CMS_Pro
 * @since 1.0
 */

get_header();
?>

<?php blog_cms_pro_breadcrumbs(); ?>

<!-- Portfolio Header Section -->
<section class="page-header">
    <div class="page-header-content">
        <h1><?php esc_html_e('Our Portfolio', 'blog-cms-pro'); ?></h1>
        <p class="page-subtitle"><?php esc_html_e('Showcasing our latest projects and achievements', 'blog-cms-pro'); ?></p>
    </div>
</section>

<!-- Portfolio Grid -->
<section class="portfolio-section">
    <div class="portfolio-container">
        <div class="portfolio-item">
            <div class="portfolio-image" style="background-image: url('https://images.unsplash.com/photo-1460925895917-adf4ee868993?w=900&h=600&fit=crop&q=80'); background-size: cover; background-position: center; height: 250px; border-radius: 8px;">
            </div>
            <div class="portfolio-content">
                <h3><?php esc_html_e('E-Commerce Platform', 'blog-cms-pro'); ?></h3>
                <p class="portfolio-category"><?php esc_html_e('Web Development', 'blog-cms-pro'); ?></p>
                <p><?php esc_html_e('A complete e-commerce solution with advanced inventory management and payment processing.', 'blog-cms-pro'); ?></p>
            </div>
        </div>

        <div class="portfolio-item">
            <div class="portfolio-image" style="background-image: url('https://images.unsplash.com/photo-1561070791-2526d30994b5?w=900&h=600&fit=crop&q=80'); background-size: cover; background-position: center; height: 250px; border-radius: 8px;">
            </div>
            <div class="portfolio-content">
                <h3><?php esc_html_e('Corporate Website', 'blog-cms-pro'); ?></h3>
                <p class="portfolio-category"><?php esc_html_e('Web Design', 'blog-cms-pro'); ?></p>
                <p><?php esc_html_e('Modern corporate website with comprehensive company information and lead generation tools.', 'blog-cms-pro'); ?></p>
            </div>
        </div>

        <div class="portfolio-item">
            <div class="portfolio-image" style="background-image: url('https://images.unsplash.com/photo-1523293182086-7651a899d37f?w=900&h=600&fit=crop&q=80'); background-size: cover; background-position: center; height: 250px; border-radius: 8px;">
            </div>
            <div class="portfolio-content">
                <h3><?php esc_html_e('Mobile Application', 'blog-cms-pro'); ?></h3>
                <p class="portfolio-category"><?php esc_html_e('App Development', 'blog-cms-pro'); ?></p>
                <p><?php esc_html_e('Cross-platform mobile app with real-time synchronization and offline capabilities.', 'blog-cms-pro'); ?></p>
            </div>
        </div>

        <div class="portfolio-item">
            <div class="portfolio-image" style="background-image: url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=900&h=600&fit=crop&q=80'); background-size: cover; background-position: center; height: 250px; border-radius: 8px;">
            </div>
            <div class="portfolio-content">
                <h3><?php esc_html_e('SaaS Platform', 'blog-cms-pro'); ?></h3>
                <p class="portfolio-category"><?php esc_html_e('Web Development', 'blog-cms-pro'); ?></p>
                <p><?php esc_html_e('Subscription-based platform with user management and analytics dashboard.', 'blog-cms-pro'); ?></p>
            </div>
        </div>

        <div class="portfolio-item">
            <div class="portfolio-image" style="background-image: url('https://images.unsplash.com/photo-1561649823-f82efc1a7b41?w=900&h=600&fit=crop&q=80'); background-size: cover; background-position: center; height: 250px; border-radius: 8px;">
            </div>
            <div class="portfolio-content">
                <h3><?php esc_html_e('Brand Identity', 'blog-cms-pro'); ?></h3>
                <p class="portfolio-category"><?php esc_html_e('Design', 'blog-cms-pro'); ?></p>
                <p><?php esc_html_e('Complete brand identity package including logo, guidelines, and marketing materials.', 'blog-cms-pro'); ?></p>
            </div>
        </div>

        <div class="portfolio-item">
            <div class="portfolio-image" style="background-image: url('https://images.unsplash.com/photo-1552664730-d307ca884978?w=900&h=600&fit=crop&q=80'); background-size: cover; background-position: center; height: 250px; border-radius: 8px;">
            </div>
            <div class="portfolio-content">
                <h3><?php esc_html_e('Digital Marketing Campaign', 'blog-cms-pro'); ?></h3>
                <p class="portfolio-category"><?php esc_html_e('Marketing', 'blog-cms-pro'); ?></p>
                <p><?php esc_html_e('Integrated marketing campaign with SEO, social media, and content strategy.', 'blog-cms-pro'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-content">
        <h2><?php esc_html_e('Start Your Next Project', 'blog-cms-pro'); ?></h2>
        <p><?php esc_html_e('Ready to bring your vision to life? Let\'s create something amazing together.', 'blog-cms-pro'); ?></p>
        <div class="cta-buttons">
            <?php
            $contact_page = get_page_by_path('contact');
            if ($contact_page) {
                echo '<a href="' . esc_url(get_permalink($contact_page->ID)) . '" class="btn btn-primary btn-large">' . esc_html__('Start a Project', 'blog-cms-pro') . '</a>';
            }
            ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>

<?php
/**
 * The template for displaying the Services page
 *
 * @package Blog_Plus_CMS_Pro
 * @since 1.0
 */

get_header();
?>

<?php blog_cms_pro_breadcrumbs(); ?>

<!-- Services Header Section -->
<section class="page-header">
    <div class="page-header-content">
        <h1><?php esc_html_e('Our Services', 'blog-cms-pro'); ?></h1>
        <p class="page-subtitle"><?php esc_html_e('Comprehensive solutions tailored to your needs', 'blog-cms-pro'); ?></p>
    </div>
</section>

<!-- Services Grid -->
<section class="services-section">
    <div class="services-container">
        <div class="service-card">
            <div class="service-icon">📱</div>
            <h3><?php esc_html_e('Web Design', 'blog-cms-pro'); ?></h3>
            <p><?php esc_html_e('Beautiful, responsive websites that engage your audience and drive conversions.', 'blog-cms-pro'); ?></p>
        </div>

        <div class="service-card">
            <div class="service-icon">💻</div>
            <h3><?php esc_html_e('Web Development', 'blog-cms-pro'); ?></h3>
            <p><?php esc_html_e('Robust, scalable web applications built with the latest technologies.', 'blog-cms-pro'); ?></p>
        </div>

        <div class="service-card">
            <div class="service-icon">📊</div>
            <h3><?php esc_html_e('Digital Strategy', 'blog-cms-pro'); ?></h3>
            <p><?php esc_html_e('Strategic planning to maximize your online presence and achieve business goals.', 'blog-cms-pro'); ?></p>
        </div>

        <div class="service-card">
            <div class="service-icon">📈</div>
            <h3><?php esc_html_e('Marketing', 'blog-cms-pro'); ?></h3>
            <p><?php esc_html_e('Data-driven marketing campaigns that generate leads and boost your brand.', 'blog-cms-pro'); ?></p>
        </div>

        <div class="service-card">
            <div class="service-icon">🔒</div>
            <h3><?php esc_html_e('Security', 'blog-cms-pro'); ?></h3>
            <p><?php esc_html_e('Comprehensive security solutions to protect your business and data.', 'blog-cms-pro'); ?></p>
        </div>

        <div class="service-card">
            <div class="service-icon">🚀</div>
            <h3><?php esc_html_e('Optimization', 'blog-cms-pro'); ?></h3>
            <p><?php esc_html_e('Performance optimization to ensure your digital presence is always fast and reliable.', 'blog-cms-pro'); ?></p>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-content">
        <h2><?php esc_html_e('Let\'s Get Started', 'blog-cms-pro'); ?></h2>
        <p><?php esc_html_e('Contact us today to discuss which services are right for your business', 'blog-cms-pro'); ?></p>
        <div class="cta-buttons">
            <?php
            $contact_page = get_page_by_path('contact');
            if ($contact_page) {
                echo '<a href="' . esc_url(get_permalink($contact_page->ID)) . '" class="btn btn-primary btn-large">' . esc_html__('Get In Touch', 'blog-cms-pro') . '</a>';
            }
            ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>

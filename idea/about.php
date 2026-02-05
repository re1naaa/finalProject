<?php
/**
 * The template for displaying the About Us page
 *
 * @package Blog_Plus_CMS_Pro
 * @since 1.0
 */

get_header();
?>

<?php blog_cms_pro_breadcrumbs(); ?>

<!-- About Header Section -->
<section class="page-header">
    <div class="page-header-content">
        <h1><?php esc_html_e('About Us', 'blog-cms-pro'); ?></h1>
        <p class="page-subtitle"><?php esc_html_e('Learn more about our mission and team', 'blog-cms-pro'); ?></p>
    </div>
</section>

<!-- Main About Content -->
<section class="about-content">
    <div class="about-container">
        <article class="about-article">
            <h2><?php esc_html_e('Who We Are', 'blog-cms-pro'); ?></h2>
            <p><?php esc_html_e('We are a team of passionate professionals dedicated to delivering excellence in everything we do. With years of combined experience, we bring expertise, innovation, and commitment to every project.', 'blog-cms-pro'); ?></p>
        </article>

        <article class="about-article">
            <h2><?php esc_html_e('Our Mission', 'blog-cms-pro'); ?></h2>
            <p><?php esc_html_e('Our mission is to empower businesses and individuals by providing cutting-edge solutions and exceptional service. We believe in building long-term partnerships based on trust, transparency, and results.', 'blog-cms-pro'); ?></p>
        </article>

        <article class="about-article">
            <h2><?php esc_html_e('Our Values', 'blog-cms-pro'); ?></h2>
            <div class="values-grid">
                <div class="value-item">
                    <h3><?php esc_html_e('Excellence', 'blog-cms-pro'); ?></h3>
                    <p><?php esc_html_e('We strive for excellence in every aspect of our work', 'blog-cms-pro'); ?></p>
                </div>
                <div class="value-item">
                    <h3><?php esc_html_e('Innovation', 'blog-cms-pro'); ?></h3>
                    <p><?php esc_html_e('We embrace innovation and continuous improvement', 'blog-cms-pro'); ?></p>
                </div>
                <div class="value-item">
                    <h3><?php esc_html_e('Integrity', 'blog-cms-pro'); ?></h3>
                    <p><?php esc_html_e('We conduct business with honesty and integrity', 'blog-cms-pro'); ?></p>
                </div>
                <div class="value-item">
                    <h3><?php esc_html_e('Partnership', 'blog-cms-pro'); ?></h3>
                    <p><?php esc_html_e('We believe in building strong partnerships', 'blog-cms-pro'); ?></p>
                </div>
            </div>
        </article>

        <!-- Team Section -->
        <article class="about-article team-section">
            <h2><?php esc_html_e('Our Team', 'blog-cms-pro'); ?></h2>
            <p><?php esc_html_e('Our talented team is composed of industry experts and creative professionals who are passionate about delivering outstanding results.', 'blog-cms-pro'); ?></p>
        </article>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-content">
        <h2><?php esc_html_e('Ready to Work Together?', 'blog-cms-pro'); ?></h2>
        <p><?php esc_html_e('Get in touch with us today to discuss how we can help your business succeed', 'blog-cms-pro'); ?></p>
        <div class="cta-buttons">
            <?php
            $contact_page = get_page_by_path('contact');
            if ($contact_page) {
                echo '<a href="' . esc_url(get_permalink($contact_page->ID)) . '" class="btn btn-primary btn-large">' . esc_html__('Contact Us', 'blog-cms-pro') . '</a>';
            }
            ?>
            <a href="#" class="btn btn-outline btn-large"><?php esc_html_e('Learn More', 'blog-cms-pro'); ?></a>
        </div>
    </div>
</section>

<?php get_footer(); ?>

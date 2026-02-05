<?php
/**
 * The template for displaying the Contact page
 *
 * @package Blog_Plus_CMS_Pro
 * @since 1.0
 */

get_header();
?>

<?php blog_cms_pro_breadcrumbs(); ?>

<!-- Contact Header Section -->
<section class="page-header">
    <div class="page-header-content">
        <h1><?php esc_html_e('Contact Us', 'blog-cms-pro'); ?></h1>
        <p class="page-subtitle"><?php esc_html_e('We\'d love to hear from you. Send us a message!', 'blog-cms-pro'); ?></p>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section">
    <div class="contact-container">
        <!-- Contact Form -->
        <div class="contact-form-wrapper">
            <h2><?php esc_html_e('Send us a Message', 'blog-cms-pro'); ?></h2>
            <form class="contact-form" method="POST" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
                <div class="form-group">
                    <label for="contact-name"><?php esc_html_e('Your Name', 'blog-cms-pro'); ?></label>
                    <input type="text" id="contact-name" name="name" required placeholder="<?php esc_attr_e('John Doe', 'blog-cms-pro'); ?>">
                </div>

                <div class="form-group">
                    <label for="contact-email"><?php esc_html_e('Your Email', 'blog-cms-pro'); ?></label>
                    <input type="email" id="contact-email" name="email" required placeholder="<?php esc_attr_e('john@example.com', 'blog-cms-pro'); ?>">
                </div>

                <div class="form-group">
                    <label for="contact-subject"><?php esc_html_e('Subject', 'blog-cms-pro'); ?></label>
                    <input type="text" id="contact-subject" name="subject" required placeholder="<?php esc_attr_e('How can we help?', 'blog-cms-pro'); ?>">
                </div>

                <div class="form-group">
                    <label for="contact-message"><?php esc_html_e('Message', 'blog-cms-pro'); ?></label>
                    <textarea id="contact-message" name="message" rows="6" required placeholder="<?php esc_attr_e('Tell us more about your project...', 'blog-cms-pro'); ?>"></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-large"><?php esc_html_e('Send Message', 'blog-cms-pro'); ?></button>
            </form>
        </div>

        <!-- Contact Info -->
        <div class="contact-info-wrapper">
            <h2><?php esc_html_e('Get in Touch', 'blog-cms-pro'); ?></h2>
            
            <div class="contact-info-item">
                <h4><?php esc_html_e('Email', 'blog-cms-pro'); ?></h4>
                <p><a href="mailto:info@yoursite.com">info@yoursite.com</a></p>
            </div>

            <div class="contact-info-item">
                <h4><?php esc_html_e('Phone', 'blog-cms-pro'); ?></h4>
                <p><a href="tel:+1234567890">+1 (234) 567-8900</a></p>
            </div>

            <div class="contact-info-item">
                <h4><?php esc_html_e('Address', 'blog-cms-pro'); ?></h4>
                <p>
                    123 Business Street<br>
                    Suite 100<br>
                    Your City, ST 12345
                </p>
            </div>

            <div class="contact-info-item">
                <h4><?php esc_html_e('Business Hours', 'blog-cms-pro'); ?></h4>
                <p>
                    Monday - Friday: 9:00 AM - 6:00 PM<br>
                    Saturday: 10:00 AM - 4:00 PM<br>
                    Sunday: Closed
                </p>
            </div>

            <div class="contact-info-item social">
                <h4><?php esc_html_e('Follow Us', 'blog-cms-pro'); ?></h4>
                <div class="social-links">
                    <a href="#" class="social-link">Facebook</a>
                    <a href="#" class="social-link">Twitter</a>
                    <a href="#" class="social-link">LinkedIn</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>

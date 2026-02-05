<?php
/**
 * The template for displaying the blog page
 *
 * @package Blog_Plus_CMS_Pro
 * @since 1.0
 */

get_header();
?>

<?php blog_cms_pro_breadcrumbs(); ?>

<!-- Blog Header Section -->
<section class="page-header">
    <div class="page-header-content">
        <h1><?php esc_html_e('Our Blog', 'blog-cms-pro'); ?></h1>
        <p class="page-subtitle"><?php esc_html_e('Insights, tips, and stories from our team', 'blog-cms-pro'); ?></p>
    </div>
</section>

<!-- Blog Posts Grid -->
<section class="blog-posts-grid">
    <?php get_template_part('loop'); ?>
    
    <?php
    the_posts_pagination(array(
        'mid_size'           => 2,
        'prev_text'          => esc_html__('← Previous', 'blog-cms-pro'),
        'next_text'          => esc_html__('Next →', 'blog-cms-pro'),
        'screen_reader_text' => esc_html__('Blog pagination', 'blog-cms-pro'),
    ));
    ?>
</section>

<?php get_footer(); ?>

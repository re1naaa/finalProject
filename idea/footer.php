<?php
/**
 * The template for displaying the footer
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Blog
 * @subpackage Blog_Plus_CMS_Pro
 * @since 1.0
 */
?>
        </main><!-- #main -->

        <aside id="secondary" class="widget-area">
            <?php get_sidebar(); ?>
        </aside><!-- #secondary -->

        <footer id="colophon" class="site-footer">
            <div class="footer-wrapper">
                <div class="site-info">
                    <nav id="footer-navigation" class="footer-navigation">
                        <?php
                        wp_nav_menu(
                            array(
                                'theme_location' => 'footer_menu',
                                'fallback_cb'    => false,
                                'depth'          => 1,
                            )
                        );
                        ?>
                    </nav>
                </div>
                <div class="footer-content">
                    <p class="footer-copyright">&copy; <?php echo esc_html(date('Y')); ?> <strong><?php bloginfo('name'); ?></strong>. <?php esc_html_e('All rights reserved.', 'blog-cms-pro'); ?></p>
                    <p class="footer-tagline"><?php echo wp_kses_post(apply_filters('blog_cms_pro_footer_tagline', esc_html__('Elevating excellence through innovation and expertise', 'blog-cms-pro'))); ?></p>
                </div>
            </div><!-- .footer-wrapper -->
        </footer><!-- #colophon -->
    </div><!-- #page -->

    <?php wp_footer(); ?>
</body>
</html>

<?php
/**
 * The header for the theme
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Blog
 * @subpackage Blog_Plus_CMS_Pro
 * @since 1.0
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
    <style>
        /* Quick navbar reset and styles */
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 0; margin: 0; position: relative; z-index: 1000; box-shadow: 0 4px 20px rgba(102,126,234,0.3); }
        .navbar-container { max-width: 1600px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0.6rem; width: 100%; }
        .navbar-brand { display: flex; align-items: center; gap: 0.3rem; flex-shrink: 0; }
        .navbar-brand .site-title { margin: 0; font-size: 0.95rem; font-weight: 700; color: white; text-decoration: none; letter-spacing: -0.8px; }
        .navbar-brand-tagline { color: rgba(255,255,255,0.85); font-size: 0.85rem; font-style: italic; line-height: 1.2; display: none; }
        .navbar-brand a { color: white; text-decoration: none; }
        .navbar-menu { display: flex; list-style: none; margin: 0; padding: 0; gap: 0.05rem; flex: 1; justify-content: center; }
        .navbar-menu > li { position: relative; margin: 0; }
        .navbar-menu > li > a { display: block; color: white; text-decoration: none; padding: 0.5rem 0.25rem; font-weight: 600; transition: all 0.3s ease; font-size: 0.65rem; white-space: nowrap; letter-spacing: -0.6px; }
        .navbar-menu > li > a:hover { background-color: rgba(255,255,255,0.15); border-radius: 6px; }
        .navbar-menu ul { display: none; position: absolute; top: 100%; left: 0; background: rgba(82,64,153,0.98); list-style: none; padding: 0.5rem 0; margin: 0; min-width: 220px; border-radius: 8px; box-shadow: 0 8px 20px rgba(0,0,0,0.2); }
        .navbar-menu li:hover > ul { display: block; }
        .navbar-menu ul li a { display: block; color: white; text-decoration: none; padding: 0.9rem 1.8rem; transition: all 0.3s ease; }
        .navbar-menu ul li a:hover { background-color: rgba(255,255,255,0.15); padding-left: 2.2rem; }
        .navbar-toggler { display: none; flex-direction: column; background: none; border: none; cursor: pointer; padding: 0.5rem; z-index: 1001; }
        .toggler-icon { width: 28px; height: 3px; background-color: white; margin: 5px 0; transition: all 0.3s ease; border-radius: 2px; display: block; }
        .navbar-toggler.active .toggler-icon:nth-child(1) { transform: rotate(45deg) translate(10px, 10px); }
        .navbar-toggler.active .toggler-icon:nth-child(2) { opacity: 0; }
        .navbar-toggler.active .toggler-icon:nth-child(3) { transform: rotate(-45deg) translate(9px, -9px); }
        .navbar-collapse { display: flex; flex: 1; justify-content: flex-end; }
        @media (max-width: 768px) {
            .navbar-toggler { display: flex; }
            .navbar-collapse { position: absolute; top: 100%; left: 0; right: 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); flex-direction: column; max-height: 0; overflow: hidden; transition: max-height 0.3s ease; }
            .navbar-collapse.show { max-height: 500px; }
            .navbar-menu { flex-direction: column; width: 100%; }
            .navbar-menu > li { width: 100%; }
            .navbar-menu > li > a { border-bottom: 1px solid rgba(255,255,255,0.1); border-radius: 0; }
            .navbar-menu ul { position: static; display: none; background: rgba(255,255,255,0.1); border-radius: 0; }
            .navbar-menu ul.show { display: block; }
            .navbar-brand-tagline { display: none; }
        }
    </style>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    
    <div id="page" class="site">
        <header id="masthead" class="site-header">
            <nav id="site-navigation" class="navbar">
                <div class="navbar-container">
                    <!-- Logo/Branding -->
                    <div class="navbar-brand">
                        <?php
                        the_custom_logo();
                        if (is_front_page() && is_home()) :
                            ?>
                            <div>
                                <h1 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></h1>
                                <p class="navbar-brand-tagline"><?php bloginfo('description'); ?></p>
                            </div>
                            <?php
                        else :
                            ?>
                            <div>
                                <a class="site-title" href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
                                <p class="navbar-brand-tagline"><?php bloginfo('description'); ?></p>
                            </div>
                            <?php
                        endif;
                        ?>
                    </div><!-- .navbar-brand -->

                    <!-- Mobile Menu Toggle Button -->
                    <button class="navbar-toggler" id="navbar-toggler" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle navigation', 'blog-cms-pro'); ?>">
                        <span class="toggler-icon"></span>
                        <span class="toggler-icon"></span>
                        <span class="toggler-icon"></span>
                    </button>

                    <!-- Main Menu -->
                    <div id="navbar-collapse" class="navbar-collapse">
                        <?php
                        wp_nav_menu(
                            array(
                                'theme_location' => 'header_menu',
                                'menu_id'        => 'primary-menu',
                                'menu_class'     => 'navbar-menu',
                                'container'      => false,
                                'fallback_cb'    => 'blog_cms_pro_default_menu',
                                'depth'          => 2,
                            )
                        );
                        ?>
                    </div><!-- .navbar-collapse -->
                </div><!-- .navbar-container -->
            </nav><!-- #site-navigation -->
        </header><!-- #masthead -->

        <main id="main" class="site-main">

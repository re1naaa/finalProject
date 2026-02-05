<?php
/**
 * Blog + CMS Pro Theme Functions
 *
 * @package Blog_Plus_CMS_Pro
 * @since 1.0
 */

// Include all theme modules
require __DIR__ . '/enqueue-scripts.php';
require __DIR__ . '/theme-support.php';
require __DIR__ . '/menus.php';
require __DIR__ . '/widgets.php';
require __DIR__ . '/custom-post-types.php';
require __DIR__ . '/custom-taxonomies.php';
require __DIR__ . '/inc/wp-query-helpers.php';

/**
 * Add custom body classes
 */
add_filter('body_class', function($classes) {
    $classes[] = 'blog-cms-pro';
    
    // Add class for no sidebar
    if (!is_active_sidebar('sidebar-main')) {
        $classes[] = 'no-sidebar';
    }
    
    return $classes;
});

/**
 * Load theme text domain for translations
 */
add_action('after_setup_theme', function() {
    load_theme_textdomain('blog-cms-pro', get_template_directory() . '/languages');
});

/**
 * Create required pages on theme activation
 */
function blog_cms_pro_create_pages() {
    $pages = array(
        array(
            'post_title'    => 'Blog',
            'post_name'     => 'blog',
            'post_content'  => '',
            'post_type'     => 'page',
            'post_status'   => 'publish',
            'page_template' => 'blog.php'
        ),
        array(
            'post_title'    => 'About Us',
            'post_name'     => 'about',
            'post_content'  => '',
            'post_type'     => 'page',
            'post_status'   => 'publish',
            'page_template' => 'about.php'
        ),
        array(
            'post_title'    => 'Services',
            'post_name'     => 'services',
            'post_content'  => '',
            'post_type'     => 'page',
            'post_status'   => 'publish',
            'page_template' => 'services.php'
        ),
        array(
            'post_title'    => 'Portfolio',
            'post_name'     => 'portfolio',
            'post_content'  => '',
            'post_type'     => 'page',
            'post_status'   => 'publish',
            'page_template' => 'portfolio.php'
        ),
        array(
            'post_title'    => 'Contact',
            'post_name'     => 'contact',
            'post_content'  => '',
            'post_type'     => 'page',
            'post_status'   => 'publish',
            'page_template' => 'contact.php'
        )
    );

    foreach ($pages as $page) {
        // Check if page already exists
        $existing = get_page_by_path($page['post_name']);
        
        if (!$existing) {
            $page_id = wp_insert_post($page);
            
            // Set the page template
            if ($page_id && !is_wp_error($page_id)) {
                update_post_meta($page_id, '_wp_page_template', $page['page_template']);
            }
        }
    }
}

// Create pages when theme is activated or on admin init
add_action('after_setup_theme', 'blog_cms_pro_create_pages');

/**
 * Display breadcrumbs
 */
function blog_cms_pro_breadcrumbs() {
    if (is_front_page() || is_home()) {
        return;
    }

    echo '<nav class="breadcrumbs" aria-label="' . esc_attr__('Breadcrumb', 'blog-cms-pro') . '">';
    echo '<a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'blog-cms-pro') . '</a>';

    if (is_category() || is_single()) {
        echo '<span class="separator">/</span>';
        the_category(', ');
        
        if (is_single()) {
            echo '<span class="separator">/</span>';
            echo '<span class="current">' . esc_html(get_the_title()) . '</span>';
        }
    } elseif (is_page()) {
        echo '<span class="separator">/</span>';
        echo '<span class="current">' . esc_html(get_the_title()) . '</span>';
    } elseif (is_search()) {
        echo '<span class="separator">/</span>';
        echo '<span class="current">' . sprintf(esc_html__('Search Results for: %s', 'blog-cms-pro'), get_search_query()) . '</span>';
    } elseif (is_tag()) {
        echo '<span class="separator">/</span>';
        echo '<span class="current">' . esc_html__('Tag: ', 'blog-cms-pro') . single_tag_title('', false) . '</span>';
    }

    echo '</nav>';
}

/**
 * Display default navigation menu
 */
function blog_cms_pro_default_menu() {
    echo '<ul class="navbar-menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'blog-cms-pro') . '</a></li>';
    
    // Get pages by path - they should be created automatically
    $menu_items = array(
        'blog' => __('Blog', 'blog-cms-pro'),
        'about' => __('About Us', 'blog-cms-pro'),
        'services' => __('Services', 'blog-cms-pro'),
        'portfolio' => __('Portfolio', 'blog-cms-pro'),
        'contact' => __('Contact', 'blog-cms-pro'),
    );
    
    foreach ($menu_items as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page) {
            echo '<li><a href="' . esc_url(get_permalink($page->ID)) . '">' . esc_html($label) . '</a></li>';
        }
    }
    
    echo '</ul>';
}

/**
 * Add reading time estimate to posts
 */
function blog_cms_pro_reading_time() {
    $content = get_post_field('post_content', get_the_ID());
    $word_count = str_word_count(wp_strip_all_tags($content));
    $reading_time = ceil($word_count / 200); // Assumes 200 words per minute
    
    return $reading_time;
}

/**
 * Customize site name display
 * Change this to match your site name preference
 */
add_filter('option_blogname', function($value) {
    // Change the site name to 'Blog'
    return 'Blog';
});

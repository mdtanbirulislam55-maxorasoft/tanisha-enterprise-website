<?php
// Enqueue Parent and Child theme styles
function tanisha_child_enqueue_styles() {
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/assets/css/custom.css', array('parent-style'));
    wp_enqueue_script('child-script', get_stylesheet_directory_uri() . '/assets/js/custom.js', array(), null, true);
}
add_action('wp_enqueue_scripts', 'tanisha_child_enqueue_styles');

// SEO Meta Tags
function tanisha_add_seo_meta_tags() {
    if (is_single() && is_product()) {
        global $product;
        echo '<meta name="description" content="' . esc_attr($product->get_short_description()) . '">';
        echo '<meta property="og:title" content="' . esc_attr(get_the_title()) . '">';
        echo '<meta property="og:description" content="' . esc_attr($product->get_short_description()) . '">';
        echo '<meta property="og:image" content="' . esc_url(wp_get_attachment_url($product->get_image_id())) . '">';
        echo '<meta property="og:type" content="product">';
    } else {
        echo '<meta name="description" content="Tanisha Enterprise - Your trusted partner for agricultural machinery in Bangladesh.">';
        echo '<meta property="og:title" content="Tanisha Enterprise - Agricultural Machinery in Bangladesh">';
        echo '<meta property="og:description" content="We provide the best agricultural and industrial machinery in Bangladesh.">';
        echo '<meta property="og:image" content="' . esc_url(get_stylesheet_directory_uri() . '/assets/images/logo.png') . '">';
        echo '<meta property="og:type" content="website">';
    }
}
add_action('wp_head', 'tanisha_add_seo_meta_tags');

// Add Twitter Card Meta
function tanisha_add_twitter_card_meta() {
    if (is_single() && is_product()) {
        global $product;
        echo '<meta name="twitter:card" content="summary_large_image">';
        echo '<meta name="twitter:title" content="' . esc_attr(get_the_title()) . '">';
        echo '<meta name="twitter:description" content="' . esc_attr($product->get_short_description()) . '">';
        echo '<meta name="twitter:image" content="' . esc_url(wp_get_attachment_url($product->get_image_id())) . '">';
    }
}
add_action('wp_head', 'tanisha_add_twitter_card_meta');

// Canonical URL
function tanisha_add_canonical_url() {
    if (is_single() && is_product()) {
        echo '<link rel="canonical" href="' . esc_url(get_permalink()) . '" />';
    }
}
add_action('wp_head', 'tanisha_add_canonical_url');

// Disable WordPress Version Meta Tag
remove_action('wp_head', 'wp_generator');

// Security Tweaks
function tanisha_security_tweaks() {
    // Disable XML-RPC if not needed
    add_filter('xmlrpc_enabled', '__return_false');
    
    // Disable file editing in admin
    define('DISALLOW_FILE_EDIT', true);
}
add_action('init', 'tanisha_security_tweaks');

// Clean up WooCommerce Queries
function tanisha_optimize_woocommerce_queries($query) {
    if (!is_admin() && $query->is_main_query()) {
        // Add optimizations as needed (e.g., limit fields, caching)
    }
}
add_action('pre_get_posts', 'tanisha_optimize_woocommerce_queries');

// Performance: Defer JavaScript loading
function tanisha_defer_javascript($url) {
    if (is_admin()) {
        return $url;
    }
    if (strpos($url, '.js') !== false) {
        return $url . "' defer";
    }
    return $url;
}
add_filter('clean_url', 'tanisha_defer_javascript', 11, 1);

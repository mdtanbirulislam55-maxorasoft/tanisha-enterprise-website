<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <?php wp_head(); ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Tanisha Enterprise",
        "url": "https://www.tanisha-enterprise.com",
        "logo": "<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/logo.png'); ?>",
        "sameAs": [
            "https://www.facebook.com/tanishaenterprise",
            "https://www.instagram.com/tanishaenterprise",
            "https://www.linkedin.com/company/tanishaenterprise"
        ]
    }
    </script>
    <?php
    if (is_single() && is_product()) {
        global $product;
        echo '<script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Product",
            "name": "' . esc_attr(get_the_title()) . '",
            "image": "' . esc_url(wp_get_attachment_url($product->get_image_id())) . '",
            "description": "' . esc_attr($product->get_short_description()) . '",
            "sku": "' . esc_attr($product->get_sku()) . '",
            "offers": {
                "@type": "Offer",
                "priceCurrency": "BDT",
                "price": "' . esc_attr($product->get_price()) . '",
                "url": "' . esc_url(get_permalink()) . '"
            }
        }
        </script>';
    }
    ?>
</head>
<body <?php body_class(); ?>>
    <header id="masthead" class="site-header">
        <!-- Site Logo and Navigation -->
        <div class="site-branding">
            <a href="<?php echo home_url(); ?>" class="site-logo">
                <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/logo.png'); ?>" alt="Tanisha Enterprise">
                <span class="site-name">Tanisha Enterprise</span><br>
                <span class="site-name-bengali">তানিশা এন্টারপ্রাইজ</span>
            </a>
        </div>
        <!-- Main Navigation Menu -->
        <nav id="site-navigation" class="main-navigation">
            <?php wp_nav_menu( array( 'theme_location' => 'primary' ) ); ?>
        </nav>
    </header>

<?php
/**
 * The template for displaying single product pages
 */
get_header(); ?>

<div class="product-page">
    <div class="product-gallery">
        <?php woocommerce_template_single_title(); ?>
        <div class="product-images">
            <?php
            if (has_post_thumbnail()) {
                the_post_thumbnail('full');
            }
            ?>
        </div>
    </div>

    <div class="product-info">
        <?php
        woocommerce_template_single_price();
        woocommerce_template_single_excerpt();
        woocommerce_template_single_add_to_cart();
        woocommerce_template_single_meta();
        ?>
    </div>
</div>

<?php get_footer(); ?>

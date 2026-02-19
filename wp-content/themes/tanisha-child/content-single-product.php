<?php
/**
 * Template for displaying product details on single product page
 */
global $product;
?>

<div class="product-details">
    <div class="product-title">
        <h1><?php the_title(); ?></h1>
        <div class="product-rating">
            <?php echo wc_get_rating_html($product->get_average_rating(), $product->get_rating_count()); ?>
        </div>
    </div>

    <div class="product-price">
        <span class="current-price"><?php echo $product->get_price_html(); ?></span>
        <?php if ($product->get_regular_price()) : ?>
            <span class="old-price"><?php echo wc_price($product->get_regular_price()); ?></span>
        <?php endif; ?>
    </div>

    <div class="product-short-description">
        <p><?php echo $product->get_short_description(); ?></p>
    </div>

    <div class="product-stock">
        <?php if ($product->is_in_stock()) : ?>
            <span class="stock-status in-stock">In Stock</span>
        <?php else : ?>
            <span class="stock-status out-of-stock">Out of Stock</span>
        <?php endif; ?>
    </div>

    <div class="product-sku">
        <strong>SKU:</strong> <?php echo $product->get_sku(); ?>
    </div>

    <div class="product-brand">
        <strong>Brand:</strong> <?php echo $product->get_attribute('pa_brand'); ?>
    </div>

    <div class="product-warranty">
        <strong>Warranty:</strong> 1 Year
    </div>

    <div class="cta-buttons">
        <?php woocommerce_template_single_add_to_cart(); ?>
        <a href="?add-to-cart=<?php echo get_the_ID(); ?>&action=buy-now" class="buy-now-btn">Buy Now</a>
    </div>
</div>

<!-- Specifications Table -->
<div class="product-specifications">
    <h3>Specifications</h3>
    <table>
        <tr>
            <td>Engine Capacity</td>
            <td><?php echo $product->get_attribute('pa_engine-capacity'); ?></td>
        </tr>
        <tr>
            <td>Power</td>
            <td><?php echo $product->get_attribute('pa_power'); ?></td>
        </tr>
        <!-- Add more rows as necessary -->
    </table>
</div>

<!-- Related Products Section -->
<div class="related-products">
    <h3>Related Products</h3>
    <?php
    $related_products = wc_get_related_products($product->get_id(), 4);
    if ($related_products) :
        foreach ($related_products as $related_product_id) :
            $related_product = wc_get_product($related_product_id);
            echo '<div class="related-product">';
            echo '<a href="' . get_permalink($related_product_id) . '">' . $related_product->get_image() . '</a>';
            echo '<p>' . $related_product->get_name() . '</p>';
            echo '<p>' . $related_product->get_price_html() . '</p>';
            echo '</div>';
        endforeach;
    endif;
    ?>
</div>

<!-- Customer Reviews Section -->
<div class="customer-reviews">
    <h3>Customer Reviews</h3>
    <?php
    comments_template();
    ?>
</div>

<?php
/**
 * Custom WooCommerce Product Card Template
 */
global $product;
?>

<div class="product-card">
    <!-- Product Image with Hover Zoom -->
    <div class="product-image">
        <a href="<?php the_permalink(); ?>">
            <?php echo woocommerce_get_product_thumbnail(); ?>
        </a>
    </div>

    <!-- Product Details -->
    <div class="product-details">
        <h2 class="product-title"><?php the_title(); ?></h2>
        <?php if ($product->get_rating_count()) : ?>
            <div class="product-rating">
                <?php echo wc_get_rating_html($product->get_average_rating()); ?>
            </div>
        <?php endif; ?>

        <!-- Product Price -->
        <p class="product-price">
            <?php if ($product->get_regular_price()) : ?>
                <span class="original-price"><?php echo $product->get_regular_price(); ?></span>
            <?php endif; ?>
            <span class="current-price"><?php echo $product->get_price_html(); ?></span>
        </p>

        <!-- Product Specs -->
        <div class="product-specs">
            <?php if ($product->get_attribute('pa_engine-capacity')) : ?>
                <p><strong>Engine Capacity:</strong> <?php echo $product->get_attribute('pa_engine-capacity'); ?></p>
            <?php endif; ?>
            <?php if ($product->get_attribute('pa_power')) : ?>
                <p><strong>Power:</strong> <?php echo $product->get_attribute('pa_power'); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="product-actions">
        <a href="<?php the_permalink(); ?>" class="view-details-btn">View Details</a>
        <button class="quick-view-btn" data-product-id="<?php echo get_the_ID(); ?>">Quick View</button>
    </div>
</div>

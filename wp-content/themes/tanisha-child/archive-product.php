<?php
/**
 * The template for displaying product archives
 */
get_header(); ?>

<div class="breadcrumb">
    <?php if(function_exists('yoast_breadcrumb')) { yoast_breadcrumb('<p id="breadcrumbs">', '</p>'); } ?>
</div>

<div class="products-grid">
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post();
            wc_get_template_part('content', 'product');
        endwhile;
    else :
        echo 'No products found';
    endif;
    ?>
</div>

<?php get_footer(); ?>

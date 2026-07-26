<?php get_header(); ?>

<main class="rsa-main" role="main">

    <?php
    get_template_part( 'template-parts/inner/page', 'hero', [
        'badge'    => rsa_get( 'rsa_products_archive_badge', __( 'Handcrafted in Silver', 'rudraksh-silver-art' ) ),
        'title'    => rsa_get( 'rsa_products_archive_title', __( 'Our Silver Products', 'rudraksh-silver-art' ) ),
        'subtitle' => rsa_get( 'rsa_products_archive_subtitle', __( 'Browse our complete range of handcrafted silver creations.', 'rudraksh-silver-art' ) ),
    ] );
    ?>

    <?php get_template_part( 'template-parts/pages/products', 'grid', [ 'query' => $GLOBALS['wp_query'] ] ); ?>

</main>

<?php get_footer();

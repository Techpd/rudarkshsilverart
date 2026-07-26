<?php
/**
 * Products page — product grid from rsa_product CPT.
 */
get_header();

while ( have_posts() ) : the_post();
    $hero = rsa_get_page_hero();
    get_template_part( 'template-parts/inner/page', 'hero', [
        'badge'    => rsa_get( 'rsa_products_archive_badge', __( 'Handcrafted in Silver', 'rudraksh-silver-art' ) ),
        'title'    => $hero['title'] ?: rsa_get( 'rsa_products_archive_title', __( 'Our Silver Products', 'rudraksh-silver-art' ) ),
        'subtitle' => $hero['subtitle'] ?: rsa_get( 'rsa_products_archive_subtitle', __( 'Browse our complete range of handcrafted silver creations.', 'rudraksh-silver-art' ) ),
        'bg_url'   => $hero['bg_url'],
    ] );
    ?>
    <main class="rsa-main" role="main">
        <?php if ( get_the_content() ) : ?>
            <section class="pt-5">
                <div class="container">
                    <div class="col-lg-8 mx-auto entry-content text-center mb-4"><?php the_content(); ?></div>
                </div>
            </section>
        <?php endif; ?>
        <?php get_template_part( 'template-parts/pages/products', 'grid' ); ?>
    </main>
    <?php
endwhile;

get_footer();

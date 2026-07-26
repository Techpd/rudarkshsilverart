<?php
/**
 * FAQ page — from rsa_faq CPT.
 */
get_header();

while ( have_posts() ) : the_post();
    $hero = rsa_get_page_hero();
    get_template_part( 'template-parts/inner/page', 'hero', [
        'badge'    => rsa_get( 'rsa_faq_badge', __( 'FAQ', 'rudraksh-silver-art' ) ),
        'title'    => $hero['title'] ?: rsa_get( 'rsa_faq_title', __( 'Frequently Asked Questions', 'rudraksh-silver-art' ) ),
        'subtitle' => $hero['subtitle'] ?: __( 'Everything you need to know about our silver art and process.', 'rudraksh-silver-art' ),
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
        <?php get_template_part( 'template-parts/pages/faq', 'list' ); ?>
    </main>
    <?php
endwhile;

get_footer();

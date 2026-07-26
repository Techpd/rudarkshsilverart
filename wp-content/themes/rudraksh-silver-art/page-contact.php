<?php
/**
 * Contact page — inquiry form + contact details.
 */
get_header();

while ( have_posts() ) : the_post();
    $hero = rsa_get_page_hero();
    get_template_part( 'template-parts/inner/page', 'hero', [
        'badge'    => __( 'We Reply Within 24 Hours', 'rudraksh-silver-art' ),
        'title'    => $hero['title'] ?: __( 'Get In Touch', 'rudraksh-silver-art' ),
        'subtitle' => $hero['subtitle'] ?: __( 'Reach out for enquiries, custom orders, or to visit our workshop in Mathura.', 'rudraksh-silver-art' ),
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
        <?php get_template_part( 'template-parts/pages/inquiry', 'section' ); ?>
    </main>
    <?php
endwhile;

get_footer();

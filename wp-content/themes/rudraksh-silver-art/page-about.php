<?php
/**
 * About page — editable intro + team from CPT.
 */
get_header();

while ( have_posts() ) : the_post();
    $hero = rsa_get_page_hero();
    get_template_part( 'template-parts/inner/page', 'hero', [
        'badge'    => __( 'Est. 1985', 'rudraksh-silver-art' ),
        'title'    => $hero['title'],
        'subtitle' => $hero['subtitle'] ?: __( 'Four decades of passion, precision and reverence for the art of silver.', 'rudraksh-silver-art' ),
        'bg_url'   => $hero['bg_url'],
    ] );
    ?>
    <main class="rsa-main" role="main">
        <?php if ( get_the_content() ) : ?>
            <section class="py-5">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 mx-auto entry-content" data-animation="fade-up">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <?php get_template_part( 'template-parts/homepage/section', 'about' ); ?>
        <?php get_template_part( 'template-parts/pages/team', 'grid' ); ?>
    </main>
    <?php
endwhile;

get_footer();

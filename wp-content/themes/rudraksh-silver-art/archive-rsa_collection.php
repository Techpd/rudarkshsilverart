<?php get_header(); ?>

<main class="rsa-main" role="main">

    <?php
    get_template_part( 'template-parts/inner/page', 'hero', [
        'badge'    => rsa_get( 'rsa_collections_archive_badge', __( 'Curated Collections', 'rudraksh-silver-art' ) ),
        'title'    => rsa_get( 'rsa_collections_archive_title', __( 'Our Collections', 'rudraksh-silver-art' ) ),
        'subtitle' => rsa_get( 'rsa_collections_archive_subtitle', __( 'Silver collections for festivals, weddings, pooja, and corporate gifting.', 'rudraksh-silver-art' ) ),
    ] );
    ?>

    <section style="padding: 80px 0;">
        <div class="container">
            <?php if ( have_posts() ) : ?>
                <div class="row g-4">
                    <?php $i = 0; while ( have_posts() ) : the_post();
                        $pid       = get_the_ID();
                        $highlight = rsa_field( $pid, 'rsa_col_highlight', '' );
                        $img_url   = rsa_collection_card_image_url( $pid, $i );
                    ?>
                        <div class="col-md-6 col-lg-4" data-animation="fade-up">
                            <a href="<?php the_permalink(); ?>" class="rsa-collection-card">
                                <div class="rsa-collection-card__image">
                                    <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php the_title_attribute(); ?>" class="rsa-collection-card__img" loading="lazy">
                                    <div class="rsa-collection-card__overlay"></div>
                                </div>
                                <div class="rsa-collection-card__body">
                                    <h2 class="rsa-collection-card__title"><?php the_title(); ?></h2>
                                    <?php if ( $highlight ) : ?>
                                        <p class="rsa-collection-card__highlight"><?php echo esc_html( $highlight ); ?></p>
                                    <?php elseif ( has_excerpt() ) : ?>
                                        <p class="rsa-collection-card__highlight"><?php echo esc_html( get_the_excerpt() ); ?></p>
                                    <?php endif; ?>
                                    <span class="rsa-collection-card__link"><?php esc_html_e( 'Explore →', 'rudraksh-silver-art' ); ?></span>
                                </div>
                            </a>
                        </div>
                    <?php $i++; endwhile; ?>
                </div>
                <div class="rsa-pagination mt-5">
                    <?php the_posts_pagination( [ 'prev_text' => '←', 'next_text' => '→', 'mid_size' => 2 ] ); ?>
                </div>
            <?php else : ?>
                <p class="text-center py-5"><?php esc_html_e( 'No collections found.', 'rudraksh-silver-art' ); ?></p>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php get_footer();

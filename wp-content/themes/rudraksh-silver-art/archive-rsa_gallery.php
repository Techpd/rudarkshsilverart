<?php get_header(); ?>

<main class="rsa-main" role="main">

    <?php
    get_template_part( 'template-parts/inner/page', 'hero', [
        'badge'    => rsa_get( 'rsa_gallery_archive_badge', __( 'Our Craftsmanship', 'rudraksh-silver-art' ) ),
        'title'    => rsa_get( 'rsa_gallery_archive_title', __( 'Gallery', 'rudraksh-silver-art' ) ),
        'subtitle' => rsa_get( 'rsa_gallery_archive_subtitle', __( 'A glimpse into our workshop, ceremonies, and finished silver masterpieces.', 'rudraksh-silver-art' ) ),
    ] );
    ?>

    <section style="padding: 80px 0;">
        <div class="container">
            <?php if ( have_posts() ) : ?>
                <div class="row g-4">
                    <?php while ( have_posts() ) : the_post();
                        $images  = rsa_get_gallery_images( get_the_ID() );
                        $caption = rsa_field( get_the_ID(), 'rsa_gallery_caption', '' );
                        $event   = rsa_field( get_the_ID(), 'rsa_gallery_event', '' );
                        $cover   = $images[0]['url'] ?? '';
                    ?>
                        <div class="col-md-6 col-lg-4" data-animation="fade-up">
                            <article class="rsa-gallery-card">
                                <?php if ( $cover ) : ?>
                                    <div class="rsa-gallery-card__image">
                                        <img src="<?php echo esc_url( $cover ); ?>" alt="<?php the_title_attribute(); ?>" class="rsa-gallery-card__img" loading="lazy" style="width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:12px;">
                                    </div>
                                <?php endif; ?>
                                <div class="rsa-gallery-card__body mt-3">
                                    <h2 class="h5 mb-1"><?php the_title(); ?></h2>
                                    <?php if ( $event ) : ?>
                                        <p class="text-muted small mb-1"><?php echo esc_html( $event ); ?></p>
                                    <?php endif; ?>
                                    <?php if ( $caption ) : ?>
                                        <p class="mb-0"><?php echo esc_html( $caption ); ?></p>
                                    <?php elseif ( get_the_content() ) : ?>
                                        <div class="entry-content small"><?php the_content(); ?></div>
                                    <?php endif; ?>
                                    <?php if ( count( $images ) > 1 ) : ?>
                                        <div class="d-flex flex-wrap gap-2 mt-3">
                                            <?php foreach ( array_slice( $images, 1, 5 ) as $img ) : ?>
                                                <img src="<?php echo esc_url( $img['sizes']['thumbnail'] ?? $img['url'] ); ?>" alt="" loading="lazy" style="width:64px;height:64px;object-fit:cover;border-radius:8px;">
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </article>
                        </div>
                    <?php endwhile; ?>
                </div>
                <div class="rsa-pagination mt-5">
                    <?php the_posts_pagination( [ 'prev_text' => '←', 'next_text' => '→', 'mid_size' => 2 ] ); ?>
                </div>
            <?php else : ?>
                <p class="text-center py-5"><?php esc_html_e( 'No gallery items yet. Add items under Gallery in the WordPress admin.', 'rudraksh-silver-art' ); ?></p>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php get_footer();

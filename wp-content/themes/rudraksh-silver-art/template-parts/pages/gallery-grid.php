<?php
/**
 * Gallery masonry from rsa_gallery CPT.
 */
$gallery_query = new WP_Query( [
    'post_type'      => 'rsa_gallery',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
] );
?>
<section class="rsa-gallery-page py-5">
    <div class="container">
        <?php if ( $gallery_query->have_posts() ) : ?>
            <div class="row g-4">
                <?php while ( $gallery_query->have_posts() ) : $gallery_query->the_post();
                    $images  = rsa_get_gallery_images( get_the_ID() );
                    $caption = rsa_field( get_the_ID(), 'rsa_gallery_caption', '' );
                    $event   = rsa_field( get_the_ID(), 'rsa_gallery_event', '' );
                ?>
                    <?php if ( ! empty( $images ) ) : ?>
                        <?php foreach ( $images as $img ) : ?>
                            <div class="col-6 col-md-4 col-lg-3" data-animation="fade-up">
                                <figure class="rsa-gallery-item m-0">
                                    <a href="<?php echo esc_url( $img['url'] ); ?>" class="rsa-gallery-item__link" data-lightbox="gallery-page">
                                        <img src="<?php echo esc_url( $img['sizes']['medium'] ?? $img['url'] ); ?>"
                                             alt="<?php echo esc_attr( $img['alt'] ?: get_the_title() ); ?>"
                                             class="rsa-gallery-item__img"
                                             loading="lazy"
                                             style="width:100%;aspect-ratio:1;object-fit:cover;border-radius:12px;">
                                    </a>
                                    <?php if ( $caption || $event ) : ?>
                                        <figcaption class="rsa-gallery-item__caption small mt-2 text-muted">
                                            <?php echo esc_html( $caption ?: $event ); ?>
                                        </figcaption>
                                    <?php endif; ?>
                                </figure>
                            </div>
                        <?php endforeach; ?>
                    <?php elseif ( has_post_thumbnail() ) : ?>
                        <div class="col-6 col-md-4 col-lg-3" data-animation="fade-up">
                            <figure class="rsa-gallery-item m-0">
                                <?php the_post_thumbnail( 'medium_large', [ 'class' => 'rsa-gallery-item__img', 'style' => 'width:100%;aspect-ratio:1;object-fit:cover;border-radius:12px;' ] ); ?>
                                <?php if ( $caption || get_the_title() ) : ?>
                                    <figcaption class="rsa-gallery-item__caption small mt-2"><?php echo esc_html( $caption ?: get_the_title() ); ?></figcaption>
                                <?php endif; ?>
                            </figure>
                        </div>
                    <?php endif; ?>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        <?php else : ?>
            <p class="text-center py-5"><?php esc_html_e( 'No gallery images yet. Add items under Gallery in the WordPress admin.', 'rudraksh-silver-art' ); ?></p>
        <?php endif; ?>
    </div>
</section>

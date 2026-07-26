<?php
/**
 * Testimonials grid/slider from rsa_testimonial CPT.
 */
$testimonials = new WP_Query( [
    'post_type'      => 'rsa_testimonial',
    'posts_per_page' => 20,
    'post_status'    => 'publish',
] );
if ( ! $testimonials->have_posts() ) {
    return;
}
?>
<section class="rsa-testimonials py-5">
    <div class="container">
        <div class="swiper rsa-testimonial-slider" data-animation="fade-up">
            <div class="swiper-wrapper">
                <?php while ( $testimonials->have_posts() ) : $testimonials->the_post();
                    $pid      = get_the_ID();
                    $rating   = (int) rsa_field( $pid, 'rsa_testi_rating', 5 ) ?: 5;
                    $location = rsa_field( $pid, 'rsa_testi_location', '' );
                    $product  = rsa_field( $pid, 'rsa_testi_product', '' );
                    $quote    = get_the_content() ?: get_the_excerpt();
                ?>
                    <div class="swiper-slide">
                        <div class="rsa-testimonial-card">
                            <div class="rsa-testimonial-card__stars" aria-label="<?php echo esc_attr( (string) $rating ); ?> stars">
                                <?php echo esc_html( str_repeat( '★', $rating ) . str_repeat( '☆', 5 - $rating ) ); ?>
                            </div>
                            <blockquote class="rsa-testimonial-card__text">
                                "<?php echo esc_html( wp_strip_all_tags( $quote ) ); ?>"
                            </blockquote>
                            <div class="rsa-testimonial-card__author">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <div class="rsa-testimonial-card__avatar">
                                        <?php the_post_thumbnail( 'thumbnail', [ 'class' => 'rsa-testimonial-card__avatar-img' ] ); ?>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <strong class="rsa-testimonial-card__name"><?php the_title(); ?></strong>
                                    <?php if ( $location ) : ?>
                                        <span class="rsa-testimonial-card__location"><?php echo esc_html( $location ); ?></span>
                                    <?php endif; ?>
                                    <?php if ( $product ) : ?>
                                        <span class="rsa-testimonial-card__product"><?php echo esc_html( $product ); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

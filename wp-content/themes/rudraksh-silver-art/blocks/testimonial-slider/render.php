<?php
$section_title    = $attributes['sectionTitle']    ?? 'What Our Clients Say';
$section_subtitle = $attributes['sectionSubtitle'] ?? '';
$posts_per_page   = absint( $attributes['postsPerPage'] ?? 10 );
$autoplay         = $attributes['autoplay']         ?? true;
$autoplay_delay   = absint( $attributes['autoplayDelay'] ?? 4000 );
$show_rating      = $attributes['showRating']       ?? true;
$bg_color         = $attributes['bgColor']          ?? '#fdfaf5';
$pt               = $attributes['paddingTop']        ?? '80px';
$pb               = $attributes['paddingBottom']     ?? '80px';

$testimonials = new WP_Query( [
    'post_type'      => 'rsa_testimonial',
    'posts_per_page' => $posts_per_page,
    'post_status'    => 'publish',
    'meta_key'       => 'rsa_testi_featured',
    'orderby'        => 'menu_order date',
    'order'          => 'ASC',
] );

if ( ! $testimonials->have_posts() ) return;

$slider_id = 'testi-' . wp_unique_id();
$swiper_opts = wp_json_encode( [
    'loop'       => true,
    'autoplay'   => $autoplay ? [ 'delay' => $autoplay_delay, 'disableOnInteraction' => false ] : false,
    'slidesPerView' => 1,
    'spaceBetween'  => 30,
    'breakpoints'   => [
        768  => [ 'slidesPerView' => 2 ],
        1200 => [ 'slidesPerView' => 3 ],
    ],
    'pagination' => [ 'el' => "#{$slider_id} .swiper-pagination", 'clickable' => true ],
    'navigation' => [ 'nextEl' => "#{$slider_id} .swiper-button-next", 'prevEl' => "#{$slider_id} .swiper-button-prev" ],
] );
?>
<section
    id="<?php echo esc_attr( $slider_id ); ?>"
    class="rsa-testimonial-slider wp-block-rudraksh-testimonial-slider"
    style="background-color:<?php echo esc_attr( $bg_color ); ?>;padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;"
    data-swiper='<?php echo esc_attr( $swiper_opts ); ?>'
>
    <div class="container">
        <div class="rsa-section-header text-center" data-animation="fade-up">
            <?php if ( $section_title ) : ?>
                <h2 class="rsa-section-title"><?php echo wp_kses_post( $section_title ); ?></h2>
            <?php endif; ?>
            <?php if ( $section_subtitle ) : ?>
                <p class="rsa-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p>
            <?php endif; ?>
            <span class="rsa-section-divider" aria-hidden="true"></span>
        </div>

        <div class="swiper rsa-testimonial-swiper" data-animation="fade-up" data-delay="100">
            <div class="swiper-wrapper">
                <?php while ( $testimonials->have_posts() ) : $testimonials->the_post();
                    $author   = get_field( 'rsa_testi_author' );
                    $location = get_field( 'rsa_testi_location' );
                    $rating   = (int) get_field( 'rsa_testi_rating' );
                    $product  = get_field( 'rsa_testi_product' );
                ?>
                <div class="swiper-slide">
                    <blockquote class="rsa-testimonial-card">
                        <?php if ( $show_rating && $rating ) : ?>
                            <div class="rsa-testimonial-card__stars" aria-label="<?php echo esc_attr( $rating ); ?> out of 5 stars">
                                <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                                    <span class="rsa-star <?php echo $i <= $rating ? 'rsa-star--filled' : ''; ?>" aria-hidden="true">★</span>
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>

                        <p class="rsa-testimonial-card__text"><?php echo wp_kses_post( get_the_content() ?: get_the_excerpt() ); ?></p>

                        <footer class="rsa-testimonial-card__footer">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="rsa-testimonial-card__avatar">
                                    <?php the_post_thumbnail( 'thumbnail', [ 'class' => 'rsa-testimonial-card__avatar-img', 'loading' => 'lazy' ] ); ?>
                                </div>
                            <?php else : ?>
                                <div class="rsa-testimonial-card__avatar rsa-testimonial-card__avatar--initials" aria-hidden="true">
                                    <?php echo esc_html( strtoupper( substr( $author ?? 'A', 0, 1 ) ) ); ?>
                                </div>
                            <?php endif; ?>
                            <div class="rsa-testimonial-card__author-info">
                                <cite class="rsa-testimonial-card__author"><?php echo esc_html( $author ?? get_the_title() ); ?></cite>
                                <?php if ( $location ) : ?>
                                    <span class="rsa-testimonial-card__location"><?php echo esc_html( $location ); ?></span>
                                <?php endif; ?>
                                <?php if ( $product ) : ?>
                                    <span class="rsa-testimonial-card__product"><?php echo esc_html( $product ); ?></span>
                                <?php endif; ?>
                            </div>
                        </footer>
                    </blockquote>
                </div>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
            <div class="swiper-pagination"></div>
            <button class="swiper-button-prev" aria-label="<?php esc_attr_e( 'Previous', 'rudraksh-silver-art' ); ?>"></button>
            <button class="swiper-button-next" aria-label="<?php esc_attr_e( 'Next', 'rudraksh-silver-art' ); ?>"></button>
        </div>
    </div>
</section>

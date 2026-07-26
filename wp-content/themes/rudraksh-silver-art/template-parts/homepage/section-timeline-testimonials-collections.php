<?php
/**
 * Homepage: Process Timeline + Testimonials + Collections
 */

/* ── Process Timeline ────────────────────────────────────────── */
if ( rsa_section_enabled( 'process' ) ) :
$badge = rsa_get( 'rsa_process_badge', 'Our Process' );
$title = rsa_get( 'rsa_process_title', 'How We Create Your Silver Masterpiece' );
$steps = [];
for ( $i = 1; $i <= 5; $i++ ) {
    $t = rsa_get( "rsa_step{$i}_title", '' );
    if ( $t ) $steps[] = [ 'title' => $t, 'desc' => rsa_get( "rsa_step{$i}_desc", '' ) ];
}
if ( $steps ) :
$process_bg = rsa_section_image( 'rsa_process_bg_image' );
?>
<section class="rsa-process<?php echo $process_bg ? ' rsa-process--has-bg' : ''; ?>">
    <?php if ( $process_bg ) : ?>
    <div class="rsa-process__bg" aria-hidden="true">
        <?php
        rsa_responsive_img( [
            'src'     => $process_bg,
            'alt'     => '',
            'class'   => 'rsa-process__bg-img',
            'loading' => 'lazy',
            'sizes'   => '100vw',
        ] );
        ?>
    </div>
    <?php endif; ?>
    <div class="container">
        <?php rsa_section_header( $badge, $title ); ?>
        <div class="rsa-timeline">
            <?php foreach ( $steps as $i => $step ) : ?>
                <div class="rsa-timeline__item" data-animation="fade-up" data-delay="<?php echo $i * 100; ?>">
                    <div class="rsa-timeline__number"><?php echo $i + 1; ?></div>
                    <div class="rsa-timeline__content">
                        <h3 class="rsa-timeline__title"><?php echo esc_html( $step['title'] ); ?></h3>
                        <p class="rsa-timeline__desc"><?php echo esc_html( $step['desc'] ); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; endif; ?>

<?php
/* ── Testimonials ────────────────────────────────────────────── */
if ( rsa_section_enabled( 'testimonials' ) ) :
$testimonials = new WP_Query( [
    'post_type'      => 'rsa_testimonial',
    'posts_per_page' => 8,
    'post_status'    => 'publish',
] );
if ( $testimonials->have_posts() ) :
?>
<section class="rsa-testimonials">
    <div class="container">
        <?php rsa_section_header(
            rsa_get( 'rsa_testimonials_badge', 'Happy Customers' ),
            rsa_get( 'rsa_testimonials_title', 'What Our Families Say' ),
            '',
            'center'
        ); ?>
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
<?php endif; endif; ?>

<?php
/* ── Collections ─────────────────────────────────────────────── */
if ( rsa_section_enabled( 'collections' ) ) :
$collections = new WP_Query( [
    'post_type'      => 'rsa_collection',
    'posts_per_page' => 6,
    'post_status'    => 'publish',
] );
if ( $collections->have_posts() ) :
?>
<section class="rsa-collections">
    <div class="container">
        <?php rsa_section_header(
            rsa_get( 'rsa_collections_badge', 'Collections' ),
            rsa_get( 'rsa_collections_title', 'Explore Our Collections' ),
            rsa_get( 'rsa_collections_subtitle', 'Curated silver collections for every occasion.' )
        ); ?>
        <div class="row g-4">
            <?php $i = 0; while ( $collections->have_posts() ) : $collections->the_post();
                $pid       = get_the_ID();
                $highlight = rsa_field( $pid, 'rsa_col_highlight', '' );
                $img_url   = rsa_collection_card_image_url( $pid, $i );
            ?>
                <div class="col-md-6 col-lg-4" data-animation="fade-up" data-delay="<?php echo ( $i % 3 ) * 100; ?>">
                    <a href="<?php the_permalink(); ?>" class="rsa-collection-card">
                        <div class="rsa-collection-card__image">
                            <?php if ( $img_url ) : ?>
                                <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php the_title_attribute(); ?>" class="rsa-collection-card__img" loading="lazy">
                            <?php else : ?>
                                <div class="rsa-collection-card__placeholder" aria-hidden="true">✦</div>
                            <?php endif; ?>
                            <div class="rsa-collection-card__overlay"></div>
                        </div>
                        <div class="rsa-collection-card__body">
                            <h3 class="rsa-collection-card__title"><?php the_title(); ?></h3>
                            <?php if ( $highlight ) : ?>
                                <p class="rsa-collection-card__highlight"><?php echo esc_html( $highlight ); ?></p>
                            <?php endif; ?>
                            <span class="rsa-collection-card__link"><?php esc_html_e( 'Explore →', 'rudraksh-silver-art' ); ?></span>
                        </div>
                    </a>
                </div>
            <?php $i++; endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>
<?php endif; endif; ?>

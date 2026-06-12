<?php
$section_title    = $attributes['sectionTitle']    ?? 'Our Gallery';
$section_subtitle = $attributes['sectionSubtitle'] ?? '';
$bg_color         = $attributes['bgColor']         ?? '';
$pt               = $attributes['paddingTop']       ?? '80px';
$pb               = $attributes['paddingBottom']    ?? '80px';

$gallery_items = new WP_Query( [
    'post_type'      => 'rsa_gallery',
    'posts_per_page' => 12,
    'post_status'    => 'publish',
] );
if ( ! $gallery_items->have_posts() ) return;
?>
<section class="rsa-gallery wp-block-rudraksh-gallery-masonry"
    style="<?php echo $bg_color ? 'background-color:' . esc_attr( $bg_color ) . ';' : ''; ?>padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;">
    <div class="container">
        <div class="rsa-section-header text-center" data-animation="fade-up">
            <h2 class="rsa-section-title"><?php echo wp_kses_post( $section_title ); ?></h2>
            <?php if ( $section_subtitle ) : ?><p class="rsa-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p><?php endif; ?>
            <span class="rsa-section-divider"></span>
        </div>
        <div class="rsa-gallery-masonry" data-animation="fade-up" data-delay="100">
            <?php while ( $gallery_items->have_posts() ) : $gallery_items->the_post();
                $images = get_field( 'rsa_gallery_images' ) ?: [];
                $caption = get_field( 'rsa_gallery_caption' ) ?: get_the_title();
                $first_img = $images[0] ?? null;
                $full_url  = $first_img['url'] ?? '';
                $thumb_url = $first_img['sizes']['rsa-gallery'] ?? $full_url;
                if ( ! $thumb_url && has_post_thumbnail() ) {
                    $thumb_url = get_the_post_thumbnail_url( null, 'rsa-gallery' );
                    $full_url  = get_the_post_thumbnail_url( null, 'full' );
                }
                if ( ! $thumb_url ) continue;
            ?>
            <div class="rsa-gallery-masonry__item" data-animation="zoom-in">
                <a href="<?php echo esc_url( $full_url ); ?>" class="rsa-gallery-link" data-lightbox="gallery" aria-label="<?php echo esc_attr( $caption ); ?>">
                    <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $caption ); ?>" loading="lazy" class="rsa-gallery-masonry__img">
                    <div class="rsa-gallery-masonry__overlay" aria-hidden="true">
                        <span class="rsa-gallery-masonry__zoom">+</span>
                    </div>
                </a>
            </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

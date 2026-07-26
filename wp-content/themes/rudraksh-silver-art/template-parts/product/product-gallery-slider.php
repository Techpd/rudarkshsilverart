<?php
/**
 * Product gallery — main slider, hover lens, and synced thumbnail strip.
 *
 * @var array $args { product_id?: int }
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$product_id = (int) ( $args['product_id'] ?? get_the_ID() );
$images     = rsa_get_product_slider_images( $product_id );
$title      = get_the_title( $product_id );

if ( empty( $images ) ) {
    echo rsa_product_placeholder_html( $title, 'rsa-single-product__placeholder' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    return;
}

$multiple = count( $images ) > 1;
?>
<div class="rsa-product-gallery" data-product-gallery>
    <div class="rsa-product-gallery__stage">
        <div class="swiper rsa-product-gallery__main">
            <div class="swiper-wrapper">
                <?php foreach ( $images as $i => $image ) : ?>
                    <div class="swiper-slide">
                        <div class="rsa-product-gallery__slide-inner">
                            <div class="swiper-zoom-container rsa-product-gallery__zoom">
                                <img
                                    src="<?php echo esc_url( $image['url'] ); ?>"
                                    data-full="<?php echo esc_url( $image['full'] ); ?>"
                                    alt="<?php echo esc_attr( $image['alt'] ); ?>"
                                    <?php echo 0 === $i ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"'; ?>
                                    decoding="async"
                                >
                            </div>
                            <div class="rsa-product-gallery__lens" hidden aria-hidden="true"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ( $multiple ) : ?>
                <button type="button" class="swiper-button-prev rsa-product-gallery__nav rsa-product-gallery__nav--prev" aria-label="<?php esc_attr_e( 'Previous image', 'rudraksh-silver-art' ); ?>"></button>
                <button type="button" class="swiper-button-next rsa-product-gallery__nav rsa-product-gallery__nav--next" aria-label="<?php esc_attr_e( 'Next image', 'rudraksh-silver-art' ); ?>"></button>
            <?php endif; ?>
        </div>

        <p class="rsa-product-gallery__hint">
            <?php esc_html_e( 'Hover to magnify · Tap to zoom · Swipe thumbnails below', 'rudraksh-silver-art' ); ?>
        </p>
    </div>

    <?php if ( $multiple ) : ?>
        <div class="swiper rsa-product-gallery__thumbs">
            <div class="swiper-wrapper">
                <?php foreach ( $images as $i => $image ) : ?>
                    <div class="swiper-slide">
                        <button
                            type="button"
                            class="rsa-product-gallery__thumb-btn"
                            aria-label="<?php echo esc_attr( sprintf( __( 'Show image %d', 'rudraksh-silver-art' ), $i + 1 ) ); ?>"
                        >
                            <img
                                src="<?php echo esc_url( $image['thumb'] ); ?>"
                                alt="<?php echo esc_attr( $image['alt'] ); ?>"
                                loading="lazy"
                                decoding="async"
                            >
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

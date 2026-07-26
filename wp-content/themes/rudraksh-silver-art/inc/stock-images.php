<?php
/**
 * Bundled premium stock imagery + responsive image helpers.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * All bundled stock image paths keyed by identifier.
 *
 * @return array<string, string>
 */
function rsa_stock_image_map(): array {
    $base = RSA_URI . '/assets/images';

    return [
        // Hero swiper (5 slides)
        'hero-bg-1'          => $base . '/hero/hero-bg-1.jpg',
        'hero-bg-2'          => $base . '/hero/hero-bg-2.jpg',
        'hero-bg-3'          => $base . '/hero/hero-bg-3.jpg',
        'hero-bg-4'          => $base . '/hero/hero-bg-4.jpg',
        'hero-bg-5'          => $base . '/hero/hero-bg-5.jpg',
        'hero-product-1'     => $base . '/hero/hero-product-1.jpg',
        'hero-product-2'     => $base . '/hero/hero-product-2.jpg',
        'hero-product-3'     => $base . '/hero/hero-product-3.jpg',
        'hero-product-4'     => $base . '/hero/hero-product-4.jpg',
        'hero-product-5'     => $base . '/hero/hero-product-5.jpg',
        // About
        'about-artisan'      => $base . '/about/about-artisan.jpg',
        'about-workshop'     => $base . '/about/about-workshop.jpg',
        // Sections
        'cta-bg'             => $base . '/sections/cta-bg.jpg',
        'process-bg'         => $base . '/sections/process-bg.jpg',
        'stats-bg'           => $base . '/sections/stats-bg.jpg',
        'collection-1'       => $base . '/sections/collection-1.jpg',
        'collection-2'       => $base . '/sections/collection-2.jpg',
        'collection-3'       => $base . '/sections/collection-3.jpg',
        // Collections (by slug)
        'col-navratri'       => $base . '/collections/navratri.jpg',
        'col-wedding'        => $base . '/collections/wedding.jpg',
        'col-corporate'      => $base . '/collections/corporate.jpg',
        'col-pooja'          => $base . '/collections/pooja.jpg',
        'col-festival'       => $base . '/collections/festival.jpg',
        // Product category tab images
        'prod-silver-idols'          => $base . '/products/silver-idols.jpg',
        'prod-religious-artifacts'   => $base . '/products/religious-artifacts.jpg',
        'prod-pooja-items'           => $base . '/products/pooja-items.jpg',
        'prod-silver-gifts'          => $base . '/products/silver-gifts.jpg',
        'prod-decorative-silver'     => $base . '/products/decorative-silver.jpg',
        'prod-customised-silver'     => $base . '/products/customised-silver.jpg',
        'prod-silver-idols-alt'      => $base . '/products/silver-idols-alt.jpg',
        'col-festival-alt'           => $base . '/collections/collection-festival-alt.jpg',
    ];
}

/**
 * Theme stock image URL by key.
 */
function rsa_stock_image( string $key ): string {
    $map = rsa_stock_image_map();
    $url = $map[ $key ] ?? '';

    return apply_filters( 'rsa_stock_image', $url, $key );
}

/**
 * Section image — Customizer / Media Library only (no theme asset fallback).
 */
function rsa_section_image( string $customizer_key, string $stock_key = '' ): string {
    unset( $stock_key );

    $custom = rsa_get( $customizer_key, '' );
    if ( function_exists( 'rsa_resolve_image_url' ) ) {
        $url = rsa_resolve_image_url( $custom );
        if ( $url ) {
            return $url;
        }
    } elseif ( $custom && is_string( $custom ) ) {
        return $custom;
    }

    return '';
}

/**
 * Default about-section images when Customizer values are empty.
 *
 * @return array{primary: string, secondary: string}
 */
function rsa_get_about_images(): array {
    return [
        'primary'   => rsa_section_image( 'rsa_about_image1' ),
        'secondary' => rsa_section_image( 'rsa_about_image2' ),
    ];
}

/**
 * Collection card stock image (cycles 1–3 by index).
 */
function rsa_collection_stock_image( int $index ): string {
    $keys = [ 'collection-1', 'collection-2', 'collection-3' ];
    $key  = $keys[ $index % 3 ];

    return rsa_stock_image( $key );
}

/**
 * Collection stock image keyed by post slug.
 */
function rsa_collection_image_url( int $post_id, int $fallback_index = 0 ): string {
    $slug_map = [
        'navratri-special-collection'    => 'col-navratri',
        'wedding-trousseau-silver'       => 'col-wedding',
        'corporate-gifting-solutions'    => 'col-corporate',
        'housewarming-pooja-essentials'  => 'col-pooja',
        'festival-limited-editions'      => 'col-festival',
        'diwali-illuminations-collection' => 'col-festival-alt',
    ];

    $slug = get_post_field( 'post_name', $post_id );
    $key  = $slug_map[ $slug ] ?? '';

    if ( $key && rsa_stock_image( $key ) ) {
        return rsa_stock_image( $key );
    }

    return rsa_collection_stock_image( $fallback_index );
}

/**
 * Product stock image by primary product category (filter tabs).
 */
function rsa_product_stock_image( int $product_id ): string {
    $terms = wp_get_post_terms( $product_id, 'rsa_product_cat', [ 'fields' => 'slugs' ] );
    $slug  = is_array( $terms ) && ! empty( $terms ) ? $terms[0] : '';

    $key_map = [
        'silver-idols'         => 'prod-silver-idols',
        'religious-artifacts'  => 'prod-religious-artifacts',
        'pooja-items'          => 'prod-pooja-items',
        'silver-gifts'         => 'prod-silver-gifts',
        'decorative-silver'    => 'prod-decorative-silver',
        'customised-silver'    => 'prod-customised-silver',
    ];

    $key = $key_map[ $slug ] ?? 'prod-silver-idols';

    return rsa_stock_image( $key ) ?: rsa_stock_image( 'hero-product-1' );
}

/**
 * Whether the featured image is an AI/placeholder graphic.
 */
function rsa_is_placeholder_thumbnail( int $post_id ): bool {
    $thumb_id = get_post_thumbnail_id( $post_id );
    if ( ! $thumb_id ) {
        return false;
    }

    $file = get_attached_file( $thumb_id );
    if ( ! $file ) {
        return false;
    }

    return (bool) preg_match( '/(?:^cat-|placeholder|^prod-|category-)/i', basename( $file ) );
}

/**
 * Render product card image — featured image, gallery, or category image from the dashboard.
 */
function rsa_product_card_image( int $product_id, string $title = '' ): void {
    $permalink = get_permalink( $product_id );
    $title     = $title ?: get_the_title( $product_id );
    $image     = rsa_get_product_card_image( $product_id );

    if ( $image['attachment_id'] ) {
        echo '<a href="' . esc_url( $permalink ) . '" tabindex="-1" aria-hidden="true">';
        echo wp_get_attachment_image( $image['attachment_id'], 'rsa-product', false, [
            'class'   => 'rsa-product-card__image',
            'loading' => 'lazy',
            'alt'     => $image['alt'],
        ] );
        echo '</a>';
        return;
    }

    if ( $image['url'] ) {
        echo '<a href="' . esc_url( $permalink ) . '" tabindex="-1" aria-hidden="true">';
        rsa_responsive_img( [
            'src'     => $image['url'],
            'alt'     => $image['alt'] ?: $title,
            'class'   => 'rsa-product-card__image',
            'loading' => 'lazy',
            'sizes'   => '(max-width: 767px) 100vw, (max-width: 1199px) 50vw, 33vw',
        ] );
        echo '</a>';
        return;
    }

    echo rsa_product_placeholder_html( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Whether a collection should use bundled stock photography.
 */
function rsa_collection_use_stock_image( int $post_id ): bool {
    if ( has_post_thumbnail( $post_id ) && ! rsa_is_placeholder_thumbnail( $post_id ) ) {
        return false;
    }

    if ( function_exists( 'rsa_field' ) && function_exists( 'rsa_resolve_image_url' ) ) {
        $banner = rsa_resolve_image_url( rsa_field( $post_id, 'rsa_col_banner', '' ), 'rsa-wide' );
        return '' === $banner;
    }

    return true;
}

/**
 * Output a responsive stock/theme image tag.
 *
 * @param array<string, mixed> $args
 */
function rsa_responsive_img( array $args ): void {
    $src     = $args['src'] ?? '';
    $alt     = $args['alt'] ?? '';
    $class   = $args['class'] ?? '';
    $loading = $args['loading'] ?? 'lazy';
    $sizes   = $args['sizes'] ?? '100vw';
    $priority = ! empty( $args['priority'] );

    if ( ! $src ) {
        return;
    }

    $attrs = [
        'src'      => esc_url( $src ),
        'alt'      => esc_attr( $alt ),
        'class'    => esc_attr( $class ),
        'loading'  => esc_attr( $loading ),
        'decoding' => 'async',
        'sizes'    => esc_attr( $sizes ),
    ];

    if ( $priority ) {
        $attrs['fetchpriority'] = 'high';
    }

    $attr_str = '';
    foreach ( $attrs as $name => $value ) {
        if ( '' !== $value ) {
            $attr_str .= sprintf( ' %s="%s"', $name, $value );
        }
    }

    echo '<img' . $attr_str . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Elegant product placeholder when no featured image is set.
 */
function rsa_product_placeholder_html( string $title = '', string $class = 'rsa-product-card__placeholder' ): string {
    $label = $title ? esc_html( $title ) : esc_html__( 'Silver Art', 'rudraksh-silver-art' );

    return sprintf(
        '<div class="%s" aria-hidden="true"><span class="%s__icon">✦</span><span class="%s__label">%s</span></div>',
        esc_attr( $class ),
        esc_attr( $class ),
        esc_attr( $class ),
        $label
    );
}

/**
 * Collection card image placeholder using stock photography.
 */
function rsa_collection_image_html( int $index, string $title = '', int $post_id = 0 ): string {
    $src = $post_id ? rsa_collection_image_url( $post_id, $index ) : rsa_collection_stock_image( $index );
    $alt = $title ?: __( 'Silver collection', 'rudraksh-silver-art' );

    ob_start();
    ?>
    <div class="rsa-collection-card__image">
        <?php
        rsa_responsive_img( [
            'src'     => $src,
            'alt'     => $alt,
            'class'   => 'rsa-collection-card__img',
            'loading' => 'lazy',
            'sizes'   => '(max-width: 767px) 100vw, (max-width: 1199px) 50vw, 33vw',
        ] );
        ?>
        <div class="rsa-collection-card__overlay"></div>
    </div>
    <?php
    return ob_get_clean();
}

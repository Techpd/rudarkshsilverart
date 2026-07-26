<?php
/**
 * Unified CPT / option field helpers — ACF, post meta, and Customizer.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/** Meta key aliases (legacy keys → canonical). */
function rsa_field_aliases(): array {
    return [
        'rsa_testimonial_rating'  => 'rsa_testi_rating',
        'rsa_testimonial_location'  => 'rsa_testi_location',
        'rsa_testimonial_product'   => 'rsa_testi_product',
        'rsa_testimonial_author'    => 'rsa_testi_author',
        'rsa_phone_number'          => 'rsa_phone',
        'rsa_whatsapp_number'       => 'rsa_whatsapp',
        'rsa_email_address'         => 'rsa_email',
        'rsa_office_address'        => 'rsa_address',
        'rsa_business_hours'        => 'rsa_hours',
    ];
}

/**
 * Get a post field from ACF or native post meta.
 */
function rsa_field( int $post_id, string $key, mixed $default = '' ): mixed {
    if ( function_exists( 'get_field' ) ) {
        $acf = get_field( $key, $post_id );
        if ( null !== $acf && false !== $acf && '' !== $acf ) {
            return $acf;
        }
    }

    $meta = get_post_meta( $post_id, $key, true );
    if ( '' !== $meta && null !== $meta ) {
        return $meta;
    }

    $aliases = rsa_field_aliases();
    if ( isset( $aliases[ $key ] ) ) {
        $alt = get_post_meta( $post_id, $aliases[ $key ], true );
        if ( '' !== $alt && null !== $alt ) {
            return $alt;
        }
    }

    foreach ( $aliases as $legacy => $canonical ) {
        if ( $canonical === $key ) {
            $legacy_val = get_post_meta( $post_id, $legacy, true );
            if ( '' !== $legacy_val && null !== $legacy_val ) {
                return $legacy_val;
            }
        }
    }

    return $default;
}

/**
 * Resolve Customizer / ACF / attachment ID / URL to a public image URL.
 */
function rsa_resolve_image_url( mixed $value, string $size = 'full' ): string {
    if ( empty( $value ) ) {
        return '';
    }

    if ( is_numeric( $value ) ) {
        $url = wp_get_attachment_image_url( (int) $value, $size );
        return $url ?: '';
    }

    if ( is_array( $value ) ) {
        if ( ! empty( $value['url'] ) ) {
            return (string) $value['url'];
        }
        if ( ! empty( $value['ID'] ) ) {
            $url = wp_get_attachment_image_url( (int) $value['ID'], $size );
            return $url ?: '';
        }
    }

    if ( is_string( $value ) ) {
        $value = trim( $value );
        if ( filter_var( $value, FILTER_VALIDATE_URL ) ) {
            return $value;
        }
        if ( str_starts_with( $value, '/' ) ) {
            return home_url( $value );
        }
        if ( ctype_digit( $value ) ) {
            $url = wp_get_attachment_image_url( (int) $value, $size );
            return $url ?: '';
        }
    }

    return '';
}

/**
 * Customizer / theme-mod image from Media Library only.
 */
function rsa_theme_image_url( string $theme_mod_key, string $stock_key = '', string $size = 'full' ): string {
    unset( $stock_key );

    return rsa_resolve_image_url( rsa_get( $theme_mod_key, '' ), $size );
}

/**
 * Collection card image URL — featured image or ACF banner from the dashboard.
 */
function rsa_collection_card_image_url( int $post_id, int $index = 0 ): string {
    unset( $index );

    if ( has_post_thumbnail( $post_id ) ) {
        $attachment_id = (int) get_post_thumbnail_id( $post_id );
        if ( function_exists( 'rsa_is_media_attachment' ) && rsa_is_media_attachment( $attachment_id ) ) {
            $url = get_the_post_thumbnail_url( $post_id, 'rsa-wide' );
            if ( $url ) {
                return $url;
            }
        }
    }

    $banner = rsa_field( $post_id, 'rsa_col_banner', '' );
    $url    = rsa_resolve_image_url( $banner, 'rsa-wide' );

    return $url ?: '';
}

/**
 * Normalize ACF gallery, attachment IDs, or comma-separated IDs to image arrays.
 *
 * @return array<int, array{url: string, alt: string, sizes: array<string, string>}>
 */
function rsa_normalize_gallery( mixed $raw ): array {
    $images = [];

    if ( empty( $raw ) ) {
        return $images;
    }

    if ( is_string( $raw ) ) {
        $raw = array_filter( array_map( 'absint', explode( ',', $raw ) ) );
    }

    if ( is_numeric( $raw ) ) {
        $raw = [ (int) $raw ];
    }

    if ( is_array( $raw ) ) {
        foreach ( $raw as $item ) {
            if ( is_array( $item ) && ! empty( $item['url'] ) ) {
                $images[] = [
                    'id'    => (int) ( $item['ID'] ?? 0 ),
                    'url'   => (string) $item['url'],
                    'alt'   => (string) ( $item['alt'] ?? '' ),
                    'sizes' => is_array( $item['sizes'] ?? null ) ? $item['sizes'] : [],
                ];
                continue;
            }

            $id = is_numeric( $item ) ? (int) $item : (int) ( $item['ID'] ?? 0 );
            if ( ! $id ) {
                continue;
            }
            $url = wp_get_attachment_image_url( $id, 'full' );
            if ( ! $url ) {
                continue;
            }
            $images[] = [
                'id'    => $id,
                'url'   => $url,
                'alt'   => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
                'sizes' => [
                    'thumbnail' => wp_get_attachment_image_url( $id, 'thumbnail' ) ?: $url,
                    'medium'    => wp_get_attachment_image_url( $id, 'medium' ) ?: $url,
                ],
            ];
        }
    }

    return $images;
}

/** Product gallery from ACF or native meta. */
function rsa_get_product_gallery( int $post_id ): array {
    $acf = rsa_field( $post_id, 'rsa_product_gallery', [] );
    if ( ! empty( $acf ) ) {
        return rsa_normalize_gallery( $acf );
    }
    $ids = rsa_field( $post_id, 'rsa_product_gallery_ids', '' );
    return rsa_normalize_gallery( $ids );
}

/** Product features repeater — ACF array or empty. */
function rsa_get_product_features( int $post_id ): array {
    $features = rsa_field( $post_id, 'rsa_product_features', [] );
    return is_array( $features ) ? $features : [];
}

/** Product specs repeater — ACF array or empty. */
function rsa_get_product_specs( int $post_id ): array {
    $specs = rsa_field( $post_id, 'rsa_product_specs', [] );
    return is_array( $specs ) ? $specs : [];
}

/**
 * Product card image — featured image from the Media Library only.
 *
 * @return array{attachment_id: int, url: string, alt: string}
 */
function rsa_get_product_card_image( int $product_id ): array {
    $title = get_the_title( $product_id );

    if ( has_post_thumbnail( $product_id ) ) {
        $attachment_id = (int) get_post_thumbnail_id( $product_id );
        $url           = get_the_post_thumbnail_url( $product_id, 'rsa-product' );
        if ( $url && rsa_is_media_attachment( $attachment_id ) ) {
            return [
                'attachment_id' => $attachment_id,
                'url'           => $url,
                'alt'           => (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ?: $title,
            ];
        }
    }

    return [
        'attachment_id' => 0,
        'url'           => '',
        'alt'           => $title,
    ];
}

/** Whether an attachment is a valid Media Library image (not a theme asset). */
function rsa_is_media_attachment( int $attachment_id ): bool {
    if ( ! $attachment_id || ! wp_attachment_is_image( $attachment_id ) ) {
        return false;
    }

    $file = get_attached_file( $attachment_id );
    if ( ! $file ) {
        return false;
    }

    return ! str_contains( wp_normalize_path( $file ), '/themes/rudraksh-silver-art/assets/' );
}

/**
 * All slider images for a product — featured image + gallery from the dashboard.
 *
 * @return array<int, array{id: int, url: string, full: string, thumb: string, alt: string}>
 */
function rsa_get_product_slider_images( int $product_id ): array {
    $images   = [];
    $seen_ids = [];

    $append = static function( int $attachment_id ) use ( &$images, &$seen_ids, $product_id ): void {
        if ( ! $attachment_id || in_array( $attachment_id, $seen_ids, true ) ) {
            return;
        }
        if ( ! rsa_is_media_attachment( $attachment_id ) ) {
            return;
        }

        $full = wp_get_attachment_image_url( $attachment_id, 'large' )
            ?: wp_get_attachment_image_url( $attachment_id, 'full' );
        if ( ! $full ) {
            return;
        }

        $seen_ids[] = $attachment_id;
        $images[]   = [
            'id'    => $attachment_id,
            'url'   => $full,
            'full'  => wp_get_attachment_image_url( $attachment_id, 'full' ) ?: $full,
            'thumb' => wp_get_attachment_image_url( $attachment_id, 'thumbnail' ) ?: $full,
            'alt'   => (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ?: get_the_title( $product_id ),
        ];
    };

    if ( has_post_thumbnail( $product_id ) ) {
        $append( (int) get_post_thumbnail_id( $product_id ) );
    }

    foreach ( rsa_get_product_gallery( $product_id ) as $item ) {
        if ( ! empty( $item['id'] ) ) {
            $append( (int) $item['id'] );
        }
    }

    return $images;
}

/** Related product IDs. */
function rsa_get_related_products( int $post_id ): array {
    $related = rsa_field( $post_id, 'rsa_product_related', [] );
    if ( ! is_array( $related ) ) {
        return [];
    }
    return array_map( 'intval', $related );
}

/** Gallery CPT images. */
function rsa_get_gallery_images( int $post_id ): array {
    $acf = rsa_field( $post_id, 'rsa_gallery_images', [] );
    if ( ! empty( $acf ) ) {
        return rsa_normalize_gallery( $acf );
    }
    $ids = rsa_field( $post_id, 'rsa_gallery_image_ids', '' );
    $images = rsa_normalize_gallery( $ids );
    if ( empty( $images ) && has_post_thumbnail( $post_id ) ) {
        $thumb_id = get_post_thumbnail_id( $post_id );
        return rsa_normalize_gallery( [ $thumb_id ] );
    }
    return $images;
}

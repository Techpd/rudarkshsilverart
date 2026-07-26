<?php
/**
 * Seed demo images into the Media Library and map them to Customizer / CPT fields.
 * Frontend always reads attachment IDs from the dashboard — never theme asset URLs.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

require_once RSA_DIR . '/inc/pages-setup.php';

/**
 * Import bundled reference art into uploads (once per stock key).
 */
function rsa_import_demo_image( string $stock_key, string $title = '' ): int {
    return rsa_sideload_stock_image( $stock_key, $title ?: ucwords( str_replace( '-', ' ', $stock_key ) ) );
}

/**
 * Set a Customizer attachment-ID theme_mod when empty.
 */
function rsa_maybe_set_theme_mod_media( string $mod_key, int $attachment_id, bool $only_empty = true ): bool {
    if ( ! $attachment_id ) {
        return false;
    }
    if ( $only_empty && get_theme_mod( $mod_key, '' ) ) {
        return false;
    }
    set_theme_mod( $mod_key, $attachment_id );
    return true;
}

/**
 * Set a Customizer image URL theme_mod when empty.
 */
function rsa_maybe_set_theme_mod_image_url( string $mod_key, int $attachment_id, bool $only_empty = true ): bool {
    if ( ! $attachment_id ) {
        return false;
    }
    $url = wp_get_attachment_image_url( $attachment_id, 'full' );
    if ( ! $url ) {
        return false;
    }
    if ( $only_empty && get_theme_mod( $mod_key, '' ) ) {
        return false;
    }
    set_theme_mod( $mod_key, $url );
    return true;
}

/**
 * @return array<string, int> stock_key => attachment_id
 */
function rsa_build_demo_image_pool(): array {
    $pool = [];
    foreach ( array_keys( rsa_stock_image_map() ) as $key ) {
        $id = rsa_import_demo_image( $key );
        if ( $id ) {
            $pool[ $key ] = $id;
        }
    }
    return $pool;
}

/** Map hero / section Customizer images from the pool. */
function rsa_seed_customizer_images( array $pool, bool $only_empty = true ): int {
    $media_map = [
        'rsa_hero_slide1_bg'      => 'hero-bg-1',
        'rsa_hero_slide1_product' => 'hero-product-1',
        'rsa_hero_slide2_bg'      => 'hero-bg-2',
        'rsa_hero_slide2_product' => 'hero-product-2',
        'rsa_hero_slide3_bg'      => 'hero-bg-3',
        'rsa_hero_slide3_product' => 'hero-product-3',
        'rsa_hero_slide4_bg'      => 'hero-bg-4',
        'rsa_hero_slide4_product' => 'hero-product-4',
        'rsa_hero_slide5_bg'      => 'hero-bg-5',
        'rsa_hero_slide5_product' => 'hero-product-5',
        'rsa_stats_bg_image'      => 'stats-bg',
        'rsa_process_bg_image'    => 'process-bg',
    ];

    $url_map = [
        'rsa_about_image1' => 'about-artisan',
        'rsa_about_image2' => 'about-workshop',
        'rsa_cta_bg_image' => 'cta-bg',
    ];

    $count = 0;
    foreach ( $media_map as $mod => $key ) {
        if ( rsa_maybe_set_theme_mod_media( $mod, (int) ( $pool[ $key ] ?? 0 ), $only_empty ) ) {
            $count++;
        }
    }
    foreach ( $url_map as $mod => $key ) {
        if ( rsa_maybe_set_theme_mod_image_url( $mod, (int) ( $pool[ $key ] ?? 0 ), $only_empty ) ) {
            $count++;
        }
    }

    return $count;
}

/** Product category term images (Products → Categories). */
function rsa_seed_product_category_images( array $pool, bool $only_empty = true ): int {
    $map = [
        'silver-idols'        => 'prod-silver-idols',
        'pooja-items'         => 'prod-pooja-items',
        'silver-gifts'        => 'prod-silver-gifts',
        'religious-artifacts' => 'prod-religious-artifacts',
        'decorative-silver'   => 'prod-decorative-silver',
        'customised-silver'   => 'prod-customised-silver',
    ];

    $count = 0;
    foreach ( $map as $slug => $key ) {
        $term = get_term_by( 'slug', $slug, 'rsa_product_cat' );
        if ( ! $term ) {
            continue;
        }
        if ( $only_empty && get_term_meta( $term->term_id, 'rsa_cat_image', true ) ) {
            continue;
        }
        $id = (int) ( $pool[ $key ] ?? 0 );
        if ( $id ) {
            update_term_meta( $term->term_id, 'rsa_cat_image', $id );
            $count++;
        }
    }

    return $count;
}

/** Featured + gallery images on products without media. */
function rsa_seed_product_images( array $pool, bool $only_empty = true ): int {
    $cat_map = [
        'silver-idols'        => 'prod-silver-idols',
        'pooja-items'         => 'prod-pooja-items',
        'silver-gifts'        => 'prod-silver-gifts',
        'religious-artifacts' => 'prod-religious-artifacts',
        'decorative-silver'   => 'prod-decorative-silver',
        'customised-silver'   => 'prod-customised-silver',
    ];

    $hero_products = [
        $pool['hero-product-1'] ?? 0,
        $pool['hero-product-2'] ?? 0,
        $pool['hero-product-3'] ?? 0,
        $pool['hero-product-4'] ?? 0,
        $pool['hero-product-5'] ?? 0,
    ];
    $hero_products = array_values( array_filter( $hero_products ) );

    $products = get_posts( [
        'post_type'      => 'rsa_product',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'fields'         => 'ids',
    ] );

    $count = 0;
    $hi    = 0;

    foreach ( $products as $product_id ) {
        $product_id = (int) $product_id;

        if ( $only_empty && has_post_thumbnail( $product_id ) ) {
            continue;
        }

        $terms = wp_get_post_terms( $product_id, 'rsa_product_cat', [ 'fields' => 'slugs' ] );
        $slug  = is_array( $terms ) && ! empty( $terms ) ? $terms[0] : '';
        $key   = $cat_map[ $slug ] ?? 'prod-silver-idols';
        $featured_id = (int) ( $pool[ $key ] ?? 0 );

        if ( ! $featured_id && ! empty( $hero_products ) ) {
            $featured_id = (int) $hero_products[ $hi % count( $hero_products ) ];
            $hi++;
        }

        if ( ! $featured_id ) {
            continue;
        }

        set_post_thumbnail( $product_id, $featured_id );

        $gallery_ids = array_values( array_unique( array_filter( [
            $featured_id,
            $hero_products[ ( $hi ) % max( 1, count( $hero_products ) ) ] ?? 0,
            $hero_products[ ( $hi + 1 ) % max( 1, count( $hero_products ) ) ] ?? 0,
        ] ) ) );
        $hi++;

        if ( function_exists( 'update_field' ) ) {
            update_field( 'rsa_product_gallery', $gallery_ids, $product_id );
        } else {
            update_post_meta( $product_id, 'rsa_product_gallery_ids', implode( ',', $gallery_ids ) );
        }

        $count++;
    }

    return $count;
}

/** Collection featured / banner images. */
function rsa_seed_collection_images( array $pool, bool $only_empty = true ): int {
    $slug_map = [
        'navratri-special-collection'   => 'col-navratri',
        'wedding-trousseau-silver'        => 'col-wedding',
        'corporate-gifting-solutions'     => 'col-corporate',
        'housewarming-pooja-essentials'   => 'col-pooja',
        'festival-limited-editions'       => 'col-festival',
        'diwali-illuminations-collection' => 'col-festival-alt',
    ];

    $collections = get_posts( [
        'post_type'      => 'rsa_collection',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    ] );

    $count = 0;
    $i     = 0;
    $fallbacks = [ 'collection-1', 'collection-2', 'collection-3' ];

    foreach ( $collections as $post ) {
        $slug = $post->post_name;
        $key  = $slug_map[ $slug ] ?? $fallbacks[ $i % 3 ];
        $i++;

        if ( $only_empty && has_post_thumbnail( $post->ID ) ) {
            continue;
        }

        $id = (int) ( $pool[ $key ] ?? 0 );
        if ( ! $id ) {
            continue;
        }

        set_post_thumbnail( $post->ID, $id );

        if ( function_exists( 'update_field' ) ) {
            update_field( 'rsa_col_banner', $id, $post->ID );
        } else {
            update_post_meta( $post->ID, 'rsa_col_banner', $id );
        }

        $count++;
    }

    return $count;
}

/** Featured images for testimonials without avatars. */
function rsa_seed_testimonial_images( array $pool, bool $only_empty = true ): int {
    $keys = [ 'about-artisan', 'about-workshop', 'hero-product-1', 'hero-product-2', 'hero-product-3' ];

    $posts = get_posts( [
        'post_type'      => 'rsa_testimonial',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    ] );

    $count = 0;
    $i     = 0;
    foreach ( $posts as $post ) {
        if ( $only_empty && has_post_thumbnail( $post->ID ) ) {
            continue;
        }
        $key = $keys[ $i % count( $keys ) ];
        $i++;
        $id = (int) ( $pool[ $key ] ?? 0 );
        if ( $id ) {
            set_post_thumbnail( $post->ID, $id );
            $count++;
        }
    }

    return $count;
}

/** Featured images for team members without photos. */
function rsa_seed_team_images( array $pool, bool $only_empty = true ): int {
    $keys = [ 'about-artisan', 'about-workshop', 'hero-product-4', 'hero-product-5' ];

    $posts = get_posts( [
        'post_type'      => 'rsa_team',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_key'       => 'rsa_team_order',
        'orderby'        => 'meta_value_num',
        'order'          => 'ASC',
    ] );

    $count = 0;
    $i     = 0;
    foreach ( $posts as $post ) {
        if ( $only_empty && has_post_thumbnail( $post->ID ) ) {
            continue;
        }
        $key = $keys[ $i % count( $keys ) ];
        $i++;
        $id = (int) ( $pool[ $key ] ?? 0 );
        if ( $id ) {
            set_post_thumbnail( $post->ID, $id );
            $count++;
        }
    }

    return $count;
}

/** Inner page hero backgrounds (page editor → Page Hero meta). */
function rsa_seed_page_hero_images( array $pool, bool $only_empty = true ): int {
    $page_map = [
        'about'        => 'about-artisan',
        'products'     => 'prod-silver-idols',
        'gallery'      => 'col-pooja',
        'testimonials' => 'col-wedding',
        'faq'          => 'process-bg',
        'contact'      => 'cta-bg',
    ];

    $count = 0;
    foreach ( $page_map as $slug => $key ) {
        $page = get_page_by_path( $slug );
        if ( ! $page ) {
            continue;
        }
        if ( $only_empty && get_post_meta( $page->ID, 'rsa_page_hero_bg', true ) ) {
            continue;
        }
        $id = (int) ( $pool[ $key ] ?? 0 );
        if ( $id ) {
            update_post_meta( $page->ID, 'rsa_page_hero_bg', $id );
            $count++;
        }
    }

    return $count;
}

/**
 * Import all demo images and assign to Customizer, CPTs, and pages.
 *
 * @return array{customizer: int, categories: int, products: int, collections: int, pages: int, gallery: int, testimonials: int, team: int, pool: int}
 */
function rsa_seed_site_images( bool $only_empty = true ): array {
    $pool = rsa_build_demo_image_pool();

    $stats = [
        'pool'          => count( $pool ),
        'customizer'    => rsa_seed_customizer_images( $pool, $only_empty ),
        'categories'    => rsa_seed_product_category_images( $pool, $only_empty ),
        'products'      => rsa_seed_product_images( $pool, $only_empty ),
        'collections'   => rsa_seed_collection_images( $pool, $only_empty ),
        'pages'         => rsa_seed_page_hero_images( $pool, $only_empty ),
        'gallery'       => rsa_seed_gallery_items(),
        'testimonials'  => rsa_seed_testimonial_images( $pool, $only_empty ),
        'team'          => rsa_seed_team_images( $pool, $only_empty ),
    ];

    return $stats;
}

/** Human-readable result string for admin notices. */
function rsa_seed_site_images_message( array $stats ): string {
    return sprintf(
        'Media Library: %d images ready. Assigned — Customizer: %d, product categories: %d, products: %d, collections: %d, page heroes: %d, gallery items: %d, testimonials: %d, team: %d.',
        $stats['pool'],
        $stats['customizer'],
        $stats['categories'],
        $stats['products'],
        $stats['collections'],
        $stats['pages'],
        $stats['gallery'],
        $stats['testimonials'],
        $stats['team']
    );
}

add_action( 'admin_init', 'rsa_handle_seed_images_action' );
function rsa_handle_seed_images_action(): void {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    if ( empty( $_GET['rsa_seed_images'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ?? '' ) ), 'rsa_seed_images' ) ) {
        return;
    }

    $force  = ! empty( $_GET['force'] );
    $stats  = rsa_seed_site_images( ! $force );
    $msg    = rsa_seed_site_images_message( $stats );

    add_action( 'admin_notices', static function() use ( $msg ) {
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $msg ) . '</p></div>';
    } );
}

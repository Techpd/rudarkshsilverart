<?php
/**
 * Import themed Unsplash images into the Media Library site-wide.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/** Build a sized Unsplash CDN URL from a photo slug. */
function rsa_unsplash_url( string $photo_slug, int $width = 1400 ): string {
    return sprintf(
        'https://images.unsplash.com/%s?fm=jpg&q=85&w=%d&auto=format&fit=crop',
        $photo_slug,
        $width
    );
}

/** Replace an existing attachment file from a remote URL. */
function rsa_replace_attachment_from_url( int $attachment_id, string $source_url, string $alt = '', string $title = '' ): bool {
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $target = get_attached_file( $attachment_id );
    if ( ! $target ) {
        return false;
    }

    $tmp = download_url( $source_url, 45 );
    if ( is_wp_error( $tmp ) ) {
        return false;
    }

    $dir      = dirname( $target );
    $base     = pathinfo( $target, PATHINFO_FILENAME );
    $editor   = wp_get_image_editor( $tmp );
    @unlink( $tmp );

    if ( is_wp_error( $editor ) ) {
        return false;
    }

    $new_path = $dir . '/' . $base . '.jpg';
    $saved    = $editor->save( $new_path, 'image/jpeg' );
    if ( is_wp_error( $saved ) ) {
        return false;
    }

    $old_meta = wp_get_attachment_metadata( $attachment_id );
    if ( ! empty( $old_meta['sizes'] ) ) {
        foreach ( $old_meta['sizes'] as $size ) {
            if ( ! empty( $size['file'] ) ) {
                $thumb = path_join( $dir, $size['file'] );
                if ( file_exists( $thumb ) ) {
                    @unlink( $thumb );
                }
            }
        }
    }

    if ( $new_path !== $target && file_exists( $target ) ) {
        @unlink( $target );
    }

    update_attached_file( $attachment_id, $new_path );
    wp_update_post( [
        'ID'             => $attachment_id,
        'post_mime_type' => 'image/jpeg',
        'post_title'     => $title ?: get_the_title( $attachment_id ),
    ] );

    if ( $alt ) {
        update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt );
    }

    $meta = wp_generate_attachment_metadata( $attachment_id, $new_path );
    wp_update_attachment_metadata( $attachment_id, $meta );

    return true;
}

/** Sideload a remote image and attach to a post. */
function rsa_sideload_remote_image( string $url, int $parent_id, string $title, string $alt = '' ): int {
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $tmp = download_url( $url, 45 );
    if ( is_wp_error( $tmp ) ) {
        return 0;
    }

    $file_array = [
        'name'     => sanitize_file_name( $title ) . '-' . wp_generate_password( 6, false ) . '.jpg',
        'tmp_name' => $tmp,
    ];

    $id = media_handle_sideload( $file_array, $parent_id, $title );
    if ( is_wp_error( $id ) ) {
        @unlink( $tmp );
        return 0;
    }

    $id = (int) $id;
    if ( $alt ) {
        update_post_meta( $id, '_wp_attachment_image_alt', $alt );
    }

    return $id;
}

/**
 * Curated Unsplash photo slugs grouped by topic.
 *
 * @return array<string, array<int, array{slug: string, alt: string}>>
 */
function rsa_remote_image_catalog(): array {
    return [
        'hero_bg' => [
            [ 'slug' => 'photo-1519764803046-8ba615c54c0c', 'alt' => 'Silver glitter craftsmanship texture' ],
            [ 'slug' => 'photo-1707783764111-502472d31ace', 'alt' => 'Sterling silver bars premium metal' ],
            [ 'slug' => 'photo-1635192592106-77a5aacbe1a3', 'alt' => 'Festival diyas glowing in arrangement' ],
            [ 'slug' => 'photo-1761295908789-42feef309297', 'alt' => 'Sacred pooja thali with diya and flowers' ],
            [ 'slug' => 'photo-1774024051251-17a85d7f7402', 'alt' => 'Traditional Indian wedding mandap ceremony' ],
        ],
        'hero_product' => [
            [ 'slug' => 'photo-1617071380442-97e4d5a711e6', 'alt' => 'Sterling silver chain necklace' ],
            [ 'slug' => 'photo-1680068099049-0263ffbcefd8', 'alt' => 'Premium silver and gold necklace' ],
            [ 'slug' => 'photo-1539014861783-7ac37e9d290c', 'alt' => 'Lord Ganesha golden statue' ],
            [ 'slug' => 'photo-1615920887486-dc0c3a035405', 'alt' => 'Silver pendant jewelry piece' ],
            [ 'slug' => 'photo-1676296227520-46ea31260460', 'alt' => 'Silver heart jewelry on white surface' ],
        ],
        'about' => [
            [ 'slug' => 'photo-1519764803046-8ba615c54c0c', 'alt' => 'Artisan silver craft close-up detail' ],
            [ 'slug' => 'photo-1703319953035-0232756cc37d', 'alt' => 'Handcrafted silver metal object' ],
        ],
        'stats_bg' => [
            [ 'slug' => 'photo-1707783764111-502472d31ace', 'alt' => 'Fine silver bars representing purity' ],
        ],
        'process_bg' => [
            [ 'slug' => 'photo-1519764803046-8ba615c54c0c', 'alt' => 'Silver crafting workshop texture' ],
        ],
        'cta_bg' => [
            [ 'slug' => 'photo-1617071380442-97e4d5a711e6', 'alt' => 'Elegant silver jewelry collection' ],
        ],
        'silver-idols' => [
            [ 'slug' => 'photo-1539014861783-7ac37e9d290c', 'alt' => 'Lord Ganesha silver idol' ],
            [ 'slug' => 'photo-1626094305030-351b21cea3e9', 'alt' => 'Gold and red Hindu deity idol' ],
            [ 'slug' => 'photo-1602772576751-f90059b6a8ff', 'alt' => 'Gold and white Hindu deity figurine' ],
            [ 'slug' => 'photo-1747548175213-91b549c07392', 'alt' => 'Radha Krishna idols with flowers' ],
            [ 'slug' => 'photo-1694614932425-fae469f937a6', 'alt' => 'Krishna murti decorated with marigolds' ],
            [ 'slug' => 'photo-1622279486466-e0e3bfdd0a01', 'alt' => 'Durga goddess statue in red and gold' ],
        ],
        'pooja-items' => [
            [ 'slug' => 'photo-1761295908789-42feef309297', 'alt' => 'Pooja thali with diya and offerings' ],
            [ 'slug' => 'photo-1635192592106-77a5aacbe1a3', 'alt' => 'Diwali diyas arranged for worship' ],
            [ 'slug' => 'photo-1608865413608-6cfd1fc622b3', 'alt' => 'Lit diya lamp bokeh glow' ],
            [ 'slug' => 'photo-1662720868850-e60cefb03201', 'alt' => 'Traditional oil lamps for pooja' ],
            [ 'slug' => 'photo-1577083753695-e010191bacb5', 'alt' => 'Row of lit festival diyas' ],
            [ 'slug' => 'photo-1606285461069-80ba562575dd', 'alt' => 'Decorative diya candles on wooden surface' ],
        ],
        'religious-artifacts' => [
            [ 'slug' => 'photo-1602772576751-f90059b6a8ff', 'alt' => 'Sacred Hindu deity figurine' ],
            [ 'slug' => 'photo-1626094305030-351b21cea3e9', 'alt' => 'Temple deity statue for worship' ],
            [ 'slug' => 'photo-1694614932425-fae469f937a6', 'alt' => 'Decorated temple murti with flowers' ],
            [ 'slug' => 'photo-1761295908789-42feef309297', 'alt' => 'Ritual thali with sacred offerings' ],
            [ 'slug' => 'photo-1635192592106-77a5aacbe1a3', 'alt' => 'Festival lamp arrangement in temple' ],
        ],
        'silver-gifts' => [
            [ 'slug' => 'photo-1769777175601-e3ed39cc0189', 'alt' => 'Indian wedding silver gift ceremony' ],
            [ 'slug' => 'photo-1762504634376-740d95eec2e4', 'alt' => 'Premium gift box presentation' ],
            [ 'slug' => 'photo-1486821416551-68a65ef4d618', 'alt' => 'Silver locket necklace gift' ],
            [ 'slug' => 'photo-1676296227520-46ea31260460', 'alt' => 'Silver heart jewelry gift piece' ],
            [ 'slug' => 'photo-1707783764111-502472d31ace', 'alt' => 'Silver coin and bar gift set' ],
            [ 'slug' => 'photo-1615920887486-dc0c3a035405', 'alt' => 'Silver pendant gift on white textile' ],
        ],
        'decorative-silver' => [
            [ 'slug' => 'photo-1703319953035-0232756cc37d', 'alt' => 'Decorative silver metal art piece' ],
            [ 'slug' => 'photo-1615920887486-dc0c3a035405', 'alt' => 'Ornamental silver pendant design' ],
            [ 'slug' => 'photo-1680068099049-0263ffbcefd8', 'alt' => 'Luxury silver decorative necklace' ],
            [ 'slug' => 'photo-1617071380442-97e4d5a711e6', 'alt' => 'Silver chain decorative showpiece' ],
            [ 'slug' => 'photo-1519764803046-8ba615c54c0c', 'alt' => 'Silver glitter decorative texture' ],
        ],
        'customised-silver' => [
            [ 'slug' => 'photo-1680068099049-0263ffbcefd8', 'alt' => 'Custom silver and gold jewelry' ],
            [ 'slug' => 'photo-1617071380442-97e4d5a711e6', 'alt' => 'Bespoke silver chain design' ],
            [ 'slug' => 'photo-1676296227520-46ea31260460', 'alt' => 'Personalised silver heart piece' ],
            [ 'slug' => 'photo-1703319953035-0232756cc37d', 'alt' => 'Custom crafted silver object' ],
            [ 'slug' => 'photo-1486821416551-68a65ef4d618', 'alt' => 'Engraved silver locket commission' ],
            [ 'slug' => 'photo-1762504634376-740d95eec2e4', 'alt' => 'Custom corporate silver gift' ],
        ],
        'gallery' => [
            'Artisan Workshop'           => [ 'slug' => 'photo-1519764803046-8ba615c54c0c', 'alt' => 'Silver artisan workshop detail' ],
            'Silver Crafting Process'      => [ 'slug' => 'photo-1703319953035-0232756cc37d', 'alt' => 'Handcrafted silver metalwork process' ],
            'Pooja Collection'             => [ 'slug' => 'photo-1761295908789-42feef309297', 'alt' => 'Pooja thali collection showcase' ],
            'Festival Collection'          => [ 'slug' => 'photo-1635192592106-77a5aacbe1a3', 'alt' => 'Festival diya collection display' ],
            'Wedding Silver Gifts'         => [ 'slug' => 'photo-1769777175601-e3ed39cc0189', 'alt' => 'Wedding silver gifting ceremony' ],
            'Corporate Gifting'            => [ 'slug' => 'photo-1762504634376-740d95eec2e4', 'alt' => 'Corporate silver gift presentation' ],
        ],
        'pages' => [
            'about'        => [ 'slug' => 'photo-1519764803046-8ba615c54c0c', 'alt' => 'Silver artisan craftsmanship' ],
            'products'     => [ 'slug' => 'photo-1539014861783-7ac37e9d290c', 'alt' => 'Silver idols and sacred art products' ],
            'gallery'      => [ 'slug' => 'photo-1635192592106-77a5aacbe1a3', 'alt' => 'Festival silver gallery showcase' ],
            'testimonials' => [ 'slug' => 'photo-1769777175601-e3ed39cc0189', 'alt' => 'Happy customers at wedding celebration' ],
            'faq'          => [ 'slug' => 'photo-1703319953035-0232756cc37d', 'alt' => 'Silver craft FAQ background' ],
            'contact'      => [ 'slug' => 'photo-1617071380442-97e4d5a711e6', 'alt' => 'Contact us silver jewelry background' ],
            'collections'  => [ 'slug' => 'photo-1680068099049-0263ffbcefd8', 'alt' => 'Curated silver collections' ],
        ],
        'testimonials' => [
            [ 'slug' => 'photo-1769777175601-e3ed39cc0189', 'alt' => 'Customer celebration testimonial' ],
            [ 'slug' => 'photo-1761295908789-42feef309297', 'alt' => 'Family pooja testimonial moment' ],
            [ 'slug' => 'photo-1762504634376-740d95eec2e4', 'alt' => 'Corporate client gift testimonial' ],
            [ 'slug' => 'photo-1774024051251-17a85d7f7402', 'alt' => 'Wedding customer testimonial' ],
            [ 'slug' => 'photo-1635192592106-77a5aacbe1a3', 'alt' => 'Festival season customer story' ],
        ],
        'team' => [
            [ 'slug' => 'photo-1519764803046-8ba615c54c0c', 'alt' => 'Master silversmith at work' ],
            [ 'slug' => 'photo-1703319953035-0232756cc37d', 'alt' => 'Silver engraving artisan' ],
            [ 'slug' => 'photo-1707783764111-502472d31ace', 'alt' => 'Quality and hallmarking expert' ],
            [ 'slug' => 'photo-1680068099049-0263ffbcefd8', 'alt' => 'Design director silver jewelry' ],
        ],
    ];
}

/** Pick images for a product based on title keywords and category. */
function rsa_remote_images_for_product( int $product_id ): array {
    $title = strtolower( get_the_title( $product_id ) );
    $terms = wp_get_post_terms( $product_id, 'rsa_product_cat', [ 'fields' => 'slugs' ] );
    $cat   = is_array( $terms ) && ! empty( $terms ) ? $terms[0] : 'silver-idols';
    $valid_cats = [ 'silver-idols', 'pooja-items', 'religious-artifacts', 'silver-gifts', 'decorative-silver', 'customised-silver' ];
    $cat          = in_array( $cat, $valid_cats, true ) ? $cat : 'silver-idols';

    $catalog = rsa_remote_image_catalog();
    $pool    = $catalog[ $cat ] ?? $catalog['silver-idols'];

    $rules = [
        'ganesha|ganesh'     => [ 'photo-1539014861783-7ac37e9d290c' ],
        'lakshmi|laxmi'      => [ 'photo-1602772576751-f90059b6a8ff' ],
        'radha|krishna'      => [ 'photo-1747548175213-91b549c07392', 'photo-1694614932425-fae469f937a6' ],
        'shiv|shiva|pariwar' => [ 'photo-1626094305030-351b21cea3e9' ],
        'durga'              => [ 'photo-1622279486466-e0e3bfdd0a01', 'photo-1626094305030-351b21cea3e9' ],
        'diya'               => [ 'photo-1608865413608-6cfd1fc622b3', 'photo-1577083753695-e010191bacb5' ],
        'thali|pooja'        => [ 'photo-1761295908789-42feef309297' ],
        'kalash|aarti|incense' => [ 'photo-1662720868850-e60cefb03201', 'photo-1761295908789-42feef309297' ],
        'coin'               => [ 'photo-1707783764111-502472d31ace' ],
        'photo frame|frame'  => [ 'photo-1486821416551-68a65ef4d618' ],
        'baby|rattle'        => [ 'photo-1676296227520-46ea31260460' ],
        'wine|glass'         => [ 'photo-1615920887486-dc0c3a035405' ],
        'card holder|business' => [ 'photo-1762504634376-740d95eec2e4' ],
        'peacock'            => [ 'photo-1680068099049-0263ffbcefd8' ],
        'elephant'           => [ 'photo-1703319953035-0232756cc37d' ],
        'lotus|vase'         => [ 'photo-1615920887486-dc0c3a035405' ],
        'tree of life'       => [ 'photo-1617071380442-97e4d5a711e6' ],
        'yantra|shreeyantra|navgrah' => [ 'photo-1602772576751-f90059b6a8ff', 'photo-1635192592106-77a5aacbe1a3' ],
        'chariot|rath|singhasan|chhat|temple' => [ 'photo-1626094305030-351b21cea3e9', 'photo-1694614932425-fae469f937a6' ],
        'trophy|nameplate|commission|jewellery box|gift set|custom|bespoke' => [ 'photo-1680068099049-0263ffbcefd8', 'photo-1676296227520-46ea31260460' ],
    ];

    $picked_slugs = [];
    foreach ( $rules as $pattern => $slugs ) {
        if ( preg_match( '/(' . $pattern . ')/i', $title ) ) {
            $picked_slugs = array_merge( $picked_slugs, $slugs );
        }
    }

    if ( count( $picked_slugs ) < 4 ) {
        $offset = $product_id % count( $pool );
        for ( $i = 0; $i < count( $pool ) && count( $picked_slugs ) < 4; $i++ ) {
            $picked_slugs[] = $pool[ ( $offset + $i ) % count( $pool ) ]['slug'];
        }
    }

    $picked_slugs = array_values( array_unique( $picked_slugs ) );
    $picked_slugs = array_slice( $picked_slugs, 0, 4 );

    $images = [];
    foreach ( $picked_slugs as $slug ) {
        $alt = wp_strip_all_tags( get_the_title( $product_id ) );
        foreach ( $pool as $item ) {
            if ( $item['slug'] === $slug ) {
                $alt = $item['alt'];
                break;
            }
        }
        $images[] = [
            'url' => rsa_unsplash_url( $slug ),
            'alt' => $alt,
        ];
    }

    return $images;
}

/** Update Customizer + section backgrounds. */
function rsa_seed_remote_customizer_images(): int {
    $catalog = rsa_remote_image_catalog();
    $map     = [
        'rsa_hero_slide1_bg'      => [ 'id' => (int) get_theme_mod( 'rsa_hero_slide1_bg', 0 ), 'pool' => 'hero_bg', 'i' => 0 ],
        'rsa_hero_slide2_bg'      => [ 'id' => (int) get_theme_mod( 'rsa_hero_slide2_bg', 0 ), 'pool' => 'hero_bg', 'i' => 1 ],
        'rsa_hero_slide3_bg'      => [ 'id' => (int) get_theme_mod( 'rsa_hero_slide3_bg', 0 ), 'pool' => 'hero_bg', 'i' => 2 ],
        'rsa_hero_slide4_bg'      => [ 'id' => (int) get_theme_mod( 'rsa_hero_slide4_bg', 0 ), 'pool' => 'hero_bg', 'i' => 3 ],
        'rsa_hero_slide5_bg'      => [ 'id' => (int) get_theme_mod( 'rsa_hero_slide5_bg', 0 ), 'pool' => 'hero_bg', 'i' => 4 ],
        'rsa_hero_slide1_product' => [ 'id' => (int) get_theme_mod( 'rsa_hero_slide1_product', 0 ), 'pool' => 'hero_product', 'i' => 0 ],
        'rsa_hero_slide2_product' => [ 'id' => (int) get_theme_mod( 'rsa_hero_slide2_product', 0 ), 'pool' => 'hero_product', 'i' => 1 ],
        'rsa_hero_slide3_product' => [ 'id' => (int) get_theme_mod( 'rsa_hero_slide3_product', 0 ), 'pool' => 'hero_product', 'i' => 2 ],
        'rsa_hero_slide4_product' => [ 'id' => (int) get_theme_mod( 'rsa_hero_slide4_product', 0 ), 'pool' => 'hero_product', 'i' => 3 ],
        'rsa_hero_slide5_product' => [ 'id' => (int) get_theme_mod( 'rsa_hero_slide5_product', 0 ), 'pool' => 'hero_product', 'i' => 4 ],
        'rsa_stats_bg_image'      => [ 'id' => (int) get_theme_mod( 'rsa_stats_bg_image', 0 ), 'pool' => 'stats_bg', 'i' => 0 ],
        'rsa_process_bg_image'    => [ 'id' => (int) get_theme_mod( 'rsa_process_bg_image', 0 ), 'pool' => 'process_bg', 'i' => 0 ],
    ];

    $url_map = [
        'rsa_about_image1' => [ 'id' => 192, 'pool' => 'about', 'i' => 0 ],
        'rsa_about_image2' => [ 'id' => 194, 'pool' => 'about', 'i' => 1 ],
        'rsa_cta_bg_image' => [ 'id' => 215, 'pool' => 'cta_bg', 'i' => 0 ],
    ];

    $count = 0;
    foreach ( $map as $mod => $cfg ) {
        if ( ! $cfg['id'] ) {
            continue;
        }
        $item = $catalog[ $cfg['pool'] ][ $cfg['i'] ] ?? $catalog[ $cfg['pool'] ][0];
        if ( rsa_replace_attachment_from_url( $cfg['id'], rsa_unsplash_url( $item['slug'] ), $item['alt'], ucwords( str_replace( '_', ' ', $mod ) ) ) ) {
            $count++;
        }
    }

    foreach ( $url_map as $mod => $cfg ) {
        $item = $catalog[ $cfg['pool'] ][ $cfg['i'] ] ?? $catalog[ $cfg['pool'] ][0];
        if ( rsa_replace_attachment_from_url( $cfg['id'], rsa_unsplash_url( $item['slug'] ), $item['alt'], ucwords( str_replace( '_', ' ', $mod ) ) ) ) {
            set_theme_mod( $mod, wp_get_attachment_image_url( $cfg['id'], 'full' ) );
            $count++;
        }
    }

    return $count;
}

/** Replace product category term images. */
function rsa_seed_remote_category_images(): int {
    $catalog = rsa_remote_image_catalog();
    $term_map = [
        'silver-idols'        => 0,
        'pooja-items'         => 0,
        'religious-artifacts' => 1,
        'silver-gifts'        => 0,
        'decorative-silver'   => 1,
        'customised-silver'   => 2,
    ];

    $stock_ids = [
        'silver-idols'        => 222,
        'pooja-items'         => 224,
        'religious-artifacts' => 223,
        'silver-gifts'        => 225,
        'decorative-silver'   => 226,
        'customised-silver'   => 227,
    ];

    $count = 0;
    foreach ( $term_map as $slug => $index ) {
        $term = get_term_by( 'slug', $slug, 'rsa_product_cat' );
        if ( ! $term ) {
            continue;
        }
        $pool = $catalog[ $slug ] ?? $catalog['silver-idols'];
        $item = $pool[ $index ] ?? $pool[0];
        $attachment_id = (int) ( $stock_ids[ $slug ] ?? 0 );
        if ( ! $attachment_id ) {
            continue;
        }
        if ( rsa_replace_attachment_from_url( $attachment_id, rsa_unsplash_url( $item['slug'] ), $item['alt'], $term->name ) ) {
            update_term_meta( $term->term_id, 'rsa_cat_image', $attachment_id );
            $count++;
        }
    }

    return $count;
}

/** Sideload featured + gallery images for every product. */
function rsa_seed_remote_product_images(): int {
    $products = get_posts( [
        'post_type'      => 'rsa_product',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    ] );

    $count = 0;
    foreach ( $products as $product ) {
        $images = rsa_remote_images_for_product( $product->ID );
        if ( empty( $images ) ) {
            continue;
        }

        $gallery_ids = [];
        foreach ( $images as $i => $image ) {
            $aid = rsa_sideload_remote_image(
                $image['url'],
                $product->ID,
                $product->post_title . ( $i ? ' — view ' . ( $i + 1 ) : '' ),
                $image['alt']
            );
            if ( $aid ) {
                $gallery_ids[] = $aid;
            }
        }

        if ( empty( $gallery_ids ) ) {
            continue;
        }

        set_post_thumbnail( $product->ID, $gallery_ids[0] );

        if ( function_exists( 'update_field' ) ) {
            update_field( 'rsa_product_gallery', $gallery_ids, $product->ID );
        } else {
            update_post_meta( $product->ID, 'rsa_product_gallery_ids', implode( ',', $gallery_ids ) );
        }

        $count++;
    }

    return $count;
}

/** Page hero backgrounds, gallery CPT, testimonials, team. */
function rsa_seed_remote_content_images(): array {
    $catalog = rsa_remote_image_catalog();
    $stats   = [ 'pages' => 0, 'gallery' => 0, 'testimonials' => 0, 'team' => 0, 'collections' => 0 ];

    foreach ( $catalog['pages'] as $slug => $item ) {
        $page = get_page_by_path( $slug );
        if ( ! $page ) {
            continue;
        }
        $existing = (int) get_post_meta( $page->ID, 'rsa_page_hero_bg', true );
        if ( $existing && rsa_replace_attachment_from_url( $existing, rsa_unsplash_url( $item['slug'] ), $item['alt'], $page->post_title . ' hero' ) ) {
            $stats['pages']++;
            continue;
        }
        $aid = rsa_sideload_remote_image( rsa_unsplash_url( $item['slug'] ), $page->ID, $page->post_title . ' hero', $item['alt'] );
        if ( $aid ) {
            update_post_meta( $page->ID, 'rsa_page_hero_bg', $aid );
            $stats['pages']++;
        }
    }

    foreach ( get_posts( [ 'post_type' => 'rsa_gallery', 'posts_per_page' => -1, 'post_status' => 'publish' ] ) as $post ) {
        $item = $catalog['gallery'][ $post->post_title ] ?? null;
        if ( ! $item ) {
            continue;
        }
        $thumb = (int) get_post_thumbnail_id( $post->ID );
        if ( $thumb && rsa_replace_attachment_from_url( $thumb, rsa_unsplash_url( $item['slug'] ), $item['alt'], $post->post_title ) ) {
            $stats['gallery']++;
        }
    }

    $collection_map = [
        'navratri-special-collection'     => [ 'slug' => 'photo-1626094305030-351b21cea3e9', 'alt' => 'Navratri sacred silver idols collection' ],
        'wedding-trousseau-silver'        => [ 'slug' => 'photo-1769777175601-e3ed39cc0189', 'alt' => 'Wedding trousseau silver gifts' ],
        'corporate-gifting-solutions'     => [ 'slug' => 'photo-1762504634376-740d95eec2e4', 'alt' => 'Corporate silver gifting solutions' ],
        'housewarming-pooja-essentials'   => [ 'slug' => 'photo-1761295908789-42feef309297', 'alt' => 'Housewarming pooja essentials collection' ],
        'festival-limited-editions'       => [ 'slug' => 'photo-1635192592106-77a5aacbe1a3', 'alt' => 'Festival limited edition silver pieces' ],
        'diwali-illuminations-collection' => [ 'slug' => 'photo-1608865413608-6cfd1fc622b3', 'alt' => 'Silver diyas glowing for Diwali festival' ],
    ];
    foreach ( get_posts( [ 'post_type' => 'rsa_collection', 'posts_per_page' => -1, 'post_status' => 'publish' ] ) as $post ) {
        $item = $collection_map[ $post->post_name ] ?? null;
        if ( ! $item ) {
            continue;
        }
        $thumb = (int) get_post_thumbnail_id( $post->ID );
        if ( ! $thumb ) {
            $thumb = rsa_sideload_remote_image( rsa_unsplash_url( $item['slug'] ), $post->ID, $post->post_title, $item['alt'] );
            if ( $thumb ) {
                set_post_thumbnail( $post->ID, $thumb );
            }
        } elseif ( rsa_replace_attachment_from_url( $thumb, rsa_unsplash_url( $item['slug'] ), $item['alt'], $post->post_title ) ) {
            // Updated in place.
        } else {
            continue;
        }
        if ( $thumb ) {
            if ( function_exists( 'update_field' ) ) {
                update_field( 'rsa_col_banner', $thumb, $post->ID );
            } else {
                update_post_meta( $post->ID, 'rsa_col_banner', $thumb );
            }
            $stats['collections']++;
        }
    }

    $ti = 0;
    foreach ( get_posts( [ 'post_type' => 'rsa_testimonial', 'posts_per_page' => -1, 'post_status' => 'publish' ] ) as $post ) {
        $pool = $catalog['testimonials'];
        $item = $pool[ $ti % count( $pool ) ];
        $ti++;
        $thumb = (int) get_post_thumbnail_id( $post->ID );
        if ( $thumb && rsa_replace_attachment_from_url( $thumb, rsa_unsplash_url( $item['slug'] ), $item['alt'], $post->post_title ) ) {
            $stats['testimonials']++;
        }
    }

    $team_i = 0;
    foreach ( get_posts( [ 'post_type' => 'rsa_team', 'posts_per_page' => -1, 'post_status' => 'publish', 'orderby' => 'meta_value_num', 'meta_key' => 'rsa_team_order', 'order' => 'ASC' ] ) as $post ) {
        $pool = $catalog['team'];
        $item = $pool[ $team_i % count( $pool ) ];
        $team_i++;
        $thumb = (int) get_post_thumbnail_id( $post->ID );
        if ( $thumb && rsa_replace_attachment_from_url( $thumb, rsa_unsplash_url( $item['slug'] ), $item['alt'], $post->post_title ) ) {
            $stats['team']++;
        }
    }

    return $stats;
}

/**
 * Import remote themed images across the entire site.
 *
 * @return array<string, int>
 */
function rsa_seed_remote_site_images(): array {
    $content = rsa_seed_remote_content_images();

    return [
        'customizer'   => rsa_seed_remote_customizer_images(),
        'categories'   => rsa_seed_remote_category_images(),
        'products'     => rsa_seed_remote_product_images(),
        'pages'        => $content['pages'],
        'gallery'      => $content['gallery'],
        'collections'  => $content['collections'],
        'testimonials' => $content['testimonials'],
        'team'         => $content['team'],
    ];
}

function rsa_seed_remote_site_images_message( array $stats ): string {
    return sprintf(
        'Remote images applied — Customizer: %d, categories: %d, products: %d, page heroes: %d, gallery: %d, collections: %d, testimonials: %d, team: %d.',
        $stats['customizer'],
        $stats['categories'],
        $stats['products'],
        $stats['pages'],
        $stats['gallery'],
        $stats['collections'],
        $stats['testimonials'],
        $stats['team']
    );
}

add_action( 'admin_init', 'rsa_handle_seed_remote_images_action' );
function rsa_handle_seed_remote_images_action(): void {
    if ( ! current_user_can( 'manage_options' ) || empty( $_GET['rsa_seed_remote_images'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ?? '' ) ), 'rsa_seed_remote_images' ) ) {
        return;
    }

    $stats = rsa_seed_remote_site_images();
    $msg   = rsa_seed_remote_site_images_message( $stats );

    add_action( 'admin_notices', static function() use ( $msg ) {
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $msg ) . '</p></div>';
    } );
}

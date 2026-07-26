<?php
/**
 * Ensures core pages exist with editable content and CPT-driven sections.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * @return array<string, array{title: string, slug: string, content: string, subtitle: string}>
 */
function rsa_default_pages_data(): array {
    return [
        'home' => [
            'title'    => 'Home',
            'slug'     => 'home',
            'subtitle' => '',
            'content'  => '',
        ],
        'about' => [
            'title'    => 'About Us',
            'slug'     => 'about',
            'subtitle' => 'Four decades of passion, precision and reverence for the art of silver.',
            'content'  => '<p>Rudraksh Silver Art has been creating magnificent silver masterpieces since 1985. From sacred idols to bespoke gifts, every creation embodies devotion, skill, and timeless artistry passed down through generations of master silversmiths in Mathura.</p><p>Our workshop combines traditional Rajasthani techniques with BIS-hallmarked 925 sterling silver — ensuring every piece carries both spiritual significance and assured purity. Whether you visit us in person or order from anywhere in India, you receive the same dedication to craftsmanship that has earned the trust of over 10,000 families.</p>',
        ],
        'products' => [
            'title'    => 'Products',
            'slug'     => 'products',
            'subtitle' => 'Browse our complete range of handcrafted silver idols, pooja items, gifts, and bespoke creations.',
            'content'  => '<p>Each product in our catalogue is handcrafted by master artisans using 925 sterling silver. Filter by category or enquire directly via WhatsApp for custom sizing, engraving, and bulk orders.</p>',
        ],
        'gallery' => [
            'title'    => 'Gallery',
            'slug'     => 'gallery',
            'subtitle' => 'A glimpse into our workshop, ceremonies, and finished silver masterpieces.',
            'content'  => '<p>Explore moments from our Mathura workshop — artisans at work, finished pieces, and celebrations where our silver art takes centre stage.</p>',
        ],
        'testimonials' => [
            'title'    => 'Testimonials',
            'slug'     => 'testimonials',
            'subtitle' => 'Real stories from families who trust Rudraksh Silver Art for their most cherished occasions.',
            'content'  => '<p>We are honoured to serve customers across India and abroad. Here is what some of our patrons have shared about their experience with us.</p>',
        ],
        'faq' => [
            'title'    => 'FAQ',
            'slug'     => 'faq',
            'subtitle' => 'Everything you need to know about our silver art, purity standards, and ordering process.',
            'content'  => '<p>Find answers to common questions about sterling silver purity, custom orders, delivery, care, and corporate gifting. Can\'t find what you need? <a href="/contact/">Contact us</a> anytime.</p>',
        ],
        'contact' => [
            'title'    => 'Contact',
            'slug'     => 'contact',
            'subtitle' => 'Reach out for enquiries, custom orders, or to schedule a visit to our Mathura showroom.',
            'content'  => '<p>We respond to all enquiries within 24 hours. For urgent orders, WhatsApp is the fastest way to reach our team. You are also welcome to visit our workshop near Birla Mandir, Mathura.</p>',
        ],
    ];
}

/** Create or update a page and return its ID. */
function rsa_upsert_page( array $page ): int {
    $existing = get_page_by_path( $page['slug'] );
    $postarr  = [
        'post_type'    => 'page',
        'post_title'   => $page['title'],
        'post_name'    => $page['slug'],
        'post_content' => $page['content'],
        'post_status'  => 'publish',
    ];

    if ( $existing ) {
        $postarr['ID'] = $existing->ID;
        $id = wp_update_post( $postarr, true );
    } else {
        $id = wp_insert_post( $postarr, true );
    }

    if ( is_wp_error( $id ) ) {
        return 0;
    }

    if ( ! empty( $page['subtitle'] ) ) {
        update_post_meta( $id, 'rsa_page_subtitle', $page['subtitle'] );
    }

    return (int) $id;
}

/** Seed gallery CPT items when the gallery is sparse. */
function rsa_seed_gallery_items(): int {
    $count = (int) wp_count_posts( 'rsa_gallery' )->publish;
    if ( $count >= 4 ) {
        return 0;
    }

    $items = [
        [ 'title' => 'Artisan Workshop', 'event' => 'Mathura Workshop', 'caption' => 'Master silversmith hand-finishing a Ganesha idol.', 'stock' => 'about-artisan' ],
        [ 'title' => 'Silver Crafting Process', 'event' => 'Behind the Scenes', 'caption' => 'Traditional techniques passed down through generations.', 'stock' => 'about-workshop' ],
        [ 'title' => 'Pooja Collection', 'event' => 'Product Showcase', 'caption' => 'Complete silver pooja thali sets for daily worship.', 'stock' => 'col-pooja' ],
        [ 'title' => 'Festival Collection', 'event' => 'Seasonal Launch', 'caption' => 'Limited-edition silver pieces for festive celebrations.', 'stock' => 'col-festival' ],
        [ 'title' => 'Wedding Silver Gifts', 'event' => 'Wedding Season', 'caption' => 'Elegant silver gifts for the most precious occasions.', 'stock' => 'col-wedding' ],
        [ 'title' => 'Corporate Gifting', 'event' => 'Corporate Orders', 'caption' => 'Premium branded silver gifts for corporate clients.', 'stock' => 'col-corporate' ],
    ];

    $created = 0;
    foreach ( $items as $item ) {
        $exists = get_posts( [
            'post_type'      => 'rsa_gallery',
            'title'          => $item['title'],
            'posts_per_page' => 1,
            'post_status'    => 'any',
        ] );
        if ( $exists ) {
            continue;
        }

        $id = wp_insert_post( [
            'post_type'   => 'rsa_gallery',
            'post_title'  => $item['title'],
            'post_status' => 'publish',
        ], true );

        if ( is_wp_error( $id ) ) {
            continue;
        }

        rsa_save_gallery_meta_fields( (int) $id, $item );

        $attachment_id = rsa_sideload_stock_image( $item['stock'], $item['title'] );
        if ( $attachment_id ) {
            set_post_thumbnail( $id, $attachment_id );
            if ( function_exists( 'update_field' ) ) {
                update_field( 'rsa_gallery_images', [ $attachment_id ], $id );
            } else {
                update_post_meta( $id, 'rsa_gallery_image_ids', (string) $attachment_id );
            }
        }

        $created++;
    }

    return $created;
}

/** Save gallery meta with or without ACF. */
function rsa_save_gallery_meta_fields( int $id, array $item ): void {
    if ( function_exists( 'update_field' ) ) {
        update_field( 'rsa_gallery_caption', $item['caption'], $id );
        update_field( 'rsa_gallery_event', $item['event'], $id );
    } else {
        update_post_meta( $id, 'rsa_gallery_caption', $item['caption'] );
        update_post_meta( $id, 'rsa_gallery_event', $item['event'] );
    }
}

/** Import a bundled stock image into the Media Library. */
function rsa_sideload_stock_image( string $stock_key, string $title ): int {
    $url = rsa_stock_image( $stock_key );
    if ( ! $url ) {
        return 0;
    }

    $path = str_replace( RSA_URI, RSA_DIR, $url );
    if ( ! file_exists( $path ) ) {
        return 0;
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $existing = get_posts( [
        'post_type'      => 'attachment',
        'posts_per_page' => 1,
        'meta_key'       => '_rsa_stock_key',
        'meta_value'     => $stock_key,
        'fields'         => 'ids',
    ] );
    if ( $existing ) {
        return (int) $existing[0];
    }

    $upload = wp_upload_bits( basename( $path ), null, file_get_contents( $path ) );
    if ( ! empty( $upload['error'] ) ) {
        return 0;
    }

    $attachment_id = wp_insert_attachment( [
        'post_mime_type' => wp_check_filetype( basename( $path ) )['type'],
        'post_title'     => sanitize_text_field( $title ),
        'post_content'   => '',
        'post_status'    => 'inherit',
    ], $upload['file'] );

    if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
        return 0;
    }

    $meta = wp_generate_attachment_metadata( $attachment_id, $upload['file'] );
    wp_update_attachment_metadata( $attachment_id, $meta );
    update_post_meta( $attachment_id, '_rsa_stock_key', $stock_key );

    return (int) $attachment_id;
}

/** Setup all core pages, front page, and navigation. */
function rsa_setup_site_pages(): string {
    $pages_data = rsa_default_pages_data();
    $ids        = [];

    foreach ( $pages_data as $key => $page ) {
        $id = rsa_upsert_page( $page );
        if ( $id ) {
            $ids[ $key ] = $id;
        }
    }

    if ( ! empty( $ids['home'] ) ) {
        update_option( 'page_on_front', $ids['home'] );
        update_option( 'show_on_front', 'page' );
    }

    rsa_setup_primary_menu( $ids );
    $gallery = rsa_seed_gallery_items();
    $images  = rsa_seed_site_images( true );

    return sprintf(
        'Pages updated (%d). Gallery items added: %d. %s',
        count( $ids ),
        $gallery,
        rsa_seed_site_images_message( $images )
    );
}

/** Ensure primary navigation links to all main pages. */
function rsa_setup_primary_menu( array $page_ids ): void {
    $menu_name = 'Primary Menu';
    $menu      = wp_get_nav_menu_object( $menu_name );
    $menu_id   = $menu ? (int) $menu->term_id : wp_create_nav_menu( $menu_name );

    if ( is_wp_error( $menu_id ) ) {
        return;
    }

    $items = [
        [ 'title' => 'Home',         'url' => home_url( '/' ) ],
        [ 'title' => 'About',        'url' => home_url( '/about/' ) ],
        [ 'title' => 'Products',     'url' => home_url( '/products/' ) ],
        [ 'title' => 'Collections',  'url' => home_url( '/collections/' ) ],
        [ 'title' => 'Gallery',      'url' => home_url( '/gallery/' ) ],
        [ 'title' => 'Testimonials', 'url' => home_url( '/testimonials/' ) ],
        [ 'title' => 'FAQ',          'url' => home_url( '/faq/' ) ],
        [ 'title' => 'Contact',      'url' => home_url( '/contact/' ) ],
    ];

    $existing = wp_get_nav_menu_items( $menu_id );
    $urls     = [];
    if ( $existing ) {
        foreach ( $existing as $item ) {
            $urls[] = untrailingslashit( $item->url );
        }
    }

    foreach ( $items as $item ) {
        if ( in_array( untrailingslashit( $item['url'] ), $urls, true ) ) {
            continue;
        }
        wp_update_nav_menu_item( $menu_id, 0, [
            'menu-item-title'  => $item['title'],
            'menu-item-url'    => $item['url'],
            'menu-item-status' => 'publish',
        ] );
    }

    $locations            = get_theme_mod( 'nav_menu_locations', [] );
    $locations['primary'] = $menu_id;
    set_theme_mod( 'nav_menu_locations', $locations );
}

add_action( 'after_switch_theme', 'rsa_setup_site_pages_on_activation' );
function rsa_setup_site_pages_on_activation(): void {
    rsa_setup_site_pages();
}

add_action( 'admin_init', 'rsa_maybe_prompt_pages_setup' );
function rsa_maybe_prompt_pages_setup(): void {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    if ( isset( $_GET['rsa_setup_pages'] ) && check_admin_referer( 'rsa_setup_pages' ) ) {
        $result = rsa_setup_site_pages();
        add_action( 'admin_notices', function() use ( $result ) {
            echo '<div class="notice notice-success"><p>' . esc_html( $result ) . '</p></div>';
        } );
    }
}

add_action( 'admin_menu', 'rsa_pages_setup_admin_link' );
function rsa_pages_setup_admin_link(): void {
    add_submenu_page(
        'themes.php',
        __( 'Setup Pages', 'rudraksh-silver-art' ),
        __( 'Setup Pages', 'rudraksh-silver-art' ),
        'manage_options',
        'rsa-setup-pages',
        'rsa_pages_setup_admin_page'
    );
}

function rsa_pages_setup_admin_page(): void {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Unauthorized' );
    }
    $url = wp_nonce_url( admin_url( 'themes.php?page=rsa-setup-pages&rsa_setup_pages=1' ), 'rsa_setup_pages' );
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Setup Site Pages', 'rudraksh-silver-art' ); ?></h1>
        <p><?php esc_html_e( 'Creates or updates Home, About, Products, Gallery, Testimonials, FAQ, and Contact pages with editable content. Also seeds gallery items and refreshes the primary menu.', 'rudraksh-silver-art' ); ?></p>
        <p><a href="<?php echo esc_url( $url ); ?>" class="button button-primary"><?php esc_html_e( 'Run Page Setup', 'rudraksh-silver-art' ); ?></a></p>
        <?php
        $seed_url = wp_nonce_url( admin_url( 'themes.php?page=rsa-setup-pages&rsa_seed_images=1' ), 'rsa_seed_images' );
        $force_url = wp_nonce_url( admin_url( 'themes.php?page=rsa-setup-pages&rsa_seed_images=1&force=1' ), 'rsa_seed_images' );
        ?>
        <hr>
        <h2><?php esc_html_e( 'Demo Images', 'rudraksh-silver-art' ); ?></h2>
        <p><?php esc_html_e( 'Imports example images into the Media Library and maps them to Customizer sections, products, collections, categories, and page heroes. Empty fields only — existing uploads are kept.', 'rudraksh-silver-art' ); ?></p>
        <p>
            <a href="<?php echo esc_url( $seed_url ); ?>" class="button"><?php esc_html_e( 'Seed Demo Images (empty slots only)', 'rudraksh-silver-art' ); ?></a>
            <a href="<?php echo esc_url( $force_url ); ?>" class="button" onclick="return confirm('<?php echo esc_js( __( 'This will replace existing Customizer and CPT images. Continue?', 'rudraksh-silver-art' ) ); ?>');"><?php esc_html_e( 'Re-seed All Images', 'rudraksh-silver-art' ); ?></a>
        </p>
        <?php
        $remote_url = wp_nonce_url( admin_url( 'themes.php?page=rsa-setup-pages&rsa_seed_remote_images=1' ), 'rsa_seed_remote_images' );
        ?>
        <hr>
        <h2><?php esc_html_e( 'Themed Stock Photos (Unsplash)', 'rudraksh-silver-art' ); ?></h2>
        <p><?php esc_html_e( 'Downloads related Unsplash images for products (featured + gallery), Customizer sections, page heroes, categories, gallery, collections, testimonials, and team.', 'rudraksh-silver-art' ); ?></p>
        <p><a href="<?php echo esc_url( $remote_url ); ?>" class="button button-secondary" onclick="return confirm('<?php echo esc_js( __( 'This replaces site images with new themed photos from Unsplash. Continue?', 'rudraksh-silver-art' ) ); ?>');"><?php esc_html_e( 'Apply Themed Remote Images', 'rudraksh-silver-art' ); ?></a></p>
    </div>
    <?php
}

<?php
/**
 * Asset enqueueing — resolves Vite manifest for production,
 * loads inline critical CSS and defers non-critical scripts.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_enqueue_scripts', 'rsa_enqueue_assets' );
function rsa_enqueue_assets(): void {

    $manifest = rsa_vite_manifest();

    /* ── Main JS ──────────────────────────────────────────────────── */
    $js_entry  = $manifest['js/main.js'] ?? [];
    $js_file   = $js_entry['file'] ?? 'js/main.js';
    $css_files = $js_entry['css']  ?? [];

    // CSS extracted by Vite from main.js (the @import '../scss/main.scss' pull)
    foreach ( $css_files as $i => $css_file ) {
        wp_enqueue_style(
            'rsa-main' . ( $i > 0 ? "-{$i}" : '' ),
            RSA_DIST_URI . '/' . $css_file,
            [],
            RSA_VERSION
        );
    }

    // Fallback: look for a standalone main.css in dist/css/
    if ( empty( $css_files ) ) {
        $fallback_css = RSA_DIST_DIR . '/css/main.css';
        if ( file_exists( $fallback_css ) ) {
            wp_enqueue_style( 'rsa-main', RSA_DIST_URI . '/css/main.css', [], RSA_VERSION );
        }
    }

    // Fixes: text visibility & placeholder improvements (loaded after main)
    if ( file_exists( RSA_DIST_DIR . '/css/theme-overrides.css' ) ) {
        wp_enqueue_style( 'rsa-theme-overrides', RSA_DIST_URI . '/css/theme-overrides.css', [ 'rsa-main' ], RSA_VERSION );
    }

    wp_enqueue_script(
        'rsa-main',
        RSA_DIST_URI . '/' . $js_file,
        [],
        RSA_VERSION,
        true
    );

    /* ── Inline localize ──────────────────────────────────────────── */
    wp_localize_script( 'rsa-main', 'RSA', [
        'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
        'nonce'      => wp_create_nonce( 'rsa_ajax' ),
        'whatsapp'   => rsa_option( 'rsa_whatsapp_number', '' ),
        'phone'      => rsa_option( 'rsa_phone_number', '' ),
        'siteUrl'    => home_url(),
        'themeUrl'   => RSA_URI,
        'currency'   => 'INR',
        'i18n'       => [
            'inquirySuccess' => __( 'Thank you! We will contact you within 24 hours.', 'rudraksh-silver-art' ),
            'inquiryError'   => __( 'Something went wrong. Please try again or call us directly.', 'rudraksh-silver-art' ),
            'required'       => __( 'This field is required.', 'rudraksh-silver-art' ),
            'invalidEmail'   => __( 'Please enter a valid email address.', 'rudraksh-silver-art' ),
        ],
    ] );
}

/* ── Editor assets ───────────────────────────────────────────────── */
add_action( 'enqueue_block_editor_assets', 'rsa_enqueue_editor_assets' );
function rsa_enqueue_editor_assets(): void {
    $manifest = rsa_vite_manifest();

    /* Google Fonts — same as frontend so block previews use correct typography */
    wp_enqueue_style(
        'rsa-google-fonts-editor',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Cinzel:wght@400;600;700&family=Nunito+Sans:wght@300;400;500;600;700&display=swap',
        [],
        null
    );

    /* Full main CSS — loads ALL block styles so SSR previews match the frontend */
    $js_entry  = $manifest['js/main.js'] ?? [];
    $css_files = $js_entry['css'] ?? [];
    foreach ( $css_files as $i => $css_file ) {
        if ( file_exists( RSA_DIST_DIR . '/' . $css_file ) ) {
            wp_enqueue_style(
                'rsa-main-editor' . ( $i > 0 ? "-{$i}" : '' ),
                RSA_DIST_URI . '/' . $css_file,
                [ 'wp-edit-blocks' ],
                RSA_VERSION
            );
        }
    }
    // Fallback
    if ( empty( $css_files ) && file_exists( RSA_DIST_DIR . '/css/main.css' ) ) {
        wp_enqueue_style( 'rsa-main-editor', RSA_DIST_URI . '/css/main.css', [ 'wp-edit-blocks' ], RSA_VERSION );
    }

    /* Fixes CSS in editor too */
    if ( file_exists( RSA_DIST_DIR . '/css/theme-overrides.css' ) ) {
        wp_enqueue_style( 'rsa-theme-overrides-editor', RSA_DIST_URI . '/css/theme-overrides.css', [ 'rsa-main-editor' ], RSA_VERSION );
    }

    /* Editor-specific CSS (typography overrides for editor chrome) */
    $editor_css = $manifest['scss/editor.scss']['file'] ?? 'css/editor.css';
    if ( file_exists( RSA_DIST_DIR . '/' . $editor_css ) ) {
        wp_enqueue_style(
            'rsa-editor',
            RSA_DIST_URI . '/' . $editor_css,
            [ 'rsa-main-editor' ],
            RSA_VERSION
        );
    }

    /* Editor wrapper styles — scope fixed/sticky elements so they don't break editor UI */
    wp_add_inline_style( 'rsa-editor', '
        .editor-styles-wrapper .rsa-loader,
        .editor-styles-wrapper .rsa-wa-float,
        .editor-styles-wrapper .rsa-sticky-mobile-cta { display: none !important; }
        .editor-styles-wrapper .rsa-hero-banner { min-height: 500px !important; }
        .editor-styles-wrapper { background: #fdfaf5; }
        .block-editor-block-list__block[data-type^="rudraksh/"] { margin-bottom: 0 !important; }
        .block-editor-block-list__block[data-type^="rudraksh/"] > .block-editor-block-list__block-edit { padding: 0 !important; }
        .wp-block-rudraksh-hero-banner,
        .wp-block-rudraksh-statistics-counter,
        .wp-block-rudraksh-cta-banner,
        .wp-block-rudraksh-trust-indicators,
        .wp-block-rudraksh-whatsapp-cta { width: 100% !important; }
    ' );

    /* Block registration JS */
    $blocks_js = $manifest['js/blocks.js']['file'] ?? 'js/blocks.js';
    if ( file_exists( RSA_DIST_DIR . '/' . $blocks_js ) ) {
        wp_enqueue_script(
            'rsa-blocks',
            RSA_DIST_URI . '/' . $blocks_js,
            [ 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ],
            RSA_VERSION,
            true
        );

        /* Pass PHP-registered block attribute definitions to JS */
        $registry   = WP_Block_Type_Registry::get_instance();
        $rsa_blocks = [];
        foreach ( $registry->get_all_registered() as $block_name => $block_type ) {
            if ( strpos( $block_name, 'rudraksh/' ) !== 0 ) continue;
            $rsa_blocks[ $block_name ] = [
                'title'      => $block_type->title      ?? $block_name,
                'category'   => $block_type->category   ?? 'rudraksh-silver-art',
                'icon'       => is_string( $block_type->icon ) ? $block_type->icon : 'admin-generic',
                'attributes' => ! empty( $block_type->attributes ) ? $block_type->attributes : new stdClass(),
                'supports'   => ! empty( $block_type->supports )   ? $block_type->supports   : new stdClass(),
            ];
        }
        wp_localize_script( 'rsa-blocks', 'RSA_BLOCK_DEFS', $rsa_blocks );
    }
}

/* ── Resolve Vite manifest ───────────────────────────────────────── */
function rsa_vite_manifest(): array {
    static $manifest = null;
    if ( $manifest !== null ) return $manifest;

    $path = RSA_DIST_DIR . '/.vite/manifest.json';
    if ( ! file_exists( $path ) ) {
        // Fallback: map source → conventional dist paths
        $manifest = [];
        return $manifest;
    }
    $manifest = json_decode( file_get_contents( $path ), true ) ?? [];
    return $manifest;
}

/* ── Inline critical CSS from ACF custom CSS option ─────────────── */
add_action( 'wp_head', 'rsa_inline_custom_css', 100 );
function rsa_inline_custom_css(): void {
    $css = rsa_option( 'rsa_custom_css', '' );
    if ( $css ) {
        echo '<style id="rsa-custom-css">' . wp_strip_all_tags( $css ) . '</style>' . "\n";
    }
}

/* ── Header scripts ──────────────────────────────────────────────── */
add_action( 'wp_head', 'rsa_header_scripts', 1 );
function rsa_header_scripts(): void {
    $ga  = rsa_option( 'rsa_google_analytics', '' );
    $gtm = rsa_option( 'rsa_google_tag_manager', '' );
    $fbp = rsa_option( 'rsa_meta_pixel', '' );
    $hd  = rsa_option( 'rsa_header_scripts', '' );

    if ( $ga ) {
        echo '<script async src="https://www.googletagmanager.com/gtag/js?id=' . esc_attr( $ga ) . '"></script>' . "\n";
        echo '<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag("js",new Date());gtag("config","' . esc_js( $ga ) . '");</script>' . "\n";
    }
    if ( $gtm ) {
        echo '<!-- Google Tag Manager --><script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({"gtm.start":new Date().getTime(),event:"gtm.js"});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!="dataLayer"?"&l="+l:"";j.async=true;j.src="https://www.googletagmanager.com/gtm.js?id="+i+dl;f.parentNode.insertBefore(j,f);})(window,document,"script","dataLayer","' . esc_js( $gtm ) . '");</script><!-- End GTM -->' . "\n";
    }
    if ( $fbp ) {
        echo '<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version="2.0";n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,"script","https://connect.facebook.net/en_US/fbevents.js");fbq("init","' . esc_js( $fbp ) . '");fbq("track","PageView");</script>' . "\n";
    }
    if ( $hd ) {
        echo $hd . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
    }
}

/* ── Footer scripts ──────────────────────────────────────────────── */
add_action( 'wp_footer', 'rsa_footer_scripts', 100 );
function rsa_footer_scripts(): void {
    $gtm = rsa_option( 'rsa_google_tag_manager', '' );
    $ft  = rsa_option( 'rsa_footer_scripts', '' );
    $js  = rsa_option( 'rsa_custom_js', '' );

    if ( $gtm ) {
        echo '<!-- GTM noscript --><noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . esc_attr( $gtm ) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n";
    }
    if ( $ft ) {
        echo $ft . "\n"; // phpcs:ignore
    }
    if ( $js ) {
        echo '<script id="rsa-custom-js">' . $js . '</script>' . "\n"; // phpcs:ignore
    }
}

/* ── Remove unnecessary wp-head noise ───────────────────────────── */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

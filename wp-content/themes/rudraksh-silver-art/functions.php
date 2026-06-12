<?php
/**
 * Rudraksh Silver Art — functions.php
 * Theme bootstrap: loads all feature modules in dependency order.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'RSA_VERSION',   '1.0.0' );
define( 'RSA_DIR',       get_template_directory() );
define( 'RSA_URI',       get_template_directory_uri() );
define( 'RSA_DIST_URI',  RSA_URI . '/assets/dist' );
define( 'RSA_DIST_DIR',  RSA_DIR . '/assets/dist' );

/* ── Core setup ──────────────────────────────────────────────────── */
require_once RSA_DIR . '/inc/setup.php';
require_once RSA_DIR . '/inc/helpers.php';
require_once RSA_DIR . '/inc/enqueue.php';
require_once RSA_DIR . '/inc/navigation.php';

/* ── Custom Post Types ───────────────────────────────────────────── */
require_once RSA_DIR . '/inc/cpt/products.php';
require_once RSA_DIR . '/inc/cpt/collections.php';
require_once RSA_DIR . '/inc/cpt/testimonials.php';
require_once RSA_DIR . '/inc/cpt/faqs.php';
require_once RSA_DIR . '/inc/cpt/team.php';
require_once RSA_DIR . '/inc/cpt/gallery.php';

/* ── ACF Options Pages & Fields ─────────────────────────────────── */
if ( function_exists( 'acf_add_options_page' ) ) {
    require_once RSA_DIR . '/inc/acf/options-pages.php';
    require_once RSA_DIR . '/inc/acf/fields/branding.php';
    require_once RSA_DIR . '/inc/acf/fields/theme-design.php';
    require_once RSA_DIR . '/inc/acf/fields/contact-info.php';
    require_once RSA_DIR . '/inc/acf/fields/social-media.php';
    require_once RSA_DIR . '/inc/acf/fields/marketing-scripts.php';
    require_once RSA_DIR . '/inc/acf/fields/smtp-config.php';
    require_once RSA_DIR . '/inc/acf/fields/advanced-settings.php';
    require_once RSA_DIR . '/inc/acf/fields/cpt-product.php';
    require_once RSA_DIR . '/inc/acf/fields/cpt-collection.php';
    require_once RSA_DIR . '/inc/acf/fields/cpt-testimonial.php';
    require_once RSA_DIR . '/inc/acf/fields/cpt-team.php';
    require_once RSA_DIR . '/inc/acf/fields/cpt-faq.php';
    require_once RSA_DIR . '/inc/acf/fields/cpt-gallery.php';
}

/* ── Gutenberg Blocks ────────────────────────────────────────────── */
require_once RSA_DIR . '/inc/blocks/register-blocks.php';

/* ── Block Patterns ──────────────────────────────────────────────── */
require_once RSA_DIR . '/inc/patterns/register-patterns.php';

/* ── SEO ─────────────────────────────────────────────────────────── */
require_once RSA_DIR . '/inc/seo/schema.php';
require_once RSA_DIR . '/inc/seo/meta.php';

/* ── Security ────────────────────────────────────────────────────── */
require_once RSA_DIR . '/inc/security/security.php';

/* ── Performance ─────────────────────────────────────────────────── */
require_once RSA_DIR . '/inc/performance/performance.php';

/* ── Lead Generation ─────────────────────────────────────────────── */
require_once RSA_DIR . '/inc/lead-generation.php';

/* ── Dynamic CSS ─────────────────────────────────────────────────── */
require_once RSA_DIR . '/inc/dynamic-styles.php';

/* ── Demo Content Installer (admin-only) ─────────────────────────── */
if ( is_admin() ) {
    require_once RSA_DIR . '/inc/demo-content-installer.php';
}

/* ── Template Loader — route templates/ subdirectory ─────────────── */
add_filter( 'template_include', 'rsa_template_loader' );
function rsa_template_loader( string $template ): string {
    $custom_templates = [
        'archive-rsa_product' => RSA_DIR . '/templates/archive-rsa_product.php',
        'single-rsa_product'  => RSA_DIR . '/templates/single-rsa_product.php',
    ];
    foreach ( $custom_templates as $type => $path ) {
        if ( str_ends_with( $template, "{$type}.php" ) && file_exists( $path ) ) {
            return $path;
        }
    }
    return $template;
}

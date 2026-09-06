<?php
/**
 * Rudraksh Silver Art — functions.php
 *
 * Custom PHP theme. No Gutenberg blocks, no page builders.
 * All settings managed via WordPress Theme Customizer.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'RSA_VERSION', '2.0.0' );
define( 'RSA_DIR',     get_template_directory() );
define( 'RSA_URI',     get_template_directory_uri() );
define( 'RSA_DIST_URI', RSA_URI  . '/assets/dist' );
define( 'RSA_DIST_DIR', RSA_DIR  . '/assets/dist' );

/* ── Core ─────────────────────────────────────────────────────────── */
require_once RSA_DIR . '/inc/theme-setup.php';
require_once RSA_DIR . '/inc/theme-customizer.php';
require_once RSA_DIR . '/inc/theme-assets.php';
require_once RSA_DIR . '/inc/dynamic-styles.php';
require_once RSA_DIR . '/inc/theme-helpers.php';
require_once RSA_DIR . '/inc/cpt-fields.php';
require_once RSA_DIR . '/inc/stock-images.php';
require_once RSA_DIR . '/inc/hero-slides.php';
require_once RSA_DIR . '/inc/kirki-config.php';
require_once RSA_DIR . '/inc/gravity-forms.php';
require_once RSA_DIR . '/inc/custom-post-types.php';
require_once RSA_DIR . '/inc/cpt-meta-boxes.php';
require_once RSA_DIR . '/inc/taxonomy-fields.php';
require_once RSA_DIR . '/inc/page-meta.php';
require_once RSA_DIR . '/inc/pages-setup.php';
require_once RSA_DIR . '/inc/media-seeder.php';
require_once RSA_DIR . '/inc/remote-image-seeder.php';
require_once RSA_DIR . '/inc/acf-bootstrap.php';
require_once RSA_DIR . '/inc/ajax-handlers.php';
require_once RSA_DIR . '/inc/seo/meta.php';
require_once RSA_DIR . '/inc/seo/schema.php';
require_once RSA_DIR . '/inc/security/security.php';
require_once RSA_DIR . '/inc/performance/performance.php';

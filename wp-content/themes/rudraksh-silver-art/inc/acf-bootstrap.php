<?php
/**
 * Load ACF local field groups and options pages when Advanced Custom Fields is active.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

require_once RSA_DIR . '/inc/acf/options-pages.php';

$acf_fields = [
    'fields/branding.php',
    'fields/theme-design.php',
    'fields/contact-info.php',
    'fields/social-media.php',
    'fields/marketing-scripts.php',
    'fields/smtp-config.php',
    'fields/advanced-settings.php',
    'fields/cpt-product.php',
    'fields/cpt-collection.php',
    'fields/cpt-testimonial.php',
    'fields/cpt-faq.php',
    'fields/cpt-team.php',
    'fields/cpt-gallery.php',
];

foreach ( $acf_fields as $file ) {
    $path = RSA_DIR . '/inc/acf/' . $file;
    if ( file_exists( $path ) ) {
        require_once $path;
    }
}

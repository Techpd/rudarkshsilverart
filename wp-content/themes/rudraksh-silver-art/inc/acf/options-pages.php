<?php
/**
 * ACF Options Pages — site-wide settings accessible from WP Admin.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'acf/init', 'rsa_register_options_pages' );
function rsa_register_options_pages(): void {

    /* Root options page */
    acf_add_options_page( [
        'page_title'  => __( 'Theme Settings', 'rudraksh-silver-art' ),
        'menu_title'  => __( 'Theme Settings', 'rudraksh-silver-art' ),
        'menu_slug'   => 'rsa-theme-settings',
        'capability'  => 'manage_options',
        'icon_url'    => 'dashicons-admin-customizer',
        'position'    => 2,
        'redirect'    => true,
    ] );

    /* Sub-pages */
    $sub_pages = [
        [ 'Branding',          'rsa-branding',          'dashicons-art' ],
        [ 'Theme Design',      'rsa-theme-design',      'dashicons-admin-appearance' ],
        [ 'Contact Info',      'rsa-contact-info',      'dashicons-phone' ],
        [ 'Social Media',      'rsa-social-media',      'dashicons-share' ],
        [ 'Marketing Scripts', 'rsa-marketing-scripts', 'dashicons-chart-line' ],
        [ 'SMTP Settings',     'rsa-smtp-settings',     'dashicons-email-alt' ],
        [ 'Advanced Settings', 'rsa-advanced-settings', 'dashicons-admin-settings' ],
    ];

    foreach ( $sub_pages as [ $title, $slug, $icon ] ) {
        acf_add_options_sub_page( [
            'page_title'  => __( $title, 'rudraksh-silver-art' ),
            'menu_title'  => __( $title, 'rudraksh-silver-art' ),
            'menu_slug'   => $slug,
            'parent_slug' => 'rsa-theme-settings',
            'capability'  => 'manage_options',
        ] );
    }
}

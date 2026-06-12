<?php
/**
 * Register block patterns — one-click full-page templates.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', 'rsa_register_pattern_category' );
function rsa_register_pattern_category(): void {
    register_block_pattern_category( 'rudraksh-silver-art', [
        'label' => __( 'Rudraksh Silver Art', 'rudraksh-silver-art' ),
    ] );
}

add_action( 'init', 'rsa_register_block_patterns' );
function rsa_register_block_patterns(): void {
    $patterns_dir = RSA_DIR . '/patterns';
    $patterns     = [
        'homepage'         => __( 'Homepage',         'rudraksh-silver-art' ),
        'about'            => __( 'About Us',          'rudraksh-silver-art' ),
        'products-page'    => __( 'Products Page',     'rudraksh-silver-art' ),
        'contact'          => __( 'Contact Page',      'rudraksh-silver-art' ),
        'gallery-page'     => __( 'Gallery Page',      'rudraksh-silver-art' ),
        'testimonials-page'=> __( 'Testimonials Page', 'rudraksh-silver-art' ),
        'faq-page'         => __( 'FAQ Page',          'rudraksh-silver-art' ),
        'collections-page' => __( 'Collections Page',  'rudraksh-silver-art' ),
        'landing-page'     => __( 'Lead Landing Page', 'rudraksh-silver-art' ),
        'team-page'        => __( 'Team Page',         'rudraksh-silver-art' ),
    ];

    foreach ( $patterns as $slug => $title ) {
        $file = $patterns_dir . '/' . $slug . '.php';
        if ( ! file_exists( $file ) ) continue;

        ob_start();
        include $file;
        $content = ob_get_clean();

        register_block_pattern( 'rudraksh-silver-art/' . $slug, [
            'title'         => $title,
            'categories'    => [ 'rudraksh-silver-art' ],
            'description'   => sprintf( __( 'Full %s page template with Rudraksh Silver Art blocks.', 'rudraksh-silver-art' ), $title ),
            'content'       => $content,
            'inserter'      => true,
            'viewportWidth' => 1280,
        ] );
    }
}

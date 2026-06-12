<?php
/**
 * Register all custom Gutenberg blocks.
 * Each block uses render_callback (server-side rendering) for dynamic content.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', 'rsa_register_blocks' );
function rsa_register_blocks(): void {

    $blocks = [
        'hero-banner',
        'about-section',
        'image-with-content',
        'product-showcase',
        'product-categories',
        'collections-showcase',
        'feature-grid',
        'why-choose-us',
        'process-timeline',
        'statistics-counter',
        'testimonial-slider',
        'gallery-masonry',
        'faq-accordion',
        'team-section',
        'awards-recognition',
        'video-showcase',
        'cta-banner',
        'inquiry-form',
        'whatsapp-cta',
        'rich-content',
        'trust-indicators',
        'icon-grid',
        'certifications',
        'custom-html',
    ];

    foreach ( $blocks as $block_name ) {
        $block_dir = RSA_DIR . "/blocks/{$block_name}";
        if ( file_exists( $block_dir . '/block.json' ) ) {
            register_block_type( $block_dir );
        }
    }
}

/* Block category */
add_filter( 'block_categories_all', function( array $cats ): array {
    array_unshift( $cats, [
        'slug'  => 'rudraksh-silver-art',
        'title' => __( 'Rudraksh Silver Art', 'rudraksh-silver-art' ),
        'icon'  => 'star-filled',
    ] );
    return $cats;
} );

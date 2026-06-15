<?php
/**
 * Homepage hero slider — default slides & helpers.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Default hero slides (5 slides — bundled stock imagery).
 *
 * @return array<int, array<string, string>>
 */
function rsa_get_default_hero_slides(): array {
    return [
        [
            'eyebrow'    => __( 'Sacred Craftsmanship', 'rudraksh-silver-art' ),
            'heading'    => __( 'Exquisite Silver Art', 'rudraksh-silver-art' ),
            'heading_em' => __( 'Crafted for Eternity', 'rudraksh-silver-art' ),
            'subheading' => __( 'Handcrafted 925 sterling silver idols, murtis, and sacred artifacts — shaped by master artisans with four decades of devotion.', 'rudraksh-silver-art' ),
            'bg_image'   => rsa_stock_image( 'hero-bg-1' ),
            'product'    => rsa_stock_image( 'hero-product-1' ),
            'product_alt'=> __( 'Sterling silver jewelry and sacred art', 'rudraksh-silver-art' ),
        ],
        [
            'eyebrow'    => __( 'Artisan Heritage', 'rudraksh-silver-art' ),
            'heading'    => __( 'Hand-Forged with', 'rudraksh-silver-art' ),
            'heading_em' => __( 'Devotion & Precision', 'rudraksh-silver-art' ),
            'subheading' => __( 'Every piece passes through skilled hands in Mathura — from wax carving and casting to final polish — preserving timeless Vedic artistry.', 'rudraksh-silver-art' ),
            'bg_image'   => rsa_stock_image( 'hero-bg-2' ),
            'product'    => rsa_stock_image( 'hero-product-2' ),
            'product_alt'=> __( 'Artisan crafting silver artwork', 'rudraksh-silver-art' ),
        ],
        [
            'eyebrow'    => __( 'Pooja & Rituals', 'rudraksh-silver-art' ),
            'heading'    => __( 'Sacred Silver', 'rudraksh-silver-art' ),
            'heading_em' => __( 'For Every Ceremony', 'rudraksh-silver-art' ),
            'subheading' => __( 'Complete pooja thali sets, diyas, kalash, and temple essentials — hallmarked 925 silver for daily worship and festive celebrations.', 'rudraksh-silver-art' ),
            'bg_image'   => rsa_stock_image( 'hero-bg-3' ),
            'product'    => rsa_stock_image( 'hero-product-3' ),
            'product_alt'=> __( 'Silver pooja and ritual items', 'rudraksh-silver-art' ),
        ],
        [
            'eyebrow'    => __( '925 Sterling Silver', 'rudraksh-silver-art' ),
            'heading'    => __( 'Divine Idols', 'rudraksh-silver-art' ),
            'heading_em' => __( 'Hand-Carved Detail', 'rudraksh-silver-art' ),
            'subheading' => __( 'Ganesha, Lakshmi, Radha-Krishna, and Shiv Pariwar murtis — each idol meticulously finished with antique patina and gold gilding accents.', 'rudraksh-silver-art' ),
            'bg_image'   => rsa_stock_image( 'hero-bg-4' ),
            'product'    => rsa_stock_image( 'hero-product-4' ),
            'product_alt'=> __( 'Silver idol and murti craftsmanship', 'rudraksh-silver-art' ),
        ],
        [
            'eyebrow'    => __( 'Bespoke & Gifting', 'rudraksh-silver-art' ),
            'heading'    => __( 'Timeless Silver', 'rudraksh-silver-art' ),
            'heading_em' => __( 'Gifts of Grace', 'rudraksh-silver-art' ),
            'subheading' => __( 'Custom murtis, corporate gifting, and heirloom silver collections — designed for temples, weddings, and celebrations that last generations.', 'rudraksh-silver-art' ),
            'bg_image'   => rsa_stock_image( 'hero-bg-5' ),
            'product'    => rsa_stock_image( 'hero-product-5' ),
            'product_alt'=> __( 'Premium silver gift collection', 'rudraksh-silver-art' ),
        ],
    ];
}

/**
 * Hero slides for the homepage swiper (Customizer overrides per slide when set).
 *
 * @return array<int, array<string, string>>
 */
function rsa_get_hero_slides(): array {
    $slides = rsa_get_default_hero_slides();

    foreach ( $slides as $i => &$slide ) {
        $n = $i + 1;
        $slide['eyebrow']     = rsa_get( "rsa_hero_slide{$n}_eyebrow",     $slide['eyebrow'] );
        $slide['heading']      = rsa_get( "rsa_hero_slide{$n}_heading",      $slide['heading'] );
        $slide['heading_em']   = rsa_get( "rsa_hero_slide{$n}_heading_em",   $slide['heading_em'] );
        $slide['subheading']   = rsa_get( "rsa_hero_slide{$n}_subheading",   $slide['subheading'] );
        $slide['bg_image']     = rsa_get( "rsa_hero_slide{$n}_bg",          $slide['bg_image'] );
        $slide['product']      = rsa_get( "rsa_hero_slide{$n}_product",     $slide['product'] );
        $slide['product_alt']  = rsa_get( "rsa_hero_slide{$n}_product_alt",  $slide['product_alt'] );
    }
    unset( $slide );

    $slides = array_values( array_filter( $slides, fn( $s ) => ! empty( $s['heading'] ) ) );

    return apply_filters( 'rsa_hero_slides', $slides );
}

<?php
/**
 * Schema.org structured data — Organization, LocalBusiness, FAQ, Breadcrumb.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_head', 'rsa_output_global_schema' );
function rsa_output_global_schema(): void {

    $phone   = rsa_option( 'rsa_phone_number', '' );
    $email   = rsa_option( 'rsa_email_address', '' );
    $address = rsa_option( 'rsa_office_address', '' );
    $city    = rsa_option( 'rsa_city', 'Jaipur' );
    $state   = rsa_option( 'rsa_state', 'Rajasthan' );
    $pin     = rsa_option( 'rsa_pincode', '' );
    $map     = rsa_option( 'rsa_google_map_link', '' );
    $fb      = rsa_option( 'rsa_facebook', '' );
    $ig      = rsa_option( 'rsa_instagram', '' );
    $yt      = rsa_option( 'rsa_youtube', '' );

    $site_logo_id = attachment_url_to_postid( rsa_option( 'rsa_site_logo', [] )['url'] ?? '' );
    $logo_url     = ! empty( rsa_option( 'rsa_site_logo', [] )['url'] ) ? rsa_option( 'rsa_site_logo', [] )['url'] : '';

    $social_urls = array_filter( [ $fb, $ig, $yt ] );

    $schema = [
        '@context' => 'https://schema.org',
        '@graph'   => [
            [
                '@type'         => [ 'Organization', 'LocalBusiness' ],
                '@id'           => home_url( '/#organization' ),
                'name'          => get_bloginfo( 'name' ),
                'url'           => home_url(),
                'logo'          => $logo_url ? [ '@type' => 'ImageObject', 'url' => $logo_url ] : null,
                'description'   => get_bloginfo( 'description' ),
                'telephone'     => $phone ?: null,
                'email'         => $email ?: null,
                'address'       => [
                    '@type'           => 'PostalAddress',
                    'streetAddress'   => $address,
                    'addressLocality' => $city,
                    'addressRegion'   => $state,
                    'postalCode'      => $pin,
                    'addressCountry'  => 'IN',
                ],
                'geo'           => $map ? [ '@type' => 'GeoCoordinates' ] : null,
                'hasMap'        => $map ?: null,
                'sameAs'        => array_values( $social_urls ),
                'priceRange'    => '₹₹₹',
                'currenciesAccepted' => 'INR',
                'paymentAccepted'    => 'Cash, Bank Transfer, UPI',
                'openingHours'       => [ 'Mo-Sa 10:00-19:00' ],
                'servesCuisine'      => null,
            ],
            [
                '@type'      => 'WebSite',
                '@id'        => home_url( '/#website' ),
                'url'        => home_url(),
                'name'       => get_bloginfo( 'name' ),
                'publisher'  => [ '@id' => home_url( '/#organization' ) ],
                'potentialAction' => [
                    '@type'       => 'SearchAction',
                    'target'      => home_url( '/?s={search_term_string}' ),
                    'query-input' => 'required name=search_term_string',
                ],
            ],
        ],
    ];

    rsa_schema( array_map( fn($s) => array_filter( $s, fn($v) => $v !== null ), $schema['@graph'] )
        ? $schema
        : [] );
}

/* Breadcrumb schema */
add_action( 'wp_head', 'rsa_breadcrumb_schema' );
function rsa_breadcrumb_schema(): void {
    if ( is_front_page() ) return;

    $items = [];
    $pos   = 1;

    $items[] = [ '@type' => 'ListItem', 'position' => $pos++, 'name' => __( 'Home', 'rudraksh-silver-art' ), 'item' => home_url() ];

    if ( is_singular( 'rsa_product' ) ) {
        $items[] = [ '@type' => 'ListItem', 'position' => $pos++, 'name' => __( 'Products', 'rudraksh-silver-art' ), 'item' => get_post_type_archive_link( 'rsa_product' ) ];
        $cats = get_the_terms( get_the_ID(), 'rsa_product_cat' );
        if ( $cats && ! is_wp_error( $cats ) ) {
            $items[] = [ '@type' => 'ListItem', 'position' => $pos++, 'name' => $cats[0]->name, 'item' => get_term_link( $cats[0] ) ];
        }
        $items[] = [ '@type' => 'ListItem', 'position' => $pos++, 'name' => get_the_title(), 'item' => get_permalink() ];
    } elseif ( is_singular() ) {
        $items[] = [ '@type' => 'ListItem', 'position' => $pos++, 'name' => get_the_title(), 'item' => get_permalink() ];
    }

    if ( count( $items ) < 2 ) return;

    rsa_schema( [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $items,
    ] );
}

/* Product schema on single product pages */
add_action( 'wp_head', 'rsa_product_schema' );
function rsa_product_schema(): void {
    if ( ! is_singular( 'rsa_product' ) ) return;

    $product_id = get_the_ID();
    $purity     = get_field( 'rsa_product_purity',    $product_id );
    $weight     = get_field( 'rsa_product_weight',    $product_id );
    $short_desc = get_field( 'rsa_product_short_desc', $product_id );
    $thumb_url  = get_the_post_thumbnail_url( $product_id, 'rsa-product' );

    rsa_schema( [
        '@context'    => 'https://schema.org',
        '@type'       => 'Product',
        'name'        => get_the_title(),
        'description' => $short_desc ?: wp_trim_words( get_the_excerpt(), 30 ),
        'image'       => $thumb_url ?: null,
        'url'         => get_permalink(),
        'brand'       => [ '@type' => 'Brand', 'name' => get_bloginfo( 'name' ) ],
        'material'    => $purity ?: 'Sterling Silver 925',
        'offers'      => [
            '@type'         => 'Offer',
            'availability'  => 'https://schema.org/InStock',
            'priceCurrency' => 'INR',
            'seller'        => [ '@type' => 'Organization', '@id' => home_url( '/#organization' ) ],
        ],
    ] );
}

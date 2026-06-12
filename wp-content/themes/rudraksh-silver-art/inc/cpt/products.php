<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', 'rsa_register_cpt_product' );
function rsa_register_cpt_product(): void {
    $labels = [
        'name'               => __( 'Products',           'rudraksh-silver-art' ),
        'singular_name'      => __( 'Product',            'rudraksh-silver-art' ),
        'menu_name'          => __( 'Products',           'rudraksh-silver-art' ),
        'add_new'            => __( 'Add New',            'rudraksh-silver-art' ),
        'add_new_item'       => __( 'Add New Product',    'rudraksh-silver-art' ),
        'edit_item'          => __( 'Edit Product',       'rudraksh-silver-art' ),
        'new_item'           => __( 'New Product',        'rudraksh-silver-art' ),
        'view_item'          => __( 'View Product',       'rudraksh-silver-art' ),
        'search_items'       => __( 'Search Products',    'rudraksh-silver-art' ),
        'not_found'          => __( 'No products found',  'rudraksh-silver-art' ),
        'not_found_in_trash' => __( 'No products in trash', 'rudraksh-silver-art' ),
    ];
    register_post_type( 'rsa_product', [
        'labels'             => $labels,
        'public'             => true,
        'show_in_rest'       => true,
        'has_archive'        => 'products',
        'rewrite'            => [ 'slug' => 'product', 'with_front' => false ],
        'menu_icon'          => 'dashicons-star-filled',
        'menu_position'      => 5,
        'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions' ],
        'show_in_nav_menus'  => true,
        'taxonomies'         => [ 'rsa_product_cat', 'rsa_material' ],
    ] );

    /* Product Category taxonomy */
    register_taxonomy( 'rsa_product_cat', 'rsa_product', [
        'labels'            => [
            'name'          => __( 'Product Categories', 'rudraksh-silver-art' ),
            'singular_name' => __( 'Product Category',  'rudraksh-silver-art' ),
            'add_new_item'  => __( 'Add New Category',   'rudraksh-silver-art' ),
        ],
        'hierarchical'      => true,
        'public'            => true,
        'show_in_rest'      => true,
        'rewrite'           => [ 'slug' => 'product-category' ],
        'show_admin_column' => true,
    ] );

    /* Material taxonomy */
    register_taxonomy( 'rsa_material', 'rsa_product', [
        'labels'            => [
            'name'          => __( 'Materials', 'rudraksh-silver-art' ),
            'singular_name' => __( 'Material',  'rudraksh-silver-art' ),
        ],
        'hierarchical'      => false,
        'public'            => true,
        'show_in_rest'      => true,
        'rewrite'           => [ 'slug' => 'material' ],
        'show_admin_column' => true,
    ] );
}

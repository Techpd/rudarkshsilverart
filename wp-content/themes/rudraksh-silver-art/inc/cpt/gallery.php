<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', 'rsa_register_cpt_gallery' );
function rsa_register_cpt_gallery(): void {
    register_post_type( 'rsa_gallery', [
        'labels'        => [
            'name'          => __( 'Gallery',           'rudraksh-silver-art' ),
            'singular_name' => __( 'Gallery Item',      'rudraksh-silver-art' ),
            'add_new_item'  => __( 'Add Gallery Item',  'rudraksh-silver-art' ),
        ],
        'public'        => false,
        'show_ui'       => true,
        'show_in_rest'  => true,
        'menu_icon'     => 'dashicons-format-gallery',
        'menu_position' => 10,
        'supports'      => [ 'title', 'thumbnail', 'editor' ],
        'taxonomies'    => [ 'rsa_gallery_cat' ],
    ] );

    register_taxonomy( 'rsa_gallery_cat', 'rsa_gallery', [
        'labels'       => [
            'name'          => __( 'Gallery Categories', 'rudraksh-silver-art' ),
            'singular_name' => __( 'Gallery Category',  'rudraksh-silver-art' ),
        ],
        'hierarchical' => true,
        'public'       => false,
        'show_ui'      => true,
        'show_in_rest' => true,
    ] );
}

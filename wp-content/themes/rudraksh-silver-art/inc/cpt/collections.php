<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', 'rsa_register_cpt_collection' );
function rsa_register_cpt_collection(): void {
    register_post_type( 'rsa_collection', [
        'labels'        => [
            'name'          => __( 'Collections',        'rudraksh-silver-art' ),
            'singular_name' => __( 'Collection',         'rudraksh-silver-art' ),
            'add_new_item'  => __( 'Add New Collection', 'rudraksh-silver-art' ),
            'edit_item'     => __( 'Edit Collection',    'rudraksh-silver-art' ),
        ],
        'public'        => true,
        'show_in_rest'  => true,
        'has_archive'   => 'collections',
        'rewrite'       => [ 'slug' => 'collections', 'with_front' => false ],
        'menu_icon'     => 'dashicons-portfolio',
        'menu_position' => 6,
        'supports'      => [ 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ],
    ] );
}

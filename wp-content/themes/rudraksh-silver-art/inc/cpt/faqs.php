<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', 'rsa_register_cpt_faq' );
function rsa_register_cpt_faq(): void {
    register_post_type( 'rsa_faq', [
        'labels'        => [
            'name'          => __( 'FAQs',        'rudraksh-silver-art' ),
            'singular_name' => __( 'FAQ',         'rudraksh-silver-art' ),
            'add_new_item'  => __( 'Add New FAQ', 'rudraksh-silver-art' ),
        ],
        'public'        => false,
        'show_ui'       => true,
        'show_in_rest'  => true,
        'menu_icon'     => 'dashicons-editor-help',
        'menu_position' => 8,
        'supports'      => [ 'title', 'editor' ],
    ] );

    register_taxonomy( 'rsa_faq_cat', 'rsa_faq', [
        'labels'       => [
            'name'          => __( 'FAQ Categories', 'rudraksh-silver-art' ),
            'singular_name' => __( 'FAQ Category',  'rudraksh-silver-art' ),
        ],
        'hierarchical' => true,
        'public'       => false,
        'show_ui'      => true,
        'show_in_rest' => true,
    ] );
}

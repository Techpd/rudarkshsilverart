<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', 'rsa_register_cpt_testimonial' );
function rsa_register_cpt_testimonial(): void {
    register_post_type( 'rsa_testimonial', [
        'labels'        => [
            'name'          => __( 'Testimonials',        'rudraksh-silver-art' ),
            'singular_name' => __( 'Testimonial',         'rudraksh-silver-art' ),
            'add_new_item'  => __( 'Add New Testimonial', 'rudraksh-silver-art' ),
        ],
        'public'        => false,
        'show_ui'       => true,
        'show_in_rest'  => true,
        'menu_icon'     => 'dashicons-format-quote',
        'menu_position' => 7,
        'supports'      => [ 'title', 'editor', 'thumbnail' ],
    ] );
}

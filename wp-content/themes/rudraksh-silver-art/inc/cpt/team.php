<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', 'rsa_register_cpt_team' );
function rsa_register_cpt_team(): void {
    register_post_type( 'rsa_team', [
        'labels'        => [
            'name'          => __( 'Team Members',        'rudraksh-silver-art' ),
            'singular_name' => __( 'Team Member',         'rudraksh-silver-art' ),
            'add_new_item'  => __( 'Add New Team Member', 'rudraksh-silver-art' ),
        ],
        'public'        => false,
        'show_ui'       => true,
        'show_in_rest'  => true,
        'menu_icon'     => 'dashicons-groups',
        'menu_position' => 9,
        'supports'      => [ 'title', 'editor', 'thumbnail' ],
    ] );
}

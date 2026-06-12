<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'acf/init', 'rsa_acf_social_fields' );
function rsa_acf_social_fields(): void {
    acf_add_local_field_group( [
        'key'    => 'group_rsa_social',
        'title'  => 'Social Media',
        'fields' => [
            [ 'key' => 'field_rsa_facebook',   'label' => 'Facebook URL',   'name' => 'rsa_facebook',   'type' => 'url' ],
            [ 'key' => 'field_rsa_instagram',  'label' => 'Instagram URL',  'name' => 'rsa_instagram',  'type' => 'url' ],
            [ 'key' => 'field_rsa_youtube',    'label' => 'YouTube URL',    'name' => 'rsa_youtube',    'type' => 'url' ],
            [ 'key' => 'field_rsa_linkedin',   'label' => 'LinkedIn URL',   'name' => 'rsa_linkedin',   'type' => 'url' ],
            [ 'key' => 'field_rsa_pinterest',  'label' => 'Pinterest URL',  'name' => 'rsa_pinterest',  'type' => 'url' ],
            [ 'key' => 'field_rsa_twitter',    'label' => 'X / Twitter URL', 'name' => 'rsa_twitter',   'type' => 'url' ],
        ],
        'location'   => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'rsa-social-media' ] ] ],
        'menu_order' => 0,
    ] );
}

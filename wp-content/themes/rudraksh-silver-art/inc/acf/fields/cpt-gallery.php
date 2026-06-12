<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'acf/init', 'rsa_acf_gallery_fields' );
function rsa_acf_gallery_fields(): void {
    acf_add_local_field_group( [
        'key'    => 'group_rsa_gallery',
        'title'  => 'Gallery Details',
        'fields' => [
            [ 'key' => 'field_rsa_gallery_images', 'label' => 'Gallery Images',  'name' => 'rsa_gallery_images', 'type' => 'gallery', 'return_format' => 'array', 'preview_size' => 'medium' ],
            [ 'key' => 'field_rsa_gallery_caption', 'label' => 'Caption',        'name' => 'rsa_gallery_caption', 'type' => 'text' ],
            [ 'key' => 'field_rsa_gallery_event',   'label' => 'Event / Context', 'name' => 'rsa_gallery_event',   'type' => 'text', 'placeholder' => 'e.g. Puja Ceremony, Exhibition 2024' ],
        ],
        'location'   => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'rsa_gallery' ] ] ],
        'menu_order' => 0,
    ] );
}

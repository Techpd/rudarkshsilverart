<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'acf/init', 'rsa_acf_testimonial_fields' );
function rsa_acf_testimonial_fields(): void {
    acf_add_local_field_group( [
        'key'    => 'group_rsa_testimonial',
        'title'  => 'Testimonial Details',
        'fields' => [
            [ 'key' => 'field_rsa_testi_author',   'label' => 'Customer Name',     'name' => 'rsa_testi_author',   'type' => 'text',   'required' => 1 ],
            [ 'key' => 'field_rsa_testi_location',  'label' => 'City / Location',   'name' => 'rsa_testi_location',  'type' => 'text' ],
            [ 'key' => 'field_rsa_testi_rating',    'label' => 'Rating (1–5)',       'name' => 'rsa_testi_rating',    'type' => 'select', 'choices' => [ '5' => '5 Stars', '4' => '4 Stars', '3' => '3 Stars', '2' => '2 Stars', '1' => '1 Star' ], 'default_value' => '5' ],
            [ 'key' => 'field_rsa_testi_product',   'label' => 'Product Purchased', 'name' => 'rsa_testi_product',   'type' => 'text' ],
            [ 'key' => 'field_rsa_testi_video',     'label' => 'Video Testimonial URL (YouTube/Vimeo)', 'name' => 'rsa_testi_video', 'type' => 'url' ],
            [ 'key' => 'field_rsa_testi_featured',  'label' => 'Featured Testimonial', 'name' => 'rsa_testi_featured', 'type' => 'true_false', 'default_value' => 0 ],
        ],
        'location'   => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'rsa_testimonial' ] ] ],
        'menu_order' => 0,
    ] );
}

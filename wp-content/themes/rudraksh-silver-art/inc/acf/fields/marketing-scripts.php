<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'acf/init', 'rsa_acf_marketing_fields' );
function rsa_acf_marketing_fields(): void {
    acf_add_local_field_group( [
        'key'    => 'group_rsa_marketing',
        'title'  => 'Marketing Scripts',
        'fields' => [
            [ 'key' => 'field_rsa_google_analytics',    'label' => 'Google Analytics ID (G-XXXXXXX)', 'name' => 'rsa_google_analytics',    'type' => 'text', 'placeholder' => 'G-XXXXXXXXXX' ],
            [ 'key' => 'field_rsa_google_tag_manager',  'label' => 'GTM Container ID (GTM-XXXX)',      'name' => 'rsa_google_tag_manager',  'type' => 'text', 'placeholder' => 'GTM-XXXXXXX' ],
            [ 'key' => 'field_rsa_meta_pixel',          'label' => 'Meta / Facebook Pixel ID',         'name' => 'rsa_meta_pixel',          'type' => 'text', 'placeholder' => '1234567890' ],
            [ 'key' => 'field_rsa_custom_tracking',     'label' => 'Custom Tracking Scripts',          'name' => 'rsa_custom_tracking',     'type' => 'textarea', 'rows' => 5, 'instructions' => 'Raw script tags (e.g. Hotjar, Clarity, etc.)' ],
        ],
        'location'   => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'rsa-marketing-scripts' ] ] ],
        'menu_order' => 0,
    ] );
}

<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'acf/init', 'rsa_acf_branding_fields' );
function rsa_acf_branding_fields(): void {
    acf_add_local_field_group( [
        'key'      => 'group_rsa_branding',
        'title'    => 'Branding',
        'fields'   => [
            [ 'key' => 'field_rsa_site_logo',    'label' => 'Site Logo (Desktop)',  'name' => 'rsa_site_logo',    'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium' ],
            [ 'key' => 'field_rsa_footer_logo',  'label' => 'Footer Logo',          'name' => 'rsa_footer_logo',  'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium' ],
            [ 'key' => 'field_rsa_mobile_logo',  'label' => 'Mobile Logo',          'name' => 'rsa_mobile_logo',  'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium' ],
            [ 'key' => 'field_rsa_favicon',      'label' => 'Favicon (32×32 px)',   'name' => 'rsa_favicon',      'type' => 'image', 'return_format' => 'array', 'preview_size' => 'thumbnail' ],
            [ 'key' => 'field_rsa_loader_logo',  'label' => 'Page Loader Logo',     'name' => 'rsa_loader_logo',  'type' => 'image', 'return_format' => 'array', 'preview_size' => 'thumbnail' ],
            [ 'key' => 'field_rsa_site_tagline', 'label' => 'Brand Tagline',        'name' => 'rsa_site_tagline', 'type' => 'text', 'placeholder' => 'e.g. Crafted in Silver, Blessed in Gold' ],
        ],
        'location' => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'rsa-branding' ] ] ],
        'menu_order' => 0,
    ] );
}

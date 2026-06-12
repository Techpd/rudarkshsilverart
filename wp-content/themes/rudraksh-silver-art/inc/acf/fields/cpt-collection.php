<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'acf/init', 'rsa_acf_collection_fields' );
function rsa_acf_collection_fields(): void {
    acf_add_local_field_group( [
        'key'    => 'group_rsa_collection',
        'title'  => 'Collection Details',
        'fields' => [
            [ 'key' => 'field_rsa_col_banner',    'label' => 'Collection Banner',      'name' => 'rsa_col_banner',    'type' => 'image',        'return_format' => 'array', 'preview_size' => 'medium' ],
            [ 'key' => 'field_rsa_col_highlight',  'label' => 'Collection Highlight',   'name' => 'rsa_col_highlight',  'type' => 'text' ],
            [ 'key' => 'field_rsa_col_products',   'label' => 'Products in Collection', 'name' => 'rsa_col_products',   'type' => 'relationship', 'post_type' => [ 'rsa_product' ], 'return_format' => 'id' ],
            [ 'key' => 'field_rsa_col_icon',       'label' => 'Collection Icon',        'name' => 'rsa_col_icon',       'type' => 'image', 'return_format' => 'array' ],
        ],
        'location'   => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'rsa_collection' ] ] ],
        'menu_order' => 0,
    ] );
}

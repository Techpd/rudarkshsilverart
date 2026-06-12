<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'acf/init', 'rsa_acf_faq_fields' );
function rsa_acf_faq_fields(): void {
    acf_add_local_field_group( [
        'key'    => 'group_rsa_faq',
        'title'  => 'FAQ Details',
        'fields' => [
            [ 'key' => 'field_rsa_faq_order', 'label' => 'Display Order', 'name' => 'rsa_faq_order', 'type' => 'number', 'default_value' => 10 ],
        ],
        'location'   => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'rsa_faq' ] ] ],
        'menu_order' => 0,
    ] );
}

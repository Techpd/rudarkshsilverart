<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'acf/init', 'rsa_acf_advanced_fields' );
function rsa_acf_advanced_fields(): void {
    acf_add_local_field_group( [
        'key'    => 'group_rsa_advanced',
        'title'  => 'Advanced Settings',
        'fields' => [
            [ 'key' => 'field_rsa_header_scripts', 'label' => 'Header Scripts (before </head>)', 'name' => 'rsa_header_scripts', 'type' => 'textarea', 'rows' => 6, 'instructions' => 'Raw HTML/script tags injected into <head>.' ],
            [ 'key' => 'field_rsa_footer_scripts', 'label' => 'Footer Scripts (before </body>)', 'name' => 'rsa_footer_scripts', 'type' => 'textarea', 'rows' => 6 ],
            [ 'key' => 'field_rsa_custom_css',     'label' => 'Custom CSS',                      'name' => 'rsa_custom_css',     'type' => 'textarea', 'rows' => 10, 'instructions' => 'Plain CSS — no <style> tags needed.' ],
            [ 'key' => 'field_rsa_custom_js',      'label' => 'Custom JavaScript',               'name' => 'rsa_custom_js',      'type' => 'textarea', 'rows' => 10, 'instructions' => 'Plain JS — no <script> tags needed.' ],
            [ 'key' => 'field_rsa_maintenance_mode','label' => 'Maintenance Mode',               'name' => 'rsa_maintenance_mode','type' => 'true_false', 'default_value' => 0, 'instructions' => 'Shows a maintenance page to non-admins.' ],
            [ 'key' => 'field_rsa_maintenance_msg', 'label' => 'Maintenance Message',            'name' => 'rsa_maintenance_msg', 'type' => 'wysiwyg', 'media_upload' => 0, 'conditional_logic' => [ [ [ 'field' => 'field_rsa_maintenance_mode', 'operator' => '==', 'value' => '1' ] ] ] ],
        ],
        'location'   => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'rsa-advanced-settings' ] ] ],
        'menu_order' => 0,
    ] );
}

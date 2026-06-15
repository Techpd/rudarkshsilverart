<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'acf/init', 'rsa_acf_theme_design_fields' );
function rsa_acf_theme_design_fields(): void {
    acf_add_local_field_group( [
        'key'    => 'group_rsa_theme_design',
        'title'  => 'Theme Design',
        'fields' => [
            /* Colors */
            [ 'key' => 'field_rsa_colors_tab',       'label' => 'Brand Colors',      'name' => '',                     'type' => 'tab' ],
            [ 'key' => 'field_rsa_primary_color',    'label' => 'Primary Color',     'name' => 'rsa_primary_color',    'type' => 'color_picker', 'default_value' => '#d4a843' ],
            [ 'key' => 'field_rsa_secondary_color',  'label' => 'Secondary Color',   'name' => 'rsa_secondary_color',  'type' => 'color_picker', 'default_value' => '#2b2118' ],
            [ 'key' => 'field_rsa_accent_color',     'label' => 'Accent Color',      'name' => 'rsa_accent_color',     'type' => 'color_picker', 'default_value' => '#b8860b' ],
            [ 'key' => 'field_rsa_light_color',      'label' => 'Light/BG Color',    'name' => 'rsa_light_color',      'type' => 'color_picker', 'default_value' => '#fdfaf5' ],
            [ 'key' => 'field_rsa_dark_color',       'label' => 'Dark/Text Color',   'name' => 'rsa_dark_color',       'type' => 'color_picker', 'default_value' => '#5a4a38' ],
            /* Typography */
            [ 'key' => 'field_rsa_typography_tab',   'label' => 'Typography',        'name' => '',                     'type' => 'tab' ],
            [ 'key' => 'field_rsa_heading_font',     'label' => 'Heading Font',      'name' => 'rsa_heading_font',     'type' => 'select', 'choices' => [ 'Cormorant Garamond' => 'Cormorant Garamond', 'Playfair Display' => 'Playfair Display', 'EB Garamond' => 'EB Garamond', 'Libre Baskerville' => 'Libre Baskerville', 'Cinzel' => 'Cinzel' ], 'default_value' => 'Cormorant Garamond' ],
            [ 'key' => 'field_rsa_body_font',        'label' => 'Body Font',         'name' => 'rsa_body_font',        'type' => 'select', 'choices' => [ 'Jost' => 'Jost', 'Inter' => 'Inter', 'DM Sans' => 'DM Sans', 'Nunito Sans' => 'Nunito Sans', 'Poppins' => 'Poppins' ], 'default_value' => 'Nunito Sans' ],
            [ 'key' => 'field_rsa_base_font_size',   'label' => 'Base Font Size (px)', 'name' => 'rsa_base_font_size', 'type' => 'number', 'default_value' => 16, 'min' => 12, 'max' => 24 ],
            /* Layout */
            [ 'key' => 'field_rsa_layout_tab',       'label' => 'Layout',            'name' => '',                     'type' => 'tab' ],
            [ 'key' => 'field_rsa_container_width',  'label' => 'Container Width (px)', 'name' => 'rsa_container_width', 'type' => 'number', 'default_value' => 1280, 'min' => 960, 'max' => 1600 ],
            [ 'key' => 'field_rsa_border_radius',    'label' => 'Border Radius (px)', 'name' => 'rsa_border_radius',   'type' => 'number', 'default_value' => 4, 'min' => 0, 'max' => 24 ],
            [ 'key' => 'field_rsa_btn_style',        'label' => 'Button Style',      'name' => 'rsa_btn_style',        'type' => 'select', 'choices' => [ 'sharp' => 'Sharp', 'rounded' => 'Rounded', 'pill' => 'Pill' ], 'default_value' => 'rounded' ],
            [ 'key' => 'field_rsa_enable_loader',    'label' => 'Enable Page Loader', 'name' => 'rsa_enable_loader',   'type' => 'true_false', 'default_value' => 1 ],
            [ 'key' => 'field_rsa_enable_cursor',    'label' => 'Enable Custom Cursor', 'name' => 'rsa_enable_cursor', 'type' => 'true_false', 'default_value' => 0 ],
        ],
        'location'   => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'rsa-theme-design' ] ] ],
        'menu_order' => 0,
    ] );
}

<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'acf/init', 'rsa_acf_product_fields' );
function rsa_acf_product_fields(): void {
    acf_add_local_field_group( [
        'key'    => 'group_rsa_product',
        'title'  => 'Product Details',
        'fields' => [
            /* Gallery */
            [ 'key' => 'field_rsa_product_gallery',      'label' => 'Product Gallery',         'name' => 'rsa_product_gallery',       'type' => 'gallery',   'return_format' => 'array', 'preview_size' => 'medium' ],
            /* Short description */
            [ 'key' => 'field_rsa_product_short_desc',   'label' => 'Short Description',       'name' => 'rsa_product_short_desc',    'type' => 'textarea',  'rows' => 3 ],
            /* Features repeater */
            [ 'key' => 'field_rsa_product_features',     'label' => 'Product Features',        'name' => 'rsa_product_features',      'type' => 'repeater', 'layout' => 'table', 'button_label' => 'Add Feature', 'sub_fields' => [
                [ 'key' => 'field_rsa_product_feature_item', 'label' => 'Feature', 'name' => 'feature', 'type' => 'text', 'column_width' => '' ],
            ]],
            /* Specifications */
            [ 'key' => 'field_rsa_product_specs',        'label' => 'Specifications',          'name' => 'rsa_product_specs',         'type' => 'repeater', 'layout' => 'table', 'button_label' => 'Add Spec', 'sub_fields' => [
                [ 'key' => 'field_rsa_spec_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text' ],
                [ 'key' => 'field_rsa_spec_value', 'label' => 'Value', 'name' => 'value', 'type' => 'text' ],
            ]],
            /* CTA */
            [ 'key' => 'field_rsa_product_cta_text',     'label' => 'CTA Button Text',         'name' => 'rsa_product_cta_text',      'type' => 'text',      'default_value' => 'Enquire Now' ],
            [ 'key' => 'field_rsa_product_cta_type',     'label' => 'CTA Type',                'name' => 'rsa_product_cta_type',      'type' => 'select',    'choices' => [ 'whatsapp' => 'WhatsApp', 'form' => 'Inquiry Form', 'phone' => 'Phone Call', 'email' => 'Email' ], 'default_value' => 'whatsapp' ],
            [ 'key' => 'field_rsa_product_badge',        'label' => 'Badge (e.g. Bestseller)', 'name' => 'rsa_product_badge',         'type' => 'text' ],
            [ 'key' => 'field_rsa_product_weight',       'label' => 'Weight / Size',           'name' => 'rsa_product_weight',        'type' => 'text',      'placeholder' => 'e.g. 500g / 12 inches' ],
            [ 'key' => 'field_rsa_product_purity',       'label' => 'Silver Purity',           'name' => 'rsa_product_purity',        'type' => 'text',      'placeholder' => 'e.g. 925 Sterling Silver' ],
            [ 'key' => 'field_rsa_product_customizable', 'label' => 'Available for Customization', 'name' => 'rsa_product_customizable', 'type' => 'true_false', 'default_value' => 1 ],
            [ 'key' => 'field_rsa_product_related',      'label' => 'Related Products',        'name' => 'rsa_product_related',       'type' => 'relationship', 'post_type' => [ 'rsa_product' ], 'max' => 4, 'return_format' => 'id' ],
        ],
        'location'   => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'rsa_product' ] ] ],
        'menu_order' => 0,
    ] );
}

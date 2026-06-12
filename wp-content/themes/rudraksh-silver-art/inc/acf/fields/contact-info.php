<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'acf/init', 'rsa_acf_contact_fields' );
function rsa_acf_contact_fields(): void {
    acf_add_local_field_group( [
        'key'    => 'group_rsa_contact',
        'title'  => 'Contact Information',
        'fields' => [
            [ 'key' => 'field_rsa_phone_number',     'label' => 'Primary Phone',     'name' => 'rsa_phone_number',     'type' => 'text', 'placeholder' => '+91 98765 43210' ],
            [ 'key' => 'field_rsa_phone_number_2',   'label' => 'Secondary Phone',   'name' => 'rsa_phone_number_2',   'type' => 'text' ],
            [ 'key' => 'field_rsa_whatsapp_number',  'label' => 'WhatsApp Number',   'name' => 'rsa_whatsapp_number',  'type' => 'text', 'placeholder' => '919876543210 (country code, no +)' ],
            [ 'key' => 'field_rsa_email_address',    'label' => 'Primary Email',     'name' => 'rsa_email_address',    'type' => 'email' ],
            [ 'key' => 'field_rsa_email_address_2',  'label' => 'Sales Email',       'name' => 'rsa_email_address_2',  'type' => 'email' ],
            [ 'key' => 'field_rsa_office_address',   'label' => 'Office Address',    'name' => 'rsa_office_address',   'type' => 'textarea', 'rows' => 3 ],
            [ 'key' => 'field_rsa_city',             'label' => 'City',              'name' => 'rsa_city',             'type' => 'text', 'default_value' => 'Jaipur' ],
            [ 'key' => 'field_rsa_state',            'label' => 'State',             'name' => 'rsa_state',            'type' => 'text', 'default_value' => 'Rajasthan' ],
            [ 'key' => 'field_rsa_pincode',          'label' => 'Pincode',           'name' => 'rsa_pincode',          'type' => 'text' ],
            [ 'key' => 'field_rsa_google_map_link',  'label' => 'Google Maps URL',   'name' => 'rsa_google_map_link',  'type' => 'url' ],
            [ 'key' => 'field_rsa_google_map_embed', 'label' => 'Google Maps Embed (iframe src)', 'name' => 'rsa_google_map_embed', 'type' => 'textarea', 'rows' => 2 ],
            [ 'key' => 'field_rsa_business_hours',   'label' => 'Business Hours',    'name' => 'rsa_business_hours',   'type' => 'textarea', 'rows' => 3, 'placeholder' => "Mon–Sat: 10am – 7pm\nSunday: Closed" ],
        ],
        'location'   => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'rsa-contact-info' ] ] ],
        'menu_order' => 0,
    ] );
}

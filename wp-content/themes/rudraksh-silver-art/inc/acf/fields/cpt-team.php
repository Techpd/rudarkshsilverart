<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'acf/init', 'rsa_acf_team_fields' );
function rsa_acf_team_fields(): void {
    acf_add_local_field_group( [
        'key'    => 'group_rsa_team',
        'title'  => 'Team Member Details',
        'fields' => [
            [ 'key' => 'field_rsa_team_designation', 'label' => 'Designation',       'name' => 'rsa_team_designation', 'type' => 'text', 'required' => 1 ],
            [ 'key' => 'field_rsa_team_experience',  'label' => 'Years of Experience', 'name' => 'rsa_team_experience', 'type' => 'text', 'placeholder' => 'e.g. 20+ years' ],
            [ 'key' => 'field_rsa_team_speciality',  'label' => 'Specialisation',     'name' => 'rsa_team_speciality', 'type' => 'text' ],
            [ 'key' => 'field_rsa_team_linkedin',    'label' => 'LinkedIn URL',        'name' => 'rsa_team_linkedin',   'type' => 'url' ],
            [ 'key' => 'field_rsa_team_order',       'label' => 'Display Order',       'name' => 'rsa_team_order',      'type' => 'number', 'default_value' => 10 ],
        ],
        'location'   => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'rsa_team' ] ] ],
        'menu_order' => 0,
    ] );
}

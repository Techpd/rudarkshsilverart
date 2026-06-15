<?php
/**
 * Create / locate the theme inquiry form in Gravity Forms.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'after_switch_theme', 'rsa_gf_ensure_inquiry_form' );
add_action( 'admin_init', 'rsa_gf_ensure_inquiry_form' );

function rsa_gf_ensure_inquiry_form(): void {
    if ( ! class_exists( 'GFAPI' ) ) {
        return;
    }

    $stored_id = (int) get_option( RSA_GF_INQUIRY_OPTION, 0 );
    if ( $stored_id && GFAPI::get_form( $stored_id ) ) {
        rsa_gf_sync_customizer_form_id( $stored_id );
        return;
    }

    $existing = rsa_gf_find_form_by_title( RSA_GF_INQUIRY_TITLE );
    if ( $existing ) {
        update_option( RSA_GF_INQUIRY_OPTION, $existing );
        rsa_gf_sync_customizer_form_id( $existing );
        return;
    }

    $form_id = rsa_gf_create_inquiry_form();
    if ( is_wp_error( $form_id ) || ! $form_id ) {
        return;
    }

    update_option( RSA_GF_INQUIRY_OPTION, (int) $form_id );
    rsa_gf_sync_customizer_form_id( (int) $form_id );
}

function rsa_gf_sync_customizer_form_id( int $form_id ): void {
    if ( ! $form_id ) {
        return;
    }
    $current = (int) get_theme_mod( 'rsa_gf_inquiry_form_id', 0 );
    if ( $current !== $form_id ) {
        set_theme_mod( 'rsa_gf_inquiry_form_id', $form_id );
    }
}

function rsa_gf_find_form_by_title( string $title ): int {
    $forms = GFAPI::get_forms();
    foreach ( (array) $forms as $form ) {
        if ( rgar( $form, 'title' ) === $title ) {
            return (int) rgar( $form, 'id' );
        }
    }
    return 0;
}

function rsa_gf_create_inquiry_form() {
    $product_choices = [
        [ 'text' => __( 'Select a category…', 'rudraksh-silver-art' ), 'value' => '', 'isSelected' => true ],
    ];

    if ( taxonomy_exists( 'rsa_product_cat' ) ) {
        $terms = get_terms( [ 'taxonomy' => 'rsa_product_cat', 'hide_empty' => false ] );
        if ( ! is_wp_error( $terms ) ) {
            foreach ( $terms as $term ) {
                $product_choices[] = [
                    'text'       => $term->name,
                    'value'      => $term->name,
                    'isSelected' => false,
                ];
            }
        }
    }

    $product_choices[] = [ 'text' => __( 'Custom Order', 'rudraksh-silver-art' ), 'value' => 'Custom Order', 'isSelected' => false ];
    $product_choices[] = [ 'text' => __( 'Other', 'rudraksh-silver-art' ), 'value' => 'Other', 'isSelected' => false ];

    $form = [
        'title'                => RSA_GF_INQUIRY_TITLE,
        'description'          => __( 'Fill the form and our team will reach you within 24 hours.', 'rudraksh-silver-art' ),
        'labelPlacement'       => 'top_label',
        'descriptionPlacement' => 'below',
        'cssClass'             => 'rsa-gform rsa-gform--inquiry',
        'theme'                => 'legacy',
        'markupVersion'        => 1,
        'button'               => [
            'type' => 'text',
            'text' => __( 'Send Enquiry', 'rudraksh-silver-art' ),
        ],
        'confirmations' => [
            'default' => [
                'id'          => 'default',
                'name'        => __( 'Default Confirmation', 'rudraksh-silver-art' ),
                'isDefault'   => true,
                'type'        => 'message',
                'message'     => __( 'Thank you! We have received your enquiry and will contact you within 24 hours.', 'rudraksh-silver-art' ),
                'url'         => '',
                'pageId'      => '',
                'queryString' => '',
            ],
        ],
        'notifications' => [
            'default' => [
                'id'       => 'default',
                'name'     => __( 'Admin Notification', 'rudraksh-silver-art' ),
                'isActive' => true,
                'to'       => '{admin_email}',
                'subject'  => __( 'New website enquiry — {form_title}', 'rudraksh-silver-art' ),
                'message'  => '{all_fields}',
            ],
        ],
        'fields' => [
            [
                'type'        => 'text',
                'id'          => 1,
                'label'       => __( 'Full Name', 'rudraksh-silver-art' ),
                'isRequired'  => true,
                'placeholder' => __( 'Your full name', 'rudraksh-silver-art' ),
                'size'        => 'medium',
                'cssClass'    => 'rsa-gform__col rsa-gform__col--half',
            ],
            [
                'type'        => 'email',
                'id'          => 2,
                'label'       => __( 'Email Address', 'rudraksh-silver-art' ),
                'isRequired'  => true,
                'placeholder' => __( 'your@email.com', 'rudraksh-silver-art' ),
                'size'        => 'medium',
                'cssClass'    => 'rsa-gform__col rsa-gform__col--half',
            ],
            [
                'type'        => 'phone',
                'id'          => 3,
                'label'       => __( 'Phone Number', 'rudraksh-silver-art' ),
                'isRequired'  => false,
                'placeholder' => __( '+91 00000 00000', 'rudraksh-silver-art' ),
                'size'        => 'medium',
                'cssClass'    => 'rsa-gform__col rsa-gform__col--half',
            ],
            [
                'type'        => 'select',
                'id'          => 4,
                'label'       => __( 'Product Interest', 'rudraksh-silver-art' ),
                'isRequired'  => false,
                'choices'     => $product_choices,
                'size'        => 'medium',
                'cssClass'    => 'rsa-gform__col rsa-gform__col--half',
            ],
            [
                'type'        => 'textarea',
                'id'          => 5,
                'label'       => __( 'Your Message', 'rudraksh-silver-art' ),
                'isRequired'  => false,
                'placeholder' => __( 'Describe your requirement, budget, and timeline…', 'rudraksh-silver-art' ),
                'size'        => 'medium',
                'cssClass'    => 'rsa-gform__col rsa-gform__col--full',
            ],
        ],
    ];

    return GFAPI::add_form( $form );
}

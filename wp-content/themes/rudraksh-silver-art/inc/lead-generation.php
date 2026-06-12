<?php
/**
 * Lead Generation — AJAX form handler, email notifications.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ── AJAX handlers ───────────────────────────────────────────────── */
add_action( 'wp_ajax_rsa_submit_inquiry',        'rsa_handle_inquiry' );
add_action( 'wp_ajax_nopriv_rsa_submit_inquiry', 'rsa_handle_inquiry' );

function rsa_handle_inquiry(): void {

    /* CSRF */
    if ( ! rsa_verify_nonce( 'inquiry_form' ) ) {
        wp_send_json_error( [ 'message' => __( 'Security check failed. Please refresh the page.', 'rudraksh-silver-art' ) ] );
    }

    /* Honeypot */
    if ( ! empty( $_POST['website'] ) ) {
        wp_send_json_success( [ 'message' => __( 'Thank you!', 'rudraksh-silver-art' ) ] );
    }

    /* Sanitize inputs */
    $name         = sanitize_text_field( $_POST['name']         ?? '' );
    $phone        = sanitize_text_field( $_POST['phone']        ?? '' );
    $email        = sanitize_email(      $_POST['email']        ?? '' );
    $city         = sanitize_text_field( $_POST['city']         ?? '' );
    $message      = sanitize_textarea_field( $_POST['message']  ?? '' );
    $form_type    = sanitize_text_field( $_POST['form_type']    ?? 'general' );
    $interest     = sanitize_text_field( $_POST['interest']     ?? '' );
    $quantity     = sanitize_text_field( $_POST['quantity']     ?? '' );
    $product_name = sanitize_text_field( $_POST['product_name'] ?? '' );

    /* Validation */
    if ( ! $name || ! $phone || ! $message ) {
        wp_send_json_error( [ 'message' => __( 'Please fill in all required fields.', 'rudraksh-silver-art' ) ] );
    }

    if ( ! preg_match( '/^[0-9+\-\s]{7,15}$/', $phone ) ) {
        wp_send_json_error( [ 'message' => __( 'Please enter a valid phone number.', 'rudraksh-silver-art' ) ] );
    }

    /* Save as a WordPress post (lead) */
    $lead_id = wp_insert_post( [
        'post_type'   => 'rsa_lead',
        'post_title'  => sprintf( '[%s] %s — %s', strtoupper( $form_type ), $name, $phone ),
        'post_status' => 'publish',
        'meta_input'  => [
            '_rsa_lead_name'         => $name,
            '_rsa_lead_phone'        => $phone,
            '_rsa_lead_email'        => $email,
            '_rsa_lead_city'         => $city,
            '_rsa_lead_message'      => $message,
            '_rsa_lead_form_type'    => $form_type,
            '_rsa_lead_interest'     => $interest,
            '_rsa_lead_quantity'     => $quantity,
            '_rsa_lead_product'      => $product_name,
            '_rsa_lead_ip'           => rsa_get_ip(),
            '_rsa_lead_source_url'   => sanitize_url( wp_get_referer() ?: '' ),
        ],
    ] );

    /* Email notification */
    $admin_email = rsa_option( 'rsa_admin_notify_email', '' ) ?: get_option( 'admin_email' );

    $form_labels = [
        'general'       => 'General Inquiry',
        'product'       => 'Product Inquiry',
        'bulk'          => 'Bulk Order Inquiry',
        'custom-design' => 'Custom Design Inquiry',
    ];

    $email_subject = sprintf( '[New Lead] %s — %s', $form_labels[ $form_type ] ?? 'Inquiry', $name );

    $email_body = "NEW LEAD RECEIVED\n";
    $email_body .= str_repeat( '-', 50 ) . "\n\n";
    $email_body .= "Form Type     : " . ( $form_labels[ $form_type ] ?? $form_type ) . "\n";
    $email_body .= "Name          : {$name}\n";
    $email_body .= "Phone         : {$phone}\n";
    if ( $email )    $email_body .= "Email         : {$email}\n";
    if ( $city )     $email_body .= "City          : {$city}\n";
    if ( $interest ) $email_body .= "Interest      : {$interest}\n";
    if ( $quantity ) $email_body .= "Quantity      : {$quantity}\n";
    if ( $product_name ) $email_body .= "Product       : {$product_name}\n";
    $email_body .= "\nMessage:\n{$message}\n\n";
    $email_body .= str_repeat( '-', 50 ) . "\n";
    $email_body .= "Submitted     : " . current_time( 'mysql' ) . "\n";
    $email_body .= "Source        : " . wp_get_referer() . "\n";

    $headers = [ 'Content-Type: text/plain; charset=UTF-8' ];
    if ( $email ) $headers[] = "Reply-To: {$name} <{$email}>";

    wp_mail( $admin_email, $email_subject, $email_body, $headers );

    /* Auto-reply to customer */
    if ( $email ) {
        $customer_subject = sprintf( __( 'Thank you for your inquiry — %s', 'rudraksh-silver-art' ), get_bloginfo( 'name' ) );
        $customer_body    = sprintf(
            __( "Dear %s,\n\nThank you for reaching out to %s!\n\nWe have received your inquiry and our team will contact you within 24 hours.\n\nYour inquiry details:\n%s\n\nIn the meantime, you can reach us at:\nPhone: %s\nWhatsApp: %s\n\nWarm regards,\nThe %s Team", 'rudraksh-silver-art' ),
            $name,
            get_bloginfo( 'name' ),
            $message,
            rsa_option( 'rsa_phone_number', '' ),
            rsa_option( 'rsa_whatsapp_number', '' ),
            get_bloginfo( 'name' )
        );
        wp_mail( $email, $customer_subject, $customer_body );
    }

    wp_send_json_success( [
        'message' => __( 'Thank you! We will contact you within 24 hours. You can also reach us directly on WhatsApp for a faster response.', 'rudraksh-silver-art' ),
        'lead_id' => $lead_id,
    ] );
}

/* ── Lead CPT (internal, not public) ────────────────────────────── */
add_action( 'init', 'rsa_register_lead_cpt' );
function rsa_register_lead_cpt(): void {
    register_post_type( 'rsa_lead', [
        'labels'        => [ 'name' => __( 'Leads', 'rudraksh-silver-art' ), 'singular_name' => __( 'Lead', 'rudraksh-silver-art' ) ],
        'public'        => false,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'menu_icon'     => 'dashicons-email',
        'menu_position' => 3,
        'supports'      => [ 'title' ],
        'capabilities'  => [ 'create_posts' => 'do_not_allow' ],
        'map_meta_cap'  => true,
    ] );
}

/* ── Lead columns in admin ──────────────────────────────────────── */
add_filter( 'manage_rsa_lead_posts_columns', function( $cols ) {
    return [
        'cb'         => $cols['cb'],
        'title'      => __( 'Lead', 'rudraksh-silver-art' ),
        'phone'      => __( 'Phone', 'rudraksh-silver-art' ),
        'email'      => __( 'Email', 'rudraksh-silver-art' ),
        'city'       => __( 'City', 'rudraksh-silver-art' ),
        'form_type'  => __( 'Form Type', 'rudraksh-silver-art' ),
        'date'       => __( 'Date', 'rudraksh-silver-art' ),
    ];
} );

add_action( 'manage_rsa_lead_posts_custom_column', function( $column, $post_id ) {
    $map = [
        'phone'     => '_rsa_lead_phone',
        'email'     => '_rsa_lead_email',
        'city'      => '_rsa_lead_city',
        'form_type' => '_rsa_lead_form_type',
    ];
    if ( isset( $map[ $column ] ) ) {
        echo esc_html( get_post_meta( $post_id, $map[ $column ], true ) );
    }
}, 10, 2 );

/* ── Helper: Get real client IP ─────────────────────────────────── */
function rsa_get_ip(): string {
    $keys = [ 'HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR' ];
    foreach ( $keys as $key ) {
        if ( ! empty( $_SERVER[ $key ] ) ) {
            return sanitize_text_field( explode( ',', $_SERVER[ $key ] )[0] );
        }
    }
    return 'unknown';
}

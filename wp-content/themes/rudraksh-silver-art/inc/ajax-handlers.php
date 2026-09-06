<?php
/**
 * AJAX form handlers — inquiry form submission.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_ajax_rsa_inquiry',        'rsa_handle_inquiry_form' );
add_action( 'wp_ajax_nopriv_rsa_inquiry', 'rsa_handle_inquiry_form' );

function rsa_handle_inquiry_form(): void {
    if ( ! rsa_verify_nonce( 'ajax' ) ) {
        wp_send_json_error( [ 'message' => __( 'Security verification failed.', 'rudraksh-silver-art' ) ] );
    }

    $name    = sanitize_text_field( $_POST['name']    ?? '' );
    $email   = sanitize_email(      $_POST['email']   ?? '' );
    $phone   = sanitize_text_field( $_POST['phone']   ?? '' );
    $product = sanitize_text_field( $_POST['product'] ?? '' );
    $message = sanitize_textarea_field( $_POST['message'] ?? '' );

    if ( ! $name || ! $email ) {
        wp_send_json_error( [ 'message' => __( 'Name and email are required.', 'rudraksh-silver-art' ) ] );
    }
    if ( ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => __( 'Please enter a valid email address.', 'rudraksh-silver-art' ) ] );
    }

    $to = rsa_get( 'rsa_email', get_option( 'admin_email' ) );
    if ( function_exists( 'rsa_smtp_option' ) ) {
        $notify = rsa_smtp_option( 'rsa_admin_notify_email', '' );
        if ( $notify ) {
            $to = $notify;
        }
    }
    $to = apply_filters( 'rsa_inquiry_recipient_email', $to );
    $subject = sprintf( __( 'New Inquiry from %s — Rudraksh Silver Art', 'rudraksh-silver-art' ), $name );
    $body    = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nProduct Interest: {$product}\n\nMessage:\n{$message}";

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        "Reply-To: {$name} <{$email}>",
    ];

    $sent = wp_mail( $to, $subject, $body, $headers );

    // Save as WP post for CRM fallback
    wp_insert_post( [
        'post_type'    => 'rsa_inquiry',
        'post_title'   => "{$name} — {$email}",
        'post_content' => $body,
        'post_status'  => 'private',
        'meta_input'   => [
            '_rsa_inquiry_name'    => $name,
            '_rsa_inquiry_email'   => $email,
            '_rsa_inquiry_phone'   => $phone,
            '_rsa_inquiry_product' => $product,
        ],
    ] );

    if ( $sent ) {
        wp_send_json_success( [ 'message' => __( 'Thank you! We will contact you within 24 hours.', 'rudraksh-silver-art' ) ] );
    } else {
        // Still saved, just email failed
        wp_send_json_success( [ 'message' => __( 'Thank you! Your inquiry has been received.', 'rudraksh-silver-art' ) ] );
    }
}

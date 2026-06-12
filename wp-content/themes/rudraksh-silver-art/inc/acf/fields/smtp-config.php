<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'acf/init', 'rsa_acf_smtp_fields' );
function rsa_acf_smtp_fields(): void {
    acf_add_local_field_group( [
        'key'    => 'group_rsa_smtp',
        'title'  => 'SMTP Configuration',
        'fields' => [
            [ 'key' => 'field_rsa_smtp_host',          'label' => 'SMTP Host',          'name' => 'rsa_smtp_host',          'type' => 'text',     'placeholder' => 'smtp.gmail.com' ],
            [ 'key' => 'field_rsa_smtp_port',          'label' => 'SMTP Port',          'name' => 'rsa_smtp_port',          'type' => 'number',   'default_value' => 587 ],
            [ 'key' => 'field_rsa_smtp_encryption',    'label' => 'Encryption',         'name' => 'rsa_smtp_encryption',    'type' => 'select',   'choices' => [ 'tls' => 'TLS', 'ssl' => 'SSL', 'none' => 'None' ], 'default_value' => 'tls' ],
            [ 'key' => 'field_rsa_smtp_username',      'label' => 'SMTP Username',      'name' => 'rsa_smtp_username',      'type' => 'text' ],
            [ 'key' => 'field_rsa_smtp_password',      'label' => 'SMTP Password',      'name' => 'rsa_smtp_password',      'type' => 'password' ],
            [ 'key' => 'field_rsa_sender_email',       'label' => 'Sender Email',       'name' => 'rsa_sender_email',       'type' => 'email' ],
            [ 'key' => 'field_rsa_sender_name',        'label' => 'Sender Name',        'name' => 'rsa_sender_name',        'type' => 'text',     'default_value' => 'Rudraksh Silver Art' ],
            [ 'key' => 'field_rsa_admin_notify_email', 'label' => 'Admin Notification Email', 'name' => 'rsa_admin_notify_email', 'type' => 'email', 'instructions' => 'All lead form submissions sent here.' ],
        ],
        'location'   => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'rsa-smtp-settings' ] ] ],
        'menu_order' => 0,
    ] );
}

/* Hook SMTP settings into wp_mail */
add_action( 'phpmailer_init', 'rsa_configure_smtp' );
function rsa_configure_smtp( PHPMailer\PHPMailer\PHPMailer $phpmailer ): void {
    $host = rsa_option( 'rsa_smtp_host', '' );
    if ( ! $host ) return;

    $phpmailer->isSMTP();
    $phpmailer->Host       = $host;
    $phpmailer->SMTPAuth   = true;
    $phpmailer->Port       = (int) rsa_option( 'rsa_smtp_port', 587 );
    $phpmailer->Username   = rsa_option( 'rsa_smtp_username', '' );
    $phpmailer->Password   = rsa_option( 'rsa_smtp_password', '' );
    $phpmailer->SMTPSecure = rsa_option( 'rsa_smtp_encryption', 'tls' );
    $phpmailer->From       = rsa_option( 'rsa_sender_email', get_option( 'admin_email' ) );
    $phpmailer->FromName   = rsa_option( 'rsa_sender_name', get_bloginfo( 'name' ) );
}

<?php
/**
 * Security hardening — nonces, sanitization, CSRF protection.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ── Remove WordPress version from head ──────────────────────────── */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/* ── Disable XML-RPC ─────────────────────────────────────────────── */
add_filter( 'xmlrpc_enabled', '__return_false' );

/* ── Disable file editing from admin ────────────────────────────── */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
    define( 'DISALLOW_FILE_EDIT', true );
}

/* ── Security headers ───────────────────────────────────────────── */
add_action( 'send_headers', 'rsa_security_headers' );
function rsa_security_headers(): void {
    if ( headers_sent() ) return;
    header( 'X-Content-Type-Options: nosniff' );
    header( 'X-Frame-Options: SAMEORIGIN' );
    header( 'X-XSS-Protection: 1; mode=block' );
    header( 'Referrer-Policy: strict-origin-when-cross-origin' );
    header( 'Permissions-Policy: geolocation=(), microphone=(), camera=()' );
}

/* ── Login URL protection ───────────────────────────────────────── */
add_filter( 'login_errors', fn() => __( 'Incorrect login credentials.', 'rudraksh-silver-art' ) );

/* ── Maintenance mode ───────────────────────────────────────────── */
add_action( 'template_redirect', 'rsa_maintenance_mode' );
function rsa_maintenance_mode(): void {
    if ( ! rsa_option( 'rsa_maintenance_mode', 0 ) ) return;
    if ( current_user_can( 'manage_options' ) || is_user_logged_in() ) return;
    if ( is_user_logged_in() ) return;

    $msg = rsa_option( 'rsa_maintenance_msg', '<h1>We\'ll be back soon!</h1><p>We\'re performing scheduled maintenance. Please check back in a few hours.</p>' );
    status_header( 503 );
    nocache_headers();
    get_header();
    echo '<main style="min-height:80vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:40px;"><div>' . wp_kses_post( $msg ) . '</div></main>';
    get_footer();
    exit;
}

/* ── Prevent user enumeration ───────────────────────────────────── */
add_action( 'template_redirect', function() {
    if ( ! is_admin() && is_author() && get_query_var( 'author' ) ) {
        wp_redirect( home_url(), 301 );
        exit;
    }
} );

/* ── Secure cookie flags ────────────────────────────────────────── */
add_filter( 'wp_cookie_params', function( $params ) {
    $params['secure']   = is_ssl();
    $params['httponly'] = true;
    $params['samesite'] = 'Lax';
    return $params;
} );

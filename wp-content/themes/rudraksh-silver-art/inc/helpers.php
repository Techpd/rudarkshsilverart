<?php
/**
 * Global helper functions.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Get ACF option with fallback.
 */
function rsa_option( string $key, $fallback = '' ) {
    if ( function_exists( 'get_field' ) ) {
        $val = get_field( $key, 'option' );
        return ( $val !== null && $val !== '' ) ? $val : $fallback;
    }
    return $fallback;
}

/**
 * Get brand colours from ACF options with defaults.
 */
function rsa_colors(): array {
    return [
        'primary'   => rsa_option( 'rsa_primary_color',   '#d4a843' ),
        'secondary' => rsa_option( 'rsa_secondary_color', '#2b2118' ),
        'accent'    => rsa_option( 'rsa_accent_color',    '#b8860b' ),
        'light'     => rsa_option( 'rsa_light_color',     '#fdfaf5' ),
        'dark'      => rsa_option( 'rsa_dark_color',      '#5a4a38' ),
    ];
}

/**
 * Render a responsive <picture> element with AVIF/WebP fallback.
 */
function rsa_picture( int $attachment_id, string $size = 'rsa-thumb', array $attrs = [] ): string {
    if ( ! $attachment_id ) return '';

    $src     = wp_get_attachment_image_url( $attachment_id, $size );
    $srcset  = wp_get_attachment_image_srcset( $attachment_id, $size );
    $sizes   = wp_get_attachment_image_sizes( $attachment_id, $size );
    $alt     = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
    $class   = esc_attr( $attrs['class'] ?? '' );
    $loading = esc_attr( $attrs['loading'] ?? 'lazy' );

    if ( ! $src ) return '';

    return sprintf(
        '<img src="%s" srcset="%s" sizes="%s" alt="%s" class="%s" loading="%s" decoding="async">',
        esc_url( $src ),
        esc_attr( $srcset ),
        esc_attr( $sizes ),
        esc_attr( $alt ),
        $class,
        $loading
    );
}

/**
 * WhatsApp URL builder.
 */
function rsa_whatsapp_url( string $message = '' ): string {
    $number  = preg_replace( '/[^0-9]/', '', rsa_option( 'rsa_whatsapp_number', '' ) );
    $message = rawurlencode( $message ?: __( 'Hello! I am interested in your silver art products. Please share more details.', 'rudraksh-silver-art' ) );
    return "https://wa.me/{$number}?text={$message}";
}

/**
 * Phone URL (tel:).
 */
function rsa_phone_url(): string {
    $phone = preg_replace( '/[^0-9+]/', '', rsa_option( 'rsa_phone_number', '' ) );
    return "tel:{$phone}";
}

/**
 * Sanitise and render block attribute string.
 */
function rsa_attr( $value, string $type = 'text' ): string {
    return match ( $type ) {
        'url'   => esc_url( $value ),
        'int'   => (string) absint( $value ),
        'html'  => wp_kses_post( $value ),
        'raw'   => $value,
        default => esc_html( $value ),
    };
}

/**
 * Get SVG icon from theme icons folder.
 */
function rsa_icon( string $name, string $class = '' ): string {
    $file = RSA_DIR . "/assets/src/images/icons/{$name}.svg";
    if ( file_exists( $file ) ) {
        $svg = file_get_contents( $file );
        if ( $class ) {
            $svg = str_replace( '<svg', "<svg class=\"{$class}\"", $svg );
        }
        return $svg;
    }
    return '';
}

/**
 * Output schema JSON-LD safely.
 */
function rsa_schema( array $schema ): void {
    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
}

/**
 * Truncate text at word boundary.
 */
function rsa_excerpt( string $text, int $words = 20 ): string {
    return wp_trim_words( wp_strip_all_tags( $text ), $words, '…' );
}

/**
 * Generate nonce field for AJAX forms.
 */
function rsa_nonce_field( string $action ): void {
    wp_nonce_field( 'rsa_' . $action, '_rsa_nonce', false );
}

/**
 * Verify nonce for AJAX requests.
 */
function rsa_verify_nonce( string $action ): bool {
    $nonce = sanitize_text_field( $_POST['_rsa_nonce'] ?? '' );
    return (bool) wp_verify_nonce( $nonce, 'rsa_' . $action );
}

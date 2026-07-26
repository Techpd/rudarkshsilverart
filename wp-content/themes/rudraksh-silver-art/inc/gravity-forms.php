<?php
/**
 * Gravity Forms — theme inquiry form setup, render helper, and styling hooks.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'RSA_GF_INQUIRY_OPTION', 'rsa_gf_inquiry_form_id' );
define( 'RSA_GF_INQUIRY_TITLE',  'Rudraksh Silver Art — Inquiry' );

require_once RSA_DIR . '/inc/gravity-forms/setup-form.php';

/** Whether a Gravity Form ID exists and is loadable. */
function rsa_gf_is_valid_form( int $form_id ): bool {
    if ( ! $form_id || ! class_exists( 'GFAPI' ) ) {
        return false;
    }

    $form = GFAPI::get_form( $form_id );

    return $form && ! is_wp_error( $form );
}

/**
 * Resolve the inquiry form ID — theme mod, stored option, theme form title, then first active form.
 */
function rsa_gf_resolve_inquiry_form_id(): int {
    if ( ! class_exists( 'GFAPI' ) ) {
        return 0;
    }

    $candidates = [
        (int) get_theme_mod( 'rsa_gf_inquiry_form_id', 0 ),
        (int) get_option( RSA_GF_INQUIRY_OPTION, 0 ),
        rsa_gf_find_form_by_title( RSA_GF_INQUIRY_TITLE ),
    ];

    foreach ( $candidates as $id ) {
        if ( rsa_gf_is_valid_form( $id ) ) {
            update_option( RSA_GF_INQUIRY_OPTION, $id );
            rsa_gf_sync_customizer_form_id( $id );
            return $id;
        }
    }

    $forms = GFAPI::get_forms( true, false, 'title' );
    if ( ! empty( $forms ) ) {
        $id = (int) rgar( $forms[0], 'id' );
        if ( rsa_gf_is_valid_form( $id ) ) {
            update_option( RSA_GF_INQUIRY_OPTION, $id );
            rsa_gf_sync_customizer_form_id( $id );
            return $id;
        }
    }

    return 0;
}

/**
 * Active Gravity Forms for select controls.
 *
 * @return array<int, string> Form ID => title.
 */
function rsa_gf_get_form_choices(): array {
    if ( ! class_exists( 'GFAPI' ) ) {
        return [];
    }

    $forms   = GFAPI::get_forms( true, false, 'title' );
    $choices = [];

    foreach ( (array) $forms as $form ) {
        $id = (int) rgar( $form, 'id' );
        if ( $id ) {
            $choices[ $id ] = (string) rgar( $form, 'title' );
        }
    }

    return $choices;
}

/** Stored inquiry form ID (Customizer → option fallback). */
function rsa_gf_inquiry_form_id(): int {
    $id = (int) rsa_get( 'rsa_gf_inquiry_form_id', 0 );

    if ( rsa_gf_is_valid_form( $id ) ) {
        return $id;
    }

    return rsa_gf_resolve_inquiry_form_id();
}

/** Disable GF bundled theme CSS — theme SCSS handles all output styling. */
add_filter( 'gform_disable_css', '__return_true' );
add_filter( 'gform_disable_form_theme_css', '__return_true' );
add_filter( 'gform_confirmation_anchor', '__return_false' );

/** GF enqueues wp-i18n with defer + inline locale — inline runs before wp exists. */
add_filter( 'script_loader_tag', 'rsa_fix_wp_i18n_script_tag', 10, 2 );
function rsa_fix_wp_i18n_script_tag( string $tag, string $handle ): string {
    if ( ! is_admin() && 'wp-i18n' === $handle ) {
        return preg_replace( '/\sdefer(=[\'"]defer[\'"])?/', '', $tag );
    }
    return $tag;
}

add_action( 'gform_enqueue_scripts', 'rsa_fix_gf_wp_i18n', 1 );
add_action( 'wp_print_footer_scripts', 'rsa_fix_gf_wp_i18n', 5 );
function rsa_fix_gf_wp_i18n(): void {
    static $done = false;
    if ( $done || is_admin() || ! wp_script_is( 'wp-i18n', 'queue' ) ) {
        return;
    }
    $done = true;
    wp_script_add_data( 'wp-i18n', 'strategy', 'blocking' );
    wp_add_inline_script(
        'wp-i18n',
        'window.wp=window.wp||{};window.wp.i18n=window.wp.i18n||{setLocaleData:function(){}};',
        'before'
    );
}

/** Force legacy markup + theme for the inquiry form (avoids Orbital inline styles). */
add_filter( 'gform_form_theme_slug', 'rsa_gf_form_theme_slug', 10, 2 );
function rsa_gf_form_theme_slug( string $slug, array $form ): string {
    if ( (int) rgar( $form, 'id' ) === rsa_gf_inquiry_form_id() ) {
        return 'legacy';
    }
    return $slug;
}

add_filter( 'gform_enable_legacy_markup', 'rsa_gf_enable_legacy_markup', 10, 2 );
function rsa_gf_enable_legacy_markup( bool $enabled, array $form ): bool {
    if ( (int) rgar( $form, 'id' ) === rsa_gf_inquiry_form_id() ) {
        return true;
    }
    return $enabled;
}

add_filter( 'gform_submit_button', 'rsa_gf_submit_button', 10, 2 );
function rsa_gf_submit_button( string $button, array $form ): string {
    if ( (int) $form['id'] !== rsa_gf_inquiry_form_id() ) {
        return $button;
    }

    $text = esc_html( rgar( $form, 'button', [] )['text'] ?? __( 'Send Enquiry', 'rudraksh-silver-art' ) );

    $button = preg_replace(
        '/class=[\'"]([^\'"]*)[\'"]/',
        'class="$1 rsa-btn rsa-btn--primary rsa-btn--lg rsa-gform-submit w-100"',
        $button,
        1
    );

    return preg_replace(
        '/value=[\'"]([^\'"]*)[\'"]/',
        'value="' . $text . '"',
        $button,
        1
    );
}

add_filter( 'gform_pre_render', 'rsa_gf_add_form_class' );
add_filter( 'gform_pre_validation', 'rsa_gf_add_form_class' );
add_filter( 'gform_pre_submission_filter', 'rsa_gf_add_form_class' );
add_filter( 'gform_admin_pre_render', 'rsa_gf_add_form_class' );
function rsa_gf_add_form_class( array $form ): array {
    if ( (int) $form['id'] === rsa_gf_inquiry_form_id() ) {
        $form['cssClass']     = trim( ( $form['cssClass'] ?? '' ) . ' rsa-gform rsa-gform--inquiry' );
        $form['theme']        = 'legacy';
        $form['markupVersion'] = 1;
    }
    return $form;
}

add_filter( 'gform_field_css_class', 'rsa_gf_field_class', 10, 3 );
function rsa_gf_field_class( string $classes, $field, $form ): string {
    if ( (int) $form['id'] !== rsa_gf_inquiry_form_id() ) {
        return $classes;
    }
    return trim( $classes . ' rsa-gform__field rsa-gform__field--' . $field->type );
}

add_action( 'admin_init', 'rsa_gf_sync_form_settings', 20 );
function rsa_gf_sync_form_settings(): void {
    if ( ! class_exists( 'GFAPI' ) ) {
        return;
    }

    $id = rsa_gf_inquiry_form_id();
    if ( ! $id ) {
        return;
    }

    $form = GFAPI::get_form( $id );
    if ( ! $form || is_wp_error( $form ) ) {
        return;
    }

    $needs_update = false;

    if ( ( rgar( $form, 'theme' ) ?? '' ) !== 'legacy' ) {
        $form['theme'] = 'legacy';
        $needs_update  = true;
    }

    if ( (int) rgar( $form, 'markupVersion', 0 ) !== 1 ) {
        $form['markupVersion'] = 1;
        $needs_update          = true;
    }

    if ( $needs_update ) {
        GFAPI::update_form( $form );
    }
}

/** Whether Gravity Forms inquiry form is available. */
function rsa_has_gravity_inquiry_form(): bool {
    if ( ! class_exists( 'GFAPI' ) ) {
        return false;
    }
    $id = rsa_gf_inquiry_form_id();
    return $id > 0 && (bool) GFAPI::get_form( $id );
}

/**
 * Render the theme inquiry Gravity Form.
 *
 * @param array $args {
 *   @type string $wrapper_class Extra wrapper classes.
 *   @type bool   $title         Show form title.
 *   @type bool   $description   Show form description.
 * }
 */
function rsa_render_inquiry_form( array $args = [] ): void {
    $args = wp_parse_args( $args, [
        'wrapper_class' => '',
        'shell_title'   => '',
        'title'         => false,
        'description'   => false,
        'ajax'          => true,
    ] );

    if ( ! rsa_has_gravity_inquiry_form() ) {
        if ( current_user_can( 'manage_options' ) ) {
            echo '<p class="rsa-gform-notice">' . esc_html__( 'Gravity Forms inquiry form is not configured. Install/activate Gravity Forms or visit the dashboard once to auto-create it.', 'rudraksh-silver-art' ) . '</p>';
        }
        return;
    }

    $form_id = rsa_gf_inquiry_form_id();
    $embedded = (bool) $args['shell_title'];
    $class    = trim( 'rsa-gform-wrap' . ( $embedded ? ' rsa-gform-wrap--embedded' : '' ) . ' ' . $args['wrapper_class'] );

    if ( $embedded ) {
        echo '<div class="rsa-inquiry-form-wrap">';
        echo '<h3 class="rsa-inquiry-form-wrap__title">' . esc_html( $args['shell_title'] ) . '</h3>';
    }

    echo '<div class="' . esc_attr( $class ) . '">';
    gravity_form(
        $form_id,
        $args['title'],
        $args['description'],
        false,
        null,
        (bool) $args['ajax'],
        0,
        true
    );
    echo '</div>';

    if ( $embedded ) {
        echo '</div>';
    }
}

add_action( 'admin_notices', 'rsa_gf_admin_notice' );
function rsa_gf_admin_notice(): void {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    if ( class_exists( 'GFAPI' ) && rsa_has_gravity_inquiry_form() ) {
        return;
    }
    if ( ! class_exists( 'GFAPI' ) ) {
        echo '<div class="notice notice-warning"><p><strong>Rudraksh Silver Art:</strong> ' . esc_html__( 'Gravity Forms plugin is not active. The inquiry form will not display until it is installed.', 'rudraksh-silver-art' ) . '</p></div>';
        return;
    }
    echo '<div class="notice notice-info"><p><strong>Rudraksh Silver Art:</strong> ' . esc_html__( 'Creating the inquiry form… refresh the page or visit Forms in the dashboard.', 'rudraksh-silver-art' ) . '</p></div>';
}

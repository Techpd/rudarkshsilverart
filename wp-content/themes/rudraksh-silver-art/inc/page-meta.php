<?php
/**
 * Page meta — editable hero subtitle and background for inner pages.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'add_meta_boxes', 'rsa_register_page_hero_meta_box' );
function rsa_register_page_hero_meta_box(): void {
    add_meta_box(
        'rsa_page_hero',
        __( 'Page Hero', 'rudraksh-silver-art' ),
        'rsa_render_page_hero_meta_box',
        'page',
        'side',
        'default'
    );
}

function rsa_render_page_hero_meta_box( WP_Post $post ): void {
    wp_nonce_field( 'rsa_save_page_hero', 'rsa_page_hero_nonce' );
    $subtitle = get_post_meta( $post->ID, 'rsa_page_subtitle', true );
    $bg_id    = (int) get_post_meta( $post->ID, 'rsa_page_hero_bg', true );
    $url      = $bg_id ? wp_get_attachment_image_url( $bg_id, 'medium' ) : '';
    ?>
    <p>
        <label for="rsa_page_subtitle"><strong><? esc_html_e( 'Hero Subtitle', 'rudraksh-silver-art' ); ?></strong></label>
        <textarea id="rsa_page_subtitle" name="rsa_page_subtitle" class="widefat" rows="3"><?php echo esc_textarea( $subtitle ); ?></textarea>
    </p>
    <p>
        <strong><? esc_html_e( 'Hero Background', 'rudraksh-silver-art' ); ?></strong><br>
        <input type="hidden" class="rsa-media-id" name="rsa_page_hero_bg" id="rsa_page_hero_bg" value="<?php echo esc_attr( (string) $bg_id ); ?>">
        <span class="rsa-media-preview"><?php echo $url ? '<img src="' . esc_url( $url ) . '" style="max-width:100%;height:auto;">' : ''; ?></span><br>
        <button type="button" class="button rsa-media-upload"><? esc_html_e( 'Select Image', 'rudraksh-silver-art' ); ?></button>
        <button type="button" class="button rsa-media-clear"><? esc_html_e( 'Remove', 'rudraksh-silver-art' ); ?></button>
    </p>
    <p class="description"><? esc_html_e( 'Leave empty to use the default dark hero background.', 'rudraksh-silver-art' ); ?></p>
    <?php
}

add_action( 'save_post_page', 'rsa_save_page_hero_meta', 10, 2 );
function rsa_save_page_hero_meta( int $post_id, WP_Post $post ): void {
    if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
        return;
    }
    if ( ! isset( $_POST['rsa_page_hero_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rsa_page_hero_nonce'] ) ), 'rsa_save_page_hero' ) ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    update_post_meta( $post_id, 'rsa_page_subtitle', sanitize_textarea_field( wp_unslash( $_POST['rsa_page_subtitle'] ?? '' ) ) );
    update_post_meta( $post_id, 'rsa_page_hero_bg', absint( $_POST['rsa_page_hero_bg'] ?? 0 ) );
}

/**
 * Page hero data for templates.
 *
 * @return array{title: string, subtitle: string, bg_url: string}
 */
function rsa_get_page_hero( ?int $post_id = null ): array {
    $post_id = $post_id ?: get_queried_object_id();
    $bg_id   = (int) get_post_meta( $post_id, 'rsa_page_hero_bg', true );
    $bg_url  = $bg_id ? ( wp_get_attachment_image_url( $bg_id, 'rsa-wide' ) ?: '' ) : '';

    return [
        'title'    => get_the_title( $post_id ),
        'subtitle' => (string) get_post_meta( $post_id, 'rsa_page_subtitle', true ),
        'bg_url'   => $bg_url,
    ];
}

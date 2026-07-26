<?php
/**
 * Taxonomy term fields — product category image from Media Library.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'rsa_product_cat_add_form_fields', 'rsa_product_cat_add_image_field' );
add_action( 'rsa_product_cat_edit_form_fields', 'rsa_product_cat_edit_image_field' );
add_action( 'created_rsa_product_cat', 'rsa_save_product_cat_image' );
add_action( 'edited_rsa_product_cat', 'rsa_save_product_cat_image' );
add_action( 'admin_enqueue_scripts', 'rsa_product_cat_term_admin_assets' );

function rsa_product_cat_term_admin_assets( string $hook ): void {
    if ( ! in_array( $hook, [ 'edit-tags.php', 'term.php' ], true ) ) {
        return;
    }

    $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
    if ( ! $screen || 'rsa_product_cat' !== $screen->taxonomy ) {
        return;
    }

    wp_enqueue_media();
    wp_enqueue_script(
        'rsa-term-image',
        RSA_URI . '/assets/js/admin-term-image.js',
        [ 'jquery' ],
        RSA_VERSION,
        true
    );
}

function rsa_product_cat_add_image_field(): void {
    ?>
    <div class="form-field term-group">
        <label for="rsa_cat_image"><?php esc_html_e( 'Category Image', 'rudraksh-silver-art' ); ?></label>
        <div class="rsa-term-image-field">
            <input type="hidden" id="rsa_cat_image" name="rsa_cat_image" value="">
            <button type="button" class="button rsa-term-image-upload"><?php esc_html_e( 'Select Image', 'rudraksh-silver-art' ); ?></button>
            <button type="button" class="button rsa-term-image-remove" style="display:none;"><?php esc_html_e( 'Remove', 'rudraksh-silver-art' ); ?></button>
            <div class="rsa-term-image-preview" style="margin-top:8px;"></div>
        </div>
        <p class="description"><?php esc_html_e( 'Used as a fallback when a product has no featured image or gallery.', 'rudraksh-silver-art' ); ?></p>
    </div>
    <?php
}

function rsa_product_cat_edit_image_field( WP_Term $term ): void {
    $attachment_id = (int) get_term_meta( $term->term_id, 'rsa_cat_image', true );
    $preview_url   = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'medium' ) : '';
    ?>
    <tr class="form-field term-group-wrap">
        <th scope="row"><label for="rsa_cat_image"><?php esc_html_e( 'Category Image', 'rudraksh-silver-art' ); ?></label></th>
        <td>
            <div class="rsa-term-image-field">
                <input type="hidden" id="rsa_cat_image" name="rsa_cat_image" value="<?php echo esc_attr( (string) $attachment_id ); ?>">
                <button type="button" class="button rsa-term-image-upload"><?php esc_html_e( 'Select Image', 'rudraksh-silver-art' ); ?></button>
                <button type="button" class="button rsa-term-image-remove" <?php echo $attachment_id ? '' : 'style="display:none;"'; ?>>
                    <?php esc_html_e( 'Remove', 'rudraksh-silver-art' ); ?>
                </button>
                <div class="rsa-term-image-preview" style="margin-top:8px;">
                    <?php if ( $preview_url ) : ?>
                        <img src="<?php echo esc_url( $preview_url ); ?>" alt="" style="max-width:180px;height:auto;border-radius:4px;">
                    <?php endif; ?>
                </div>
            </div>
            <p class="description"><?php esc_html_e( 'Used as a fallback when a product has no featured image or gallery.', 'rudraksh-silver-art' ); ?></p>
        </td>
    </tr>
    <?php
}

function rsa_save_product_cat_image( int $term_id ): void {
    if ( ! current_user_can( 'manage_categories' ) ) {
        return;
    }

    if ( isset( $_POST['rsa_cat_image'] ) ) {
        $attachment_id = absint( wp_unslash( $_POST['rsa_cat_image'] ) );
        if ( $attachment_id ) {
            update_term_meta( $term_id, 'rsa_cat_image', $attachment_id );
        } else {
            delete_term_meta( $term_id, 'rsa_cat_image' );
        }
    }
}

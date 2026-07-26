<?php
/**
 * Native meta boxes when ACF is not active — keeps CPT fields editable in WP admin.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'add_meta_boxes', 'rsa_register_native_cpt_meta_boxes' );
function rsa_register_native_cpt_meta_boxes(): void {
    if ( function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    add_meta_box( 'rsa_product_details', __( 'Product Details', 'rudraksh-silver-art' ), 'rsa_render_product_meta_box', 'rsa_product', 'normal', 'high' );
    add_meta_box( 'rsa_collection_details', __( 'Collection Details', 'rudraksh-silver-art' ), 'rsa_render_collection_meta_box', 'rsa_collection', 'normal', 'high' );
    add_meta_box( 'rsa_testimonial_details', __( 'Testimonial Details', 'rudraksh-silver-art' ), 'rsa_render_testimonial_meta_box', 'rsa_testimonial', 'normal', 'high' );
    add_meta_box( 'rsa_faq_details', __( 'FAQ Settings', 'rudraksh-silver-art' ), 'rsa_render_faq_meta_box', 'rsa_faq', 'side', 'default' );
    add_meta_box( 'rsa_team_details', __( 'Team Member Details', 'rudraksh-silver-art' ), 'rsa_render_team_meta_box', 'rsa_team', 'normal', 'high' );
    add_meta_box( 'rsa_gallery_details', __( 'Gallery Details', 'rudraksh-silver-art' ), 'rsa_render_gallery_meta_box', 'rsa_gallery', 'normal', 'high' );
}

add_action( 'admin_enqueue_scripts', 'rsa_cpt_meta_admin_assets' );
function rsa_cpt_meta_admin_assets( string $hook ): void {
    if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ], true ) ) {
        return;
    }
    $screen = get_current_screen();
    if ( ! $screen || ( ! str_starts_with( $screen->post_type, 'rsa_' ) && 'page' !== $screen->post_type ) ) {
        return;
    }
    wp_enqueue_media();
    wp_add_inline_script( 'jquery', "
        jQuery(function($){
            $(document).on('click','.rsa-media-upload',function(e){
                e.preventDefault();
                var btn=$(this), input=btn.siblings('.rsa-media-id'), preview=btn.siblings('.rsa-media-preview');
                var frame=wp.media({title:'Select Image',multiple:false,library:{type:'image'}});
                frame.on('select',function(){
                    var att=frame.state().get('selection').first().toJSON();
                    input.val(att.id);
                    preview.html('<img src=\"'+att.url+'\" style=\"max-width:120px;height:auto;\">');
                });
                frame.open();
            });
            $(document).on('click','.rsa-media-clear',function(e){
                e.preventDefault();
                $(this).siblings('.rsa-media-id').val('');
                $(this).siblings('.rsa-media-preview').empty();
            });
        });
    " );
}

function rsa_meta_text( string $id, string $label, mixed $value, string $type = 'text' ): void {
    $type_attr = 'textarea' === $type ? '' : ' type="' . esc_attr( $type ) . '"';
    echo '<p><label for="' . esc_attr( $id ) . '"><strong>' . esc_html( $label ) . '</strong></label><br>';
    if ( 'textarea' === $type ) {
        echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" rows="3" class="widefat">' . esc_textarea( (string) $value ) . '</textarea>';
    } else {
        echo '<input id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" class="widefat"' . $type_attr . ' value="' . esc_attr( (string) $value ) . '">';
    }
    echo '</p>';
}

function rsa_meta_image( string $id, string $label, int $attachment_id ): void {
    $url = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'medium' ) : '';
    echo '<p><strong>' . esc_html( $label ) . '</strong><br>';
    echo '<input type="hidden" class="rsa-media-id" name="' . esc_attr( $id ) . '" id="' . esc_attr( $id ) . '" value="' . esc_attr( (string) $attachment_id ) . '">';
    echo '<span class="rsa-media-preview">' . ( $url ? '<img src="' . esc_url( $url ) . '" style="max-width:120px;height:auto;">' : '' ) . '</span><br>';
    echo '<button type="button" class="button rsa-media-upload">' . esc_html__( 'Select Image', 'rudraksh-silver-art' ) . '</button> ';
    echo '<button type="button" class="button rsa-media-clear">' . esc_html__( 'Remove', 'rudraksh-silver-art' ) . '</button></p>';
}

function rsa_render_product_meta_box( WP_Post $post ): void {
    wp_nonce_field( 'rsa_save_product_meta', 'rsa_product_meta_nonce' );
    rsa_meta_text( 'rsa_product_short_desc', __( 'Short Description', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_product_short_desc', true ), 'textarea' );
    rsa_meta_text( 'rsa_product_badge', __( 'Badge', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_product_badge', true ) );
    rsa_meta_text( 'rsa_product_purity', __( 'Silver Purity', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_product_purity', true ) );
    rsa_meta_text( 'rsa_product_weight', __( 'Weight / Size', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_product_weight', true ) );
    rsa_meta_text( 'rsa_product_cta_text', __( 'CTA Button Text', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_product_cta_text', true ) ?: 'Enquire Now' );
    $cta_type = get_post_meta( $post->ID, 'rsa_product_cta_type', true ) ?: 'whatsapp';
    echo '<p><label for="rsa_product_cta_type"><strong>' . esc_html__( 'CTA Type', 'rudraksh-silver-art' ) . '</strong></label><br>';
    echo '<select id="rsa_product_cta_type" name="rsa_product_cta_type" class="widefat">';
    foreach ( [ 'whatsapp' => 'WhatsApp', 'phone' => 'Phone', 'email' => 'Email', 'form' => 'Inquiry Form' ] as $val => $lbl ) {
        echo '<option value="' . esc_attr( $val ) . '"' . selected( $cta_type, $val, false ) . '>' . esc_html( $lbl ) . '</option>';
    }
    echo '</select></p>';
    $custom = get_post_meta( $post->ID, 'rsa_product_customizable', true );
    echo '<p><label><input type="checkbox" name="rsa_product_customizable" value="1"' . checked( $custom, '1', false ) . '> ' . esc_html__( 'Available for Customization', 'rudraksh-silver-art' ) . '</label></p>';
    rsa_meta_text( 'rsa_product_gallery_ids', __( 'Gallery Attachment IDs (comma-separated)', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_product_gallery_ids', true ) );
    echo '<p class="description">' . esc_html__( 'Upload images in Media Library, then paste attachment IDs. Featured Image is the main product photo.', 'rudraksh-silver-art' ) . '</p>';
}

function rsa_render_collection_meta_box( WP_Post $post ): void {
    wp_nonce_field( 'rsa_save_collection_meta', 'rsa_collection_meta_nonce' );
    rsa_meta_text( 'rsa_col_highlight', __( 'Collection Highlight', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_col_highlight', true ) );
    rsa_meta_image( 'rsa_col_banner', __( 'Banner Image (optional)', 'rudraksh-silver-art' ), (int) get_post_meta( $post->ID, 'rsa_col_banner', true ) );
    echo '<p class="description">' . esc_html__( 'Use Featured Image for the card thumbnail. Banner appears on the collection page hero.', 'rudraksh-silver-art' ) . '</p>';
}

function rsa_render_testimonial_meta_box( WP_Post $post ): void {
    wp_nonce_field( 'rsa_save_testimonial_meta', 'rsa_testimonial_meta_nonce' );
    rsa_meta_text( 'rsa_testi_author', __( 'Customer Name', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_testi_author', true ) ?: $post->post_title );
    rsa_meta_text( 'rsa_testi_location', __( 'City / Location', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_testi_location', true ) );
    rsa_meta_text( 'rsa_testi_product', __( 'Product Purchased', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_testi_product', true ) );
    rsa_meta_text( 'rsa_testi_rating', __( 'Rating (1–5)', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_testi_rating', true ) ?: '5', 'number' );
    echo '<p class="description">' . esc_html__( 'Testimonial text is the post content. Photo is the Featured Image.', 'rudraksh-silver-art' ) . '</p>';
}

function rsa_render_faq_meta_box( WP_Post $post ): void {
    wp_nonce_field( 'rsa_save_faq_meta', 'rsa_faq_meta_nonce' );
    rsa_meta_text( 'rsa_faq_order', __( 'Display Order', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_faq_order', true ) ?: '10', 'number' );
}

function rsa_render_team_meta_box( WP_Post $post ): void {
    wp_nonce_field( 'rsa_save_team_meta', 'rsa_team_meta_nonce' );
    rsa_meta_text( 'rsa_team_designation', __( 'Designation', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_team_designation', true ) );
    rsa_meta_text( 'rsa_team_experience', __( 'Years of Experience', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_team_experience', true ) );
    rsa_meta_text( 'rsa_team_speciality', __( 'Specialisation', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_team_speciality', true ) );
    rsa_meta_text( 'rsa_team_linkedin', __( 'LinkedIn URL', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_team_linkedin', true ), 'url' );
    rsa_meta_text( 'rsa_team_order', __( 'Display Order', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_team_order', true ) ?: '10', 'number' );
}

function rsa_render_gallery_meta_box( WP_Post $post ): void {
    wp_nonce_field( 'rsa_save_gallery_meta', 'rsa_gallery_meta_nonce' );
    rsa_meta_text( 'rsa_gallery_caption', __( 'Caption', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_gallery_caption', true ) );
    rsa_meta_text( 'rsa_gallery_event', __( 'Event / Context', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_gallery_event', true ) );
    rsa_meta_text( 'rsa_gallery_image_ids', __( 'Gallery Image IDs (comma-separated)', 'rudraksh-silver-art' ), get_post_meta( $post->ID, 'rsa_gallery_image_ids', true ) );
    echo '<p class="description">' . esc_html__( 'Featured Image is the cover. Add more images via Media Library IDs.', 'rudraksh-silver-art' ) . '</p>';
}

add_action( 'save_post', 'rsa_save_native_cpt_meta', 10, 2 );
function rsa_save_native_cpt_meta( int $post_id, WP_Post $post ): void {
    if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
        return;
    }

    $map = [
        'rsa_product'     => [ 'nonce' => 'rsa_product_meta_nonce', 'action' => 'rsa_save_product_meta', 'fields' => [
            'rsa_product_short_desc' => 'sanitize_textarea_field',
            'rsa_product_badge'      => 'sanitize_text_field',
            'rsa_product_purity'     => 'sanitize_text_field',
            'rsa_product_weight'     => 'sanitize_text_field',
            'rsa_product_cta_text'   => 'sanitize_text_field',
            'rsa_product_cta_type'   => 'sanitize_text_field',
            'rsa_product_gallery_ids'=> 'sanitize_text_field',
        ]],
        'rsa_collection'  => [ 'nonce' => 'rsa_collection_meta_nonce', 'action' => 'rsa_save_collection_meta', 'fields' => [
            'rsa_col_highlight' => 'sanitize_text_field',
            'rsa_col_banner'    => 'absint',
        ]],
        'rsa_testimonial' => [ 'nonce' => 'rsa_testimonial_meta_nonce', 'action' => 'rsa_save_testimonial_meta', 'fields' => [
            'rsa_testi_author'   => 'sanitize_text_field',
            'rsa_testi_location' => 'sanitize_text_field',
            'rsa_testi_product'  => 'sanitize_text_field',
            'rsa_testi_rating'   => 'absint',
        ]],
        'rsa_faq'         => [ 'nonce' => 'rsa_faq_meta_nonce', 'action' => 'rsa_save_faq_meta', 'fields' => [
            'rsa_faq_order' => 'absint',
        ]],
        'rsa_team'        => [ 'nonce' => 'rsa_team_meta_nonce', 'action' => 'rsa_save_team_meta', 'fields' => [
            'rsa_team_designation' => 'sanitize_text_field',
            'rsa_team_experience'  => 'sanitize_text_field',
            'rsa_team_speciality'  => 'sanitize_text_field',
            'rsa_team_linkedin'    => 'esc_url_raw',
            'rsa_team_order'       => 'absint',
        ]],
        'rsa_gallery'     => [ 'nonce' => 'rsa_gallery_meta_nonce', 'action' => 'rsa_save_gallery_meta', 'fields' => [
            'rsa_gallery_caption'   => 'sanitize_text_field',
            'rsa_gallery_event'     => 'sanitize_text_field',
            'rsa_gallery_image_ids' => 'sanitize_text_field',
        ]],
    ];

    if ( ! isset( $map[ $post->post_type ] ) ) {
        return;
    }

    $cfg = $map[ $post->post_type ];
    if ( ! isset( $_POST[ $cfg['nonce'] ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $cfg['nonce'] ] ) ), $cfg['action'] ) ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    foreach ( $cfg['fields'] as $key => $sanitize ) {
        if ( isset( $_POST[ $key ] ) ) {
            update_post_meta( $post_id, $key, call_user_func( $sanitize, wp_unslash( $_POST[ $key ] ) ) );
        }
    }

    if ( 'rsa_product' === $post->post_type ) {
        update_post_meta( $post_id, 'rsa_product_customizable', isset( $_POST['rsa_product_customizable'] ) ? '1' : '0' );
    }
}

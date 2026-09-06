<?php
/** Shared hero CTA buttons — lifestyle layout (primary + text link). */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Prefer per-slide values; otherwise global Customizer values (may be empty).
$slide_btn1_text = trim( (string) ( ! empty( $slide['btn1_text'] ) ? $slide['btn1_text'] : $btn1_text ) );
$slide_btn1_url  = trim( (string) ( ! empty( $slide['btn1_url'] ) ? $slide['btn1_url'] : $btn1_url ) );
$slide_btn2_text = trim( (string) ( ! empty( $slide['btn2_text'] ) ? $slide['btn2_text'] : $btn2_text ) );
$slide_btn2_url  = trim( (string) ( ! empty( $slide['btn2_url'] ) ? $slide['btn2_url'] : $btn2_url ) );

$has_actions = ( $slide_btn1_text !== '' ) || ( $slide_btn2_text !== '' ) || ( ! empty( $show_wa ) && rsa_get( 'rsa_whatsapp', '' ) );
if ( ! $has_actions ) {
	return;
}
?>
<div class="rsa-hero__actions rsa-hero__actions--lifestyle">
	<?php if ( $slide_btn1_text !== '' ) : ?>
		<a href="<?php echo esc_url( rsa_page_url( $slide_btn1_url ) ); ?>" class="rsa-btn rsa-btn--metallic rsa-btn--lg">
			<?php echo esc_html( $slide_btn1_text ); ?>
		</a>
	<?php endif; ?>
	<?php if ( $slide_btn2_text !== '' ) : ?>
		<a href="<?php echo esc_url( rsa_page_url( $slide_btn2_url ) ); ?>" class="rsa-hero__text-link">
			<?php echo esc_html( $slide_btn2_text ); ?>
		</a>
	<?php endif; ?>
	<?php if ( ! empty( $show_wa ) && rsa_get( 'rsa_whatsapp', '' ) ) : ?>
		<a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" target="_blank" rel="noopener" class="rsa-hero__text-link rsa-hero__wa-btn">
			<?php esc_html_e( 'WhatsApp', 'rudraksh-silver-art' ); ?>
		</a>
	<?php endif; ?>
</div>

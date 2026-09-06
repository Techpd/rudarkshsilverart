<?php
/**
 * Homepage: Trust features strip (Kirki repeater).
 * No hardcoded fallback copy — empty Customizer = no section output.
 */
if ( ! get_theme_mod( 'rsa_trust_features_enable', true ) ) {
	return;
}

$items = get_theme_mod( 'rsa_trust_features', array() );
if ( ! is_array( $items ) ) {
	$items = array();
}
$items = array_values(
	array_filter(
		$items,
		static function ( $item ) {
			return is_array( $item ) && (
				trim( (string) ( $item['title'] ?? '' ) ) !== ''
				|| trim( (string) ( $item['text'] ?? '' ) ) !== ''
			);
		}
	)
);
if ( empty( $items ) ) {
	return;
}
?>
<section class="rsa-trust-features" aria-label="<?php esc_attr_e( 'Why shop with us', 'rudraksh-silver-art' ); ?>">
	<div class="container">
		<div class="rsa-trust-features__grid">
			<?php foreach ( $items as $item ) : ?>
				<?php
				$icon  = trim( (string) ( $item['icon'] ?? '' ) );
				$title = trim( (string) ( $item['title'] ?? '' ) );
				$text  = trim( (string) ( $item['text'] ?? '' ) );
				?>
				<div class="rsa-trust-features__item">
					<?php if ( $icon !== '' ) : ?>
						<span class="rsa-trust-features__icon" aria-hidden="true"><?php echo esc_html( $icon ); ?></span>
					<?php endif; ?>
					<div>
						<?php if ( $title !== '' ) : ?>
							<strong class="rsa-trust-features__title"><?php echo esc_html( $title ); ?></strong>
						<?php endif; ?>
						<?php if ( $text !== '' ) : ?>
							<span class="rsa-trust-features__text"><?php echo esc_html( $text ); ?></span>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

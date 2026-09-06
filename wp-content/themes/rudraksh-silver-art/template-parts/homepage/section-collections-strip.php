<?php
/**
 * Homepage: Collections / men-style strip (Kirki repeater).
 * No hardcoded fallback copy — empty Customizer = no section output.
 */
if ( ! get_theme_mod( 'rsa_collections_strip_enable', true ) ) {
	return;
}

$title = trim( (string) get_theme_mod( 'rsa_collections_strip_title', '' ) );
$text  = trim( (string) get_theme_mod( 'rsa_collections_strip_text', '' ) );
$items = get_theme_mod( 'rsa_collections_strip_items', array() );
if ( ! is_array( $items ) ) {
	$items = array();
}
$items = array_values(
	array_filter(
		$items,
		static function ( $item ) {
			return is_array( $item ) && (
				trim( (string) ( $item['label'] ?? '' ) ) !== ''
				|| ! empty( $item['image'] )
			);
		}
	)
);
if ( empty( $items ) ) {
	return;
}
?>
<section class="rsa-collections-strip" aria-label="<?php echo esc_attr( $title !== '' ? $title : __( 'Collections', 'rudraksh-silver-art' ) ); ?>">
	<div class="container">
		<?php if ( $title !== '' ) : ?>
			<div class="rsa-section-header text-center" data-animation="fade-up">
				<h2 class="rsa-section-title"><?php echo esc_html( $title ); ?></h2>
			</div>
		<?php endif; ?>
		<div class="rsa-collections-strip__row">
			<?php foreach ( $items as $i => $item ) : ?>
				<?php
				$label = trim( (string) ( $item['label'] ?? '' ) );
				$link  = trim( (string) ( $item['link'] ?? '' ) );
				$img   = function_exists( 'rsa_kirki_image_url' ) ? rsa_kirki_image_url( $item['image'] ?? '' ) : '';
				if ( ! $img && function_exists( 'rsa_collection_stock_image' ) ) {
					$img = (string) rsa_collection_stock_image( (int) ( $i + 3 ) );
				}
				?>
				<a class="rsa-collections-strip__card" href="<?php echo esc_url( rsa_page_url( $link ) ); ?>" data-animation="fade-up" data-delay="<?php echo (int) ( $i * 60 ); ?>">
					<span class="rsa-collections-strip__media" aria-hidden="true">
						<?php if ( $img ) : ?>
							<img src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy" decoding="async">
						<?php else : ?>
							<span class="rsa-collections-strip__ph">✦</span>
						<?php endif; ?>
					</span>
					<?php if ( $label !== '' ) : ?>
						<span class="rsa-collections-strip__label"><?php echo esc_html( $label ); ?></span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
		<?php if ( $text !== '' ) : ?>
			<p class="rsa-collections-strip__text" data-animation="fade-up"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
	</div>
</section>

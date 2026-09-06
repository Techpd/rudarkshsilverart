<?php
/**
 * Homepage: Gifting Someone? — large collection cards (Kirki repeater).
 * No hardcoded fallback copy — empty Customizer = no section output.
 */
if ( ! get_theme_mod( 'rsa_gifting_enable', true ) ) {
	return;
}

$title = trim( (string) get_theme_mod( 'rsa_gifting_title', '' ) );
$text  = trim( (string) get_theme_mod( 'rsa_gifting_text', '' ) );
$cards = get_theme_mod( 'rsa_gifting_cards', array() );
if ( ! is_array( $cards ) ) {
	$cards = array();
}
$cards = array_values(
	array_filter(
		$cards,
		static function ( $card ) {
			return is_array( $card ) && ( trim( (string) ( $card['title'] ?? '' ) ) !== '' || ! empty( $card['image'] ) );
		}
	)
);
if ( empty( $cards ) ) {
	return;
}
?>
<section class="rsa-gifting-section" aria-label="<?php echo esc_attr( $title !== '' ? $title : __( 'Gifting', 'rudraksh-silver-art' ) ); ?>">
	<div class="container">
		<?php if ( $title !== '' ) : ?>
			<div class="rsa-section-header text-center" data-animation="fade-up">
				<h2 class="rsa-section-title"><?php echo esc_html( $title ); ?></h2>
			</div>
		<?php endif; ?>
		<div class="rsa-gifting-grid">
			<?php foreach ( $cards as $i => $card ) : ?>
				<?php
				$card_title = trim( (string) ( $card['title'] ?? '' ) );
				$link       = trim( (string) ( $card['link'] ?? '' ) );
				$btn        = trim( (string) ( $card['btn_label'] ?? '' ) );
				$img        = function_exists( 'rsa_kirki_image_url' ) ? rsa_kirki_image_url( $card['image'] ?? '' ) : '';
				if ( ! $img && function_exists( 'rsa_collection_stock_image' ) ) {
					$img = (string) rsa_collection_stock_image( (int) $i );
				}
				?>
				<article class="rsa-gifting-card" data-animation="fade-up" data-delay="<?php echo (int) ( $i * 80 ); ?>">
					<div class="rsa-gifting-card__media" aria-hidden="true">
						<?php if ( $img ) : ?>
							<img src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy" decoding="async">
						<?php else : ?>
							<span class="rsa-gifting-card__ph">✦</span>
						<?php endif; ?>
						<span class="rsa-gifting-card__shade"></span>
					</div>
					<div class="rsa-gifting-card__body">
						<?php if ( $card_title !== '' ) : ?>
							<h3 class="rsa-gifting-card__title"><?php echo esc_html( $card_title ); ?></h3>
						<?php endif; ?>
						<?php if ( $btn !== '' ) : ?>
							<a class="rsa-gifting-card__cta" href="<?php echo esc_url( rsa_page_url( $link ) ); ?>">
								<?php echo esc_html( $btn ); ?>
							</a>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<?php if ( $text !== '' ) : ?>
			<p class="rsa-gifting-section__text" data-animation="fade-up"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
	</div>
</section>

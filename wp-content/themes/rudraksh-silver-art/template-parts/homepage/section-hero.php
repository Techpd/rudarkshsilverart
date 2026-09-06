<?php
/**
 * Homepage: Lifestyle hero swiper — full-bleed image, right-aligned copy (Customizer-driven).
 * Empty Customizer fields are not replaced with fallback copy.
 */

$slides      = rsa_get_hero_slides();
$slide_count = count( $slides );
$badge       = trim( (string) rsa_get( 'rsa_hero_badge', '' ) );
$btn1_text   = trim( (string) rsa_get( 'rsa_hero_btn1_text', '' ) );
$btn1_url    = trim( (string) rsa_get( 'rsa_hero_btn1_url', '' ) );
$btn2_text   = trim( (string) rsa_get( 'rsa_hero_btn2_text', '' ) );
$btn2_url    = trim( (string) rsa_get( 'rsa_hero_btn2_url', '' ) );
$show_wa     = rsa_get( 'rsa_hero_show_wa', '' );

if ( $slide_count < 1 ) {
	return;
}

if ( ! empty( $slides[0]['bg_image'] ) ) {
	add_action(
		'wp_head',
		static function () use ( $slides ) {
			echo '<link rel="preload" as="image" href="' . esc_url( $slides[0]['bg_image'] ) . '" fetchpriority="high">' . "\n";
		},
		1
	);
}
?>

<section
	class="rsa-hero-swiper-wrap rsa-hero-swiper-wrap--lifestyle"
	aria-label="<?php esc_attr_e( 'Featured highlights', 'rudraksh-silver-art' ); ?>"
	data-slide-count="<?php echo esc_attr( (string) $slide_count ); ?>"
>
	<div class="swiper rsa-hero-swiper">
		<div class="swiper-wrapper">
			<?php foreach ( $slides as $index => $slide ) : ?>
				<div class="swiper-slide rsa-hero-slide" data-slide-index="<?php echo esc_attr( (string) ( $index + 1 ) ); ?>">
					<div class="rsa-hero-slide__bg" aria-hidden="true">
						<?php if ( ! empty( $slide['bg_image'] ) ) : ?>
							<?php
							rsa_responsive_img(
								array(
									'src'      => $slide['bg_image'],
									'alt'      => '',
									'class'    => 'rsa-hero-slide__bg-img',
									'loading'  => 0 === $index ? 'eager' : 'lazy',
									'priority' => 0 === $index,
									'sizes'    => '100vw',
								)
							);
							?>
						<?php endif; ?>
						<div class="rsa-hero-slide__overlay"></div>
					</div>

					<div class="container rsa-hero-slide__container">
						<div class="rsa-hero-slide__grid rsa-hero-slide__grid--right">
							<div class="rsa-hero-slide__content" data-animation="fade-up">
								<?php if ( ! empty( $slide['eyebrow'] ) ) : ?>
									<p class="rsa-hero-slide__eyebrow"><?php echo esc_html( $slide['eyebrow'] ); ?></p>
								<?php elseif ( 0 === $index && $badge !== '' ) : ?>
									<p class="rsa-hero-slide__eyebrow"><?php echo esc_html( $badge ); ?></p>
								<?php endif; ?>

								<?php if ( ! empty( $slide['heading'] ) || ! empty( $slide['heading_em'] ) ) : ?>
									<?php
									$heading_tag = 0 === $index ? 'h1' : 'h2';
									printf( '<%1$s class="rsa-hero-slide__heading">', tag_escape( $heading_tag ) );
									?>
										<?php if ( ! empty( $slide['heading'] ) ) : ?>
											<span class="rsa-hero-slide__heading-line"><?php echo esc_html( $slide['heading'] ); ?></span>
										<?php endif; ?>
										<?php if ( ! empty( $slide['heading_em'] ) ) : ?>
											<em class="rsa-hero-slide__heading-em"><?php echo esc_html( $slide['heading_em'] ); ?></em>
										<?php endif; ?>
									<?php printf( '</%s>', tag_escape( $heading_tag ) ); ?>
								<?php endif; ?>

								<?php if ( ! empty( $slide['subheading'] ) ) : ?>
									<p class="rsa-hero-slide__subheading"><?php echo esc_html( $slide['subheading'] ); ?></p>
								<?php endif; ?>

								<?php include __DIR__ . '/hero-actions.php'; ?>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="rsa-hero-swiper__footer">
			<div class="rsa-hero-swiper__pagination swiper-pagination"></div>
			<div class="rsa-hero-swiper__nav">
				<button type="button" class="rsa-hero-swiper__arrow rsa-hero-swiper__arrow--prev swiper-button-prev" aria-label="<?php esc_attr_e( 'Previous slide', 'rudraksh-silver-art' ); ?>"></button>
				<button type="button" class="rsa-hero-swiper__arrow rsa-hero-swiper__arrow--next swiper-button-next" aria-label="<?php esc_attr_e( 'Next slide', 'rudraksh-silver-art' ); ?>"></button>
			</div>
		</div>
	</div>
</section>

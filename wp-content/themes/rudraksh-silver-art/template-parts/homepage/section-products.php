<?php
/**
 * Homepage: Ready-to-shop coverflow slider (product categories, Customizer titles).
 */
$title    = trim( (string) rsa_get( 'rsa_products_title', '' ) );
$subtitle = trim( (string) rsa_get( 'rsa_products_subtitle', '' ) );
$source   = get_theme_mod( 'rsa_shop_coverflow_source', 'categories' );

$categories = get_terms(
	array(
		'taxonomy'   => 'rsa_product_cat',
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'ASC',
	)
);

$has_cats = ( 'categories' === $source ) && ! empty( $categories ) && ! is_wp_error( $categories );

// Fallback: products as coverflow cards if no categories.
$products = null;
if ( ! $has_cats ) {
	$limit    = max( 8, (int) rsa_get( 'rsa_products_count', 8 ) );
	$products = new WP_Query(
		array(
			'post_type'      => 'rsa_product',
			'posts_per_page' => $limit,
			'post_status'    => 'publish',
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	if ( ! $products->have_posts() ) {
		return;
	}
}
?>

<section class="rsa-products-section rsa-products-section--coverflow" aria-label="<?php esc_attr_e( 'Shop categories', 'rudraksh-silver-art' ); ?>">
	<div class="container">
		<div class="rsa-section-header text-center rsa-products-section__header" data-animation="fade-up">
			<?php if ( $title ) : ?>
				<h2 class="rsa-section-title"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<?php if ( $subtitle ) : ?>
				<p class="rsa-section-subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<div class="rsa-shop-coverflow" data-animation="fade-up" data-delay="80">
		<div class="swiper rsa-shop-coverflow__swiper">
			<div class="swiper-wrapper">
				<?php if ( $has_cats ) : ?>
					<?php foreach ( $categories as $cat ) : ?>
						<?php
						$img = rsa_resolve_image_url( get_term_meta( $cat->term_id, 'rsa_cat_image', true ), 'medium_large' );
						$url = get_term_link( $cat );
						if ( is_wp_error( $url ) ) {
							continue;
						}
						?>
						<div class="swiper-slide">
							<article class="rsa-shop-card">
								<a href="<?php echo esc_url( $url ); ?>" class="rsa-shop-card__media" tabindex="-1" aria-hidden="true">
									<?php if ( $img ) : ?>
										<img src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy" decoding="async" class="rsa-shop-card__img">
									<?php else : ?>
										<span class="rsa-shop-card__placeholder" aria-hidden="true">✦</span>
									<?php endif; ?>
								</a>
								<h3 class="rsa-shop-card__title">
									<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $cat->name ); ?></a>
								</h3>
								<a href="<?php echo esc_url( $url ); ?>" class="rsa-shop-card__cta">
									<?php esc_html_e( 'Shop Now', 'rudraksh-silver-art' ); ?>
								</a>
							</article>
						</div>
					<?php endforeach; ?>
				<?php else : ?>
					<?php
					while ( $products->have_posts() ) :
						$products->the_post();
						?>
						<div class="swiper-slide">
							<article class="rsa-shop-card">
								<a href="<?php the_permalink(); ?>" class="rsa-shop-card__media" tabindex="-1" aria-hidden="true">
									<?php rsa_product_card_image( get_the_ID(), get_the_title() ); ?>
								</a>
								<h3 class="rsa-shop-card__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<a href="<?php the_permalink(); ?>" class="rsa-shop-card__cta">
									<?php esc_html_e( 'Shop Now', 'rudraksh-silver-art' ); ?>
								</a>
							</article>
						</div>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				<?php endif; ?>
			</div>
		</div>

		<button type="button" class="rsa-shop-coverflow__nav rsa-shop-coverflow__nav--prev" aria-label="<?php esc_attr_e( 'Previous', 'rudraksh-silver-art' ); ?>"></button>
		<button type="button" class="rsa-shop-coverflow__nav rsa-shop-coverflow__nav--next" aria-label="<?php esc_attr_e( 'Next', 'rudraksh-silver-art' ); ?>"></button>
	</div>

	<div class="container text-center rsa-products-section__footer">
		<a href="<?php echo esc_url( rsa_page_url( '/products/' ) ); ?>" class="rsa-btn rsa-btn--secondary rsa-btn--lg">
			<?php esc_html_e( 'View All Products', 'rudraksh-silver-art' ); ?>
			<span aria-hidden="true">→</span>
		</a>
	</div>
</section>

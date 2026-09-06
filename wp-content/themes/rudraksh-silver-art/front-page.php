<?php
/**
 * front-page.php — Homepage template.
 * Layout inspired by modern silver jewellery storefronts (Customizer + Kirki driven).
 */

get_header();
?>

<?php get_template_part( 'template-parts/homepage/section', 'hero' ); ?>

<?php if ( rsa_section_enabled( 'products' ) ) :
	get_template_part( 'template-parts/homepage/section', 'products' );
endif; ?>

<?php get_template_part( 'template-parts/homepage/section', 'gifting' ); ?>

<?php get_template_part( 'template-parts/homepage/section', 'trust-features' ); ?>

<?php get_template_part( 'template-parts/homepage/section', 'collections-strip' ); ?>

<?php if ( rsa_section_enabled( 'trust' ) ) :
	$trust_items = array();
	for ( $i = 1; $i <= 8; $i++ ) {
		$item = rsa_get( "rsa_trust_item{$i}", '' );
		if ( $item ) {
			$trust_items[] = $item;
		}
	}
	if ( $trust_items ) :
		$trust_items = array_merge( $trust_items, $trust_items );
		?>
<div class="rsa-trust-bar">
	<div class="rsa-trust-bar__inner">
		<?php foreach ( $trust_items as $item ) : ?>
			<span class="rsa-trust-bar__item"><?php echo esc_html( $item ); ?></span>
		<?php endforeach; ?>
	</div>
</div>
		<?php
	endif;
endif;
?>

<?php if ( rsa_section_enabled( 'about' ) ) :
	get_template_part( 'template-parts/homepage/section', 'about' );
endif; ?>

<?php get_template_part( 'template-parts/homepage/section', 'stats-and-why' ); ?>

<?php get_template_part( 'template-parts/homepage/section', 'timeline-testimonials-collections' ); ?>

<?php get_template_part( 'template-parts/homepage/section', 'cta-faq-form' ); ?>

<?php
get_footer();

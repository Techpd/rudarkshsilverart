<?php
/**
 * About page — premium brand story for Rudrakash Silver Art (RSA).
 */
get_header();

while ( have_posts() ) :
	the_post();
	$hero = rsa_get_page_hero();
	get_template_part(
		'template-parts/inner/page',
		'hero',
		array(
			'badge'    => __( 'Since 2017 · Mathura', 'rudraksh-silver-art' ),
			'title'    => $hero['title'] ?: __( 'About Us — Rudrakash Silver Art (RSA)', 'rudraksh-silver-art' ),
			'subtitle' => $hero['subtitle'] ?: __( 'Trusted Silver Jewellery Wholesaler & Distributor in Mathura Since 2017', 'rudraksh-silver-art' ),
			'bg_url'   => $hero['bg_url'],
		)
	);
	?>
	<main class="rsa-main rsa-about-page" role="main">
		<?php get_template_part( 'template-parts/pages/about', 'content' ); ?>
		<?php get_template_part( 'template-parts/pages/team', 'grid' ); ?>
	</main>
	<?php
endwhile;

get_footer();

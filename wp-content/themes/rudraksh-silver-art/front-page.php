<?php
/**
 * front-page.php — Homepage template.
 * All sections driven by Customizer. No Gutenberg blocks.
 */

get_header();
?>

<?php get_template_part( 'template-parts/homepage/section', 'hero' ); ?>

<?php if ( rsa_section_enabled( 'trust' ) ) : ?>
<div class="rsa-trust-bar">
    <div class="rsa-trust-bar__inner">
        <?php
        $trust_items = [
            '✦ Authentic Rudraksha',
            '✦ 925 Sterling Silver',
            '✦ Handcrafted in India',
            '✦ Certified Purity',
            '✦ Vedic Energised',
            '✦ Pan-India Shipping',
            '✦ Custom Orders',
            '✦ Secure Payments',
        ];
        // Duplicate for seamless marquee loop
        $trust_items = array_merge( $trust_items, $trust_items );
        foreach ( $trust_items as $item ) : ?>
            <span class="rsa-trust-bar__item"><?php echo esc_html( $item ); ?></span>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php if ( rsa_section_enabled( 'about' ) ) :
    get_template_part( 'template-parts/homepage/section', 'about' );
endif; ?>

<?php if ( rsa_section_enabled( 'products' ) ) :
    get_template_part( 'template-parts/homepage/section', 'products' );
endif; ?>

<?php get_template_part( 'template-parts/homepage/section', 'stats-and-why' ); ?>

<?php get_template_part( 'template-parts/homepage/section', 'timeline-testimonials-collections' ); ?>

<?php get_template_part( 'template-parts/homepage/section', 'cta-faq-form' ); ?>

<?php get_footer();

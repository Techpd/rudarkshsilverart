<?php
/**
 * Homepage: Premium full-screen hero swiper (multi-slide)
 */

$slides     = rsa_get_hero_slides();
$slide_count = count( $slides );
$badge      = rsa_get( 'rsa_hero_badge', 'Crafting Since 1985' );
$btn1_text  = rsa_get( 'rsa_hero_btn1_text', 'Explore Collection' );
$btn1_url   = rsa_get( 'rsa_hero_btn1_url', '/products/' );
$btn2_text  = rsa_get( 'rsa_hero_btn2_text', 'Our Story' );
$btn2_url   = rsa_get( 'rsa_hero_btn2_url', '/about/' );
$show_wa    = rsa_get( 'rsa_hero_show_wa', '1' );

$stats = [];
for ( $i = 1; $i <= 4; $i++ ) {
    $num   = rsa_get( "rsa_hero_stat{$i}_num", '' );
    $label = rsa_get( "rsa_hero_stat{$i}_label", '' );
    if ( $num ) {
        $stats[] = [ 'number' => $num, 'label' => $label ];
    }
}

if ( $slide_count < 1 ) {
    return;
}

if ( ! empty( $slides[0]['bg_image'] ) ) {
    add_action( 'wp_head', function() use ( $slides ) {
        echo '<link rel="preload" as="image" href="' . esc_url( $slides[0]['bg_image'] ) . '" fetchpriority="high">' . "\n";
    }, 1 );
}
?>

<section
    class="rsa-hero-swiper-wrap"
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
                            rsa_responsive_img( [
                                'src'      => $slide['bg_image'],
                                'alt'      => '',
                                'class'    => 'rsa-hero-slide__bg-img',
                                'loading'  => 0 === $index ? 'eager' : 'lazy',
                                'priority' => 0 === $index,
                                'sizes'    => '100vw',
                            ] );
                            ?>
                        <?php endif; ?>
                        <div class="rsa-hero-slide__overlay"></div>
                    </div>

                    <div class="container rsa-hero-slide__container">
                        <div class="rsa-hero-slide__grid">
                            <div class="rsa-hero-slide__content" data-animation="fade-up">
                                <?php if ( 0 === $index && $badge ) : ?>
                                    <div class="rsa-hero-slide__badge">
                                        <span class="rsa-hero-slide__badge-dot" aria-hidden="true"></span>
                                        <?php echo esc_html( $badge ); ?>
                                    </div>
                                <?php elseif ( ! empty( $slide['eyebrow'] ) ) : ?>
                                    <p class="rsa-hero-slide__eyebrow"><?php echo esc_html( $slide['eyebrow'] ); ?></p>
                                <?php endif; ?>

                                <?php
                                $heading_tag = 0 === $index ? 'h1' : 'h2';
                                printf(
                                    '<%1$s class="rsa-hero-slide__heading">',
                                    tag_escape( $heading_tag )
                                );
                                ?>
                                    <span class="rsa-hero-slide__heading-line"><?php echo esc_html( $slide['heading'] ); ?></span>
                                    <?php if ( ! empty( $slide['heading_em'] ) ) : ?>
                                        <em class="rsa-hero-slide__heading-em"><?php echo esc_html( $slide['heading_em'] ); ?></em>
                                    <?php endif; ?>
                                <?php printf( '</%s>', tag_escape( $heading_tag ) ); ?>

                                <span class="rsa-hero-slide__divider" aria-hidden="true"></span>

                                <?php if ( ! empty( $slide['subheading'] ) ) : ?>
                                    <p class="rsa-hero-slide__subheading"><?php echo esc_html( $slide['subheading'] ); ?></p>
                                <?php endif; ?>

                                <?php include __DIR__ . '/hero-actions.php'; ?>

                                <?php if ( 0 === $index && ! empty( $stats ) ) : ?>
                                    <?php include __DIR__ . '/hero-stats.php'; ?>
                                <?php endif; ?>
                            </div>

                            <div class="rsa-hero-slide__visual" aria-hidden="true">
                                <div class="rsa-hero-slide__rings"></div>
                                <div class="rsa-hero-slide__shape"></div>
                                <?php if ( ! empty( $slide['product'] ) ) : ?>
                                    <?php
                                    rsa_responsive_img( [
                                        'src'      => $slide['product'],
                                        'alt'      => $slide['product_alt'] ?? '',
                                        'class'    => 'rsa-hero-slide__product',
                                        'loading'  => 0 === $index ? 'eager' : 'lazy',
                                        'priority' => 0 === $index,
                                        'sizes'    => '(max-width: 767px) 72vw, (max-width: 1199px) 40vw, 420px',
                                    ] );
                                    ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="rsa-hero-swiper__footer">
            <div class="rsa-hero-swiper__fraction" aria-live="polite">
                <span class="rsa-hero-swiper__fraction-current">01</span>
                <span class="rsa-hero-swiper__fraction-sep" aria-hidden="true">/</span>
                <span class="rsa-hero-swiper__fraction-total"><?php echo esc_html( str_pad( (string) $slide_count, 2, '0', STR_PAD_LEFT ) ); ?></span>
            </div>
            <div class="rsa-hero-swiper__pagination swiper-pagination"></div>
            <div class="rsa-hero-swiper__nav">
                <button type="button" class="rsa-hero-swiper__arrow rsa-hero-swiper__arrow--prev swiper-button-prev" aria-label="<?php esc_attr_e( 'Previous slide', 'rudraksh-silver-art' ); ?>"></button>
                <button type="button" class="rsa-hero-swiper__arrow rsa-hero-swiper__arrow--next swiper-button-next" aria-label="<?php esc_attr_e( 'Next slide', 'rudraksh-silver-art' ); ?>"></button>
            </div>
        </div>

        <div class="rsa-hero__scroll" aria-hidden="true">
            <span class="rsa-hero__scroll-line"></span>
            <span class="rsa-hero__scroll-text"><?php esc_html_e( 'Scroll', 'rudraksh-silver-art' ); ?></span>
        </div>
    </div>
</section>

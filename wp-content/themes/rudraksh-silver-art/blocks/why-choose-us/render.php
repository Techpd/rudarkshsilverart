<?php
$section_title    = $attributes['sectionTitle']    ?? 'Why Choose Rudraksh Silver Art';
$section_subtitle = $attributes['sectionSubtitle'] ?? '';
$bg_color         = $attributes['bgColor']         ?? '#1A1A2E';
$pt               = $attributes['paddingTop']       ?? '80px';
$pb               = $attributes['paddingBottom']    ?? '80px';
$reasons          = $attributes['reasons']         ?? [
    [ 'title' => 'Certified 925 Sterling Silver',   'desc' => 'Every piece is hallmarked and certified for purity.' ],
    [ 'title' => '38+ Years of Legacy',             'desc' => 'Trusted craftsmanship handed down through generations.' ],
    [ 'title' => 'Pan-India Delivery',              'desc' => 'Secure, insured shipping to all Indian cities.' ],
    [ 'title' => 'Lifetime Craftsmanship Warranty', 'desc' => 'We stand behind every piece we create.' ],
    [ 'title' => '100% Customisable',               'desc' => 'Your design, your measurements, your silver.' ],
    [ 'title' => 'Trusted by 5000+ Families',       'desc' => 'Reviews that speak for our quality and service.' ],
];
?>
<section class="rsa-why-us wp-block-rudraksh-why-choose-us"
    style="background-color:<?php echo esc_attr( $bg_color ); ?>;color:#fff;padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;">
    <div class="container">
        <div class="rsa-section-header text-center" data-animation="fade-up">
            <h2 class="rsa-section-title" style="color:#C9A84C"><?php echo wp_kses_post( $section_title ); ?></h2>
            <?php if ( $section_subtitle ) : ?><p class="rsa-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p><?php endif; ?>
            <span class="rsa-section-divider"></span>
        </div>
        <div class="row g-4">
            <?php foreach ( $reasons as $i => $reason ) : ?>
            <div class="col-md-6 col-lg-4" data-animation="fade-up" data-delay="<?php echo $i * 100; ?>">
                <div class="rsa-why-card">
                    <div class="rsa-why-card__number" aria-hidden="true"><?php echo str_pad( $i + 1, 2, '0', STR_PAD_LEFT ); ?></div>
                    <h3 class="rsa-why-card__title"><?php echo esc_html( $reason['title'] ?? '' ); ?></h3>
                    <p class="rsa-why-card__desc"><?php echo esc_html( $reason['desc'] ?? '' ); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

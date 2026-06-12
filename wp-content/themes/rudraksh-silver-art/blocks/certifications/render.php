<?php
$section_title    = $attributes['sectionTitle']    ?? 'Certifications & Memberships';
$section_subtitle = $attributes['sectionSubtitle'] ?? '';
$bg_color         = $attributes['bgColor']         ?? '#FAF8F3';
$pt               = $attributes['paddingTop']       ?? '60px';
$pb               = $attributes['paddingBottom']    ?? '60px';
$certs            = $attributes['certifications']  ?? [
    [ 'name' => 'BIS Hallmarked Silver', 'image' => '' ],
    [ 'name' => 'EPCH Member', 'image' => '' ],
    [ 'name' => 'GST Registered', 'image' => '' ],
    [ 'name' => 'ISO Certified Artisan', 'image' => '' ],
];
?>
<section class="rsa-certifications wp-block-rudraksh-certifications"
    style="background-color:<?php echo esc_attr( $bg_color ); ?>;padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;">
    <div class="container">
        <?php if ( $section_title ) : ?>
        <h2 class="rsa-section-title text-center" data-animation="fade-up"><?php echo wp_kses_post( $section_title ); ?></h2>
        <?php endif; ?>
        <div class="rsa-certifications__logos" data-animation="fade-up" data-delay="100">
            <?php foreach ( $certs as $cert ) : ?>
            <div class="rsa-certifications__item">
                <?php if ( ! empty( $cert['image'] ) ) : ?>
                    <img src="<?php echo esc_url( $cert['image'] ); ?>" alt="<?php echo esc_attr( $cert['name'] ); ?>" loading="lazy" class="rsa-certifications__logo">
                <?php else : ?>
                    <div class="rsa-certifications__badge"><?php echo esc_html( $cert['name'] ); ?></div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

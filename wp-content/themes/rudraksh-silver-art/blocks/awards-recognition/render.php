<?php
$section_title    = $attributes['sectionTitle']    ?? 'Awards & Recognition';
$section_subtitle = $attributes['sectionSubtitle'] ?? '';
$bg_color         = $attributes['bgColor']         ?? '';
$pt               = $attributes['paddingTop']       ?? '80px';
$pb               = $attributes['paddingBottom']    ?? '80px';
$awards           = $attributes['awards']          ?? [
    [ 'title' => 'National Craft Award', 'year' => '2019', 'issuer' => 'Government of India' ],
    [ 'title' => 'Best Silver Artisan',  'year' => '2021', 'issuer' => 'Rajasthan Crafts Board' ],
    [ 'title' => 'Export Excellence',    'year' => '2023', 'issuer' => 'EPCH India' ],
];
?>
<section class="rsa-awards wp-block-rudraksh-awards-recognition"
    style="<?php echo $bg_color ? 'background-color:' . esc_attr( $bg_color ) . ';' : ''; ?>padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;">
    <div class="container">
        <div class="rsa-section-header text-center" data-animation="fade-up">
            <h2 class="rsa-section-title"><?php echo wp_kses_post( $section_title ); ?></h2>
            <?php if ( $section_subtitle ) : ?><p class="rsa-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p><?php endif; ?>
            <span class="rsa-section-divider"></span>
        </div>
        <div class="row g-4 justify-content-center">
            <?php foreach ( $awards as $i => $award ) : ?>
            <div class="col-md-4" data-animation="fade-up" data-delay="<?php echo $i * 100; ?>">
                <div class="rsa-award-card text-center">
                    <div class="rsa-award-card__icon" aria-hidden="true">🏆</div>
                    <h3 class="rsa-award-card__title"><?php echo esc_html( $award['title'] ?? '' ); ?></h3>
                    <?php if ( ! empty( $award['year'] ) ) : ?><span class="rsa-award-card__year"><?php echo esc_html( $award['year'] ); ?></span><?php endif; ?>
                    <?php if ( ! empty( $award['issuer'] ) ) : ?><p class="rsa-award-card__issuer"><?php echo esc_html( $award['issuer'] ); ?></p><?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

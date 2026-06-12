<?php
$section_title = $attributes['sectionTitle'] ?? '';
$bg_color      = $attributes['bgColor']      ?? '#1A1A2E';
$text_color    = $attributes['textColor']    ?? '#fff';
$pt            = $attributes['paddingTop']   ?? '80px';
$pb            = $attributes['paddingBottom'] ?? '80px';
$stats = $attributes['stats'] ?? [
    [ 'number' => '38+',   'suffix' => '',  'label' => 'Years of Excellence' ],
    [ 'number' => '10000', 'suffix' => '+', 'label' => 'Pieces Crafted' ],
    [ 'number' => '5000',  'suffix' => '+', 'label' => 'Happy Families' ],
    [ 'number' => '100',   'suffix' => '%', 'label' => 'BIS Hallmarked' ],
];

if ( empty( $stats ) ) return;
?>
<section class="rsa-stats-section wp-block-rudraksh-statistics-counter"
    style="background-color:<?php echo esc_attr( $bg_color ); ?>;color:<?php echo esc_attr( $text_color ); ?>;padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;">
    <div class="container">
        <?php if ( $section_title ) : ?>
            <h2 class="rsa-stats-section__title text-center" data-animation="fade-up">
                <?php echo wp_kses_post( $section_title ); ?>
            </h2>
        <?php endif; ?>
        <div class="row g-4 justify-content-center">
            <?php foreach ( $stats as $i => $stat ) : ?>
                <div class="col-6 col-md-3" data-animation="fade-up" data-delay="<?php echo $i * 100; ?>">
                    <div class="rsa-stat-card text-center">
                        <span class="rsa-stat-card__number rsa-counter"
                              data-target="<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $stat['number'] ?? '0' ) ); ?>">
                            <?php echo esc_html( $stat['number'] ?? '0' ); ?>
                        </span>
                        <span class="rsa-stat-card__suffix"><?php echo esc_html( $stat['suffix'] ?? '' ); ?></span>
                        <p class="rsa-stat-card__label"><?php echo esc_html( $stat['label'] ?? '' ); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

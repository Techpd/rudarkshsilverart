<?php
$section_title    = $attributes['sectionTitle']    ?? 'Our Process';
$section_subtitle = $attributes['sectionSubtitle'] ?? 'From concept to creation — your journey with us.';
$bg_color         = $attributes['bgColor']         ?? '';
$pt               = $attributes['paddingTop']       ?? '80px';
$pb               = $attributes['paddingBottom']    ?? '80px';
$steps            = $attributes['steps']           ?? [
    [ 'step' => '01', 'title' => 'Share Your Vision',      'desc' => 'Tell us what you want — a design, a sketch, or just an idea.' ],
    [ 'step' => '02', 'title' => 'Design & Approval',      'desc' => 'Our designers create a detailed sketch for your review.' ],
    [ 'step' => '03', 'title' => 'Master Craftsmanship',   'desc' => 'Our silversmiths bring your design to life in pure silver.' ],
    [ 'step' => '04', 'title' => 'Quality & Hallmarking',  'desc' => 'Every piece is checked for purity, finish, and certified.' ],
    [ 'step' => '05', 'title' => 'Secure Delivery',        'desc' => 'We deliver to your doorstep with insurance and care.' ],
];
?>
<section class="rsa-process wp-block-rudraksh-process-timeline"
    style="<?php echo $bg_color ? 'background-color:' . esc_attr( $bg_color ) . ';' : ''; ?>padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;">
    <div class="container">
        <div class="rsa-section-header text-center" data-animation="fade-up">
            <h2 class="rsa-section-title"><?php echo wp_kses_post( $section_title ); ?></h2>
            <?php if ( $section_subtitle ) : ?><p class="rsa-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p><?php endif; ?>
            <span class="rsa-section-divider"></span>
        </div>
        <div class="rsa-timeline">
            <?php foreach ( $steps as $i => $step ) : ?>
            <div class="rsa-timeline__item <?php echo $i % 2 === 0 ? 'rsa-timeline__item--left' : 'rsa-timeline__item--right'; ?>" data-animation="fade-up" data-delay="<?php echo $i * 100; ?>">
                <div class="rsa-timeline__content">
                    <span class="rsa-timeline__step" aria-hidden="true"><?php echo esc_html( $step['step'] ?? '' ); ?></span>
                    <h3 class="rsa-timeline__title"><?php echo esc_html( $step['title'] ?? '' ); ?></h3>
                    <p class="rsa-timeline__desc"><?php echo esc_html( $step['desc'] ?? '' ); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

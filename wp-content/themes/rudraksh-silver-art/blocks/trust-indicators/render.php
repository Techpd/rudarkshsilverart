<?php
$section_title = $attributes['sectionTitle'] ?? '';
$bg_color      = $attributes['bgColor']      ?? '#2b2118';
$pt            = $attributes['paddingTop']   ?? '40px';
$pb            = $attributes['paddingBottom'] ?? '40px';
$indicators    = $attributes['indicators']   ?? [
    [ 'icon' => '🛡️', 'text' => '925 Sterling Silver Certified' ],
    [ 'icon' => '🚚', 'text' => 'Free Shipping Pan India' ],
    [ 'icon' => '🔒', 'text' => 'Secure & Insured Delivery' ],
    [ 'icon' => '↩️', 'text' => '30-Day Quality Guarantee' ],
    [ 'icon' => '✏️', 'text' => '100% Customisable' ],
];
?>
<div class="rsa-trust wp-block-rudraksh-trust-indicators"
    style="background-color:<?php echo esc_attr( $bg_color ); ?>;padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>; color:#fff;">
    <div class="container">
        <div class="rsa-trust__bar">
            <?php foreach ( $indicators as $ind ) : ?>
            <div class="rsa-trust__item">
                <span class="rsa-trust__icon" aria-hidden="true"><?php echo esc_html( $ind['icon'] ?? '' ); ?></span>
                <span class="rsa-trust__text"><?php echo esc_html( $ind['text'] ?? '' ); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

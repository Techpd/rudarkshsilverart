<?php
$section_title    = $attributes['sectionTitle']    ?? '';
$section_subtitle = $attributes['sectionSubtitle'] ?? '';
$bg_color         = $attributes['bgColor']         ?? '';
$pt               = $attributes['paddingTop']       ?? '80px';
$pb               = $attributes['paddingBottom']    ?? '80px';
$items            = $attributes['items']           ?? [];
if ( empty( $items ) ) return;
?>
<section class="rsa-icon-grid wp-block-rudraksh-icon-grid"
    style="<?php echo $bg_color ? 'background-color:' . esc_attr( $bg_color ) . ';' : ''; ?>padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;">
    <div class="container">
        <?php if ( $section_title || $section_subtitle ) : ?>
        <div class="rsa-section-header text-center" data-animation="fade-up">
            <?php if ( $section_title ) : ?><h2 class="rsa-section-title"><?php echo wp_kses_post( $section_title ); ?></h2><?php endif; ?>
            <?php if ( $section_subtitle ) : ?><p class="rsa-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p><?php endif; ?>
            <span class="rsa-section-divider"></span>
        </div>
        <?php endif; ?>
        <div class="row g-3 justify-content-center">
            <?php foreach ( $items as $i => $item ) : ?>
            <div class="col-6 col-md-3 col-lg-2" data-animation="fade-up" data-delay="<?php echo $i * 80; ?>">
                <div class="rsa-icon-grid__item text-center">
                    <?php if ( ! empty( $item['icon'] ) ) : ?><div class="rsa-icon-grid__icon"><?php echo esc_html( $item['icon'] ); ?></div><?php endif; ?>
                    <?php if ( ! empty( $item['label'] ) ) : ?><p class="rsa-icon-grid__label"><?php echo esc_html( $item['label'] ); ?></p><?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

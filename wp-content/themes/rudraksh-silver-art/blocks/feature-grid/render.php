<?php
$section_title    = $attributes['sectionTitle']    ?? '';
$section_subtitle = $attributes['sectionSubtitle'] ?? '';
$columns          = absint( $attributes['columns'] ?? 3 );
$features         = $attributes['features']        ?? [];
$bg_color         = $attributes['bgColor']         ?? '';
$pt               = $attributes['paddingTop']       ?? '80px';
$pb               = $attributes['paddingBottom']    ?? '80px';

if ( empty( $features ) ) return;

$col_class = match( $columns ) {
    2       => 'col-md-6',
    4       => 'col-md-6 col-lg-3',
    default => 'col-md-6 col-lg-4',
};
?>
<section class="rsa-feature-grid wp-block-rudraksh-feature-grid"
    style="<?php echo $bg_color ? 'background-color:' . esc_attr( $bg_color ) . ';' : ''; ?>padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;">
    <div class="container">
        <?php if ( $section_title || $section_subtitle ) : ?>
            <div class="rsa-section-header text-center" data-animation="fade-up">
                <?php if ( $section_title ) : ?>
                    <h2 class="rsa-section-title"><?php echo wp_kses_post( $section_title ); ?></h2>
                <?php endif; ?>
                <?php if ( $section_subtitle ) : ?>
                    <p class="rsa-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p>
                <?php endif; ?>
                <span class="rsa-section-divider" aria-hidden="true"></span>
            </div>
        <?php endif; ?>
        <div class="row g-4">
            <?php foreach ( $features as $i => $feat ) : ?>
                <div class="<?php echo esc_attr( $col_class ); ?>" data-animation="fade-up" data-delay="<?php echo $i * 100; ?>">
                    <div class="rsa-feature-card text-center">
                        <?php if ( ! empty( $feat['icon'] ) ) : ?>
                            <div class="rsa-feature-card__icon" aria-hidden="true">
                                <?php echo rsa_icon( $feat['icon'], 'rsa-icon' ) ?: esc_html( $feat['icon'] ); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ( ! empty( $feat['title'] ) ) : ?>
                            <h3 class="rsa-feature-card__title"><?php echo esc_html( $feat['title'] ); ?></h3>
                        <?php endif; ?>
                        <?php if ( ! empty( $feat['description'] ) ) : ?>
                            <p class="rsa-feature-card__desc"><?php echo esc_html( $feat['description'] ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

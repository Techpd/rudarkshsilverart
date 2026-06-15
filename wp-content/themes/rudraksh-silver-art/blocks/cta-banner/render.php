<?php
$bg_image   = $attributes['bgImage']      ?? [];
$bg_color   = $attributes['bgColor']      ?? '#2b2118';
$overlay    = $attributes['overlayColor'] ?? 'rgba(26,26,46,0.85)';
$badge      = $attributes['badge']        ?? '';
$heading    = $attributes['heading']      ?? '';
$subheading = $attributes['subheading']   ?? '';
$btn1_text  = $attributes['btn1Text']     ?? '';
$btn1_url   = $attributes['btn1Url']      ?? '#contact';
$btn2_text  = $attributes['btn2Text']     ?? '';
$btn2_type  = $attributes['btn2Type']     ?? 'whatsapp';
$text_color = $attributes['textColor']    ?? '#fff';
$pt         = $attributes['paddingTop']   ?? '80px';
$pb         = $attributes['paddingBottom'] ?? '80px';

$bg_url     = $bg_image['url'] ?? '';

$btn2_url = match( $btn2_type ) {
    'whatsapp' => rsa_whatsapp_url(),
    'phone'    => rsa_phone_url(),
    default    => '#contact',
};
?>
<section class="rsa-cta-banner wp-block-rudraksh-cta-banner"
    style="background-color:<?php echo esc_attr( $bg_color ); ?>;color:<?php echo esc_attr( $text_color ); ?>;padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>; position:relative; overflow:hidden;">

    <?php if ( $bg_url ) : ?>
        <div class="rsa-cta-banner__bg" aria-hidden="true"
             style="background-image:url('<?php echo esc_url( $bg_url ); ?>'); background-size:cover; background-position:center; position:absolute; inset:0;">
            <div style="position:absolute; inset:0; background:<?php echo esc_attr( $overlay ); ?>;"></div>
        </div>
    <?php endif; ?>

    <div class="container" style="position:relative; z-index:2;">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <?php if ( $badge ) : ?>
                    <span class="rsa-section-badge" data-animation="fade-down"><?php echo esc_html( $badge ); ?></span>
                <?php endif; ?>
                <?php if ( $heading ) : ?>
                    <h2 class="rsa-cta-banner__heading" data-animation="fade-up"><?php echo wp_kses_post( $heading ); ?></h2>
                <?php endif; ?>
                <?php if ( $subheading ) : ?>
                    <p class="rsa-cta-banner__subheading" data-animation="fade-up" data-delay="100"><?php echo esc_html( $subheading ); ?></p>
                <?php endif; ?>
                <div class="rsa-cta-banner__actions" data-animation="fade-up" data-delay="200">
                    <?php if ( $btn1_text ) : ?>
                        <a href="<?php echo esc_url( rsa_page_url( $btn1_url ?: '#contact' ) ); ?>" class="rsa-btn rsa-btn--primary rsa-btn--lg">
                            <?php echo esc_html( $btn1_text ); ?>
                        </a>
                    <?php endif; ?>
                    <?php if ( $btn2_text ) : ?>
                        <a href="<?php echo esc_url( rsa_page_url( $btn2_url ) ); ?>"
                           class="rsa-btn rsa-btn--whatsapp rsa-btn--lg"
                           <?php echo $btn2_type === 'whatsapp' ? 'target="_blank" rel="noopener"' : ''; ?>>
                            <?php echo esc_html( $btn2_text ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

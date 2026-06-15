<?php
/** Shared hero CTA buttons — included by section-hero.php */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="rsa-hero__actions">
    <?php if ( ! empty( $btn1_text ) ) : ?>
        <a href="<?php echo esc_url( rsa_page_url( $btn1_url ) ); ?>" class="rsa-btn rsa-btn--primary rsa-btn--lg">
            <?php echo esc_html( $btn1_text ); ?>
            <span class="rsa-btn__arrow" aria-hidden="true">→</span>
        </a>
    <?php endif; ?>
    <?php if ( ! empty( $btn2_text ) ) : ?>
        <a href="<?php echo esc_url( rsa_page_url( $btn2_url ) ); ?>" class="rsa-btn rsa-btn--outline rsa-btn--lg">
            <?php echo esc_html( $btn2_text ); ?>
        </a>
    <?php endif; ?>
    <?php if ( ! empty( $show_wa ) && rsa_get( 'rsa_whatsapp', '' ) ) : ?>
        <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" target="_blank" rel="noopener" class="rsa-btn rsa-btn--outline-light rsa-btn--lg rsa-btn--wa-link rsa-hero__wa-btn">
            <?php echo rsa_social_icon( 'whatsapp' ); ?>
            <?php esc_html_e( 'WhatsApp', 'rudraksh-silver-art' ); ?>
        </a>
    <?php endif; ?>
</div>

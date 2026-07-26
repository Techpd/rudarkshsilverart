<?php
/**
 * Inquiry form + contact details — used on Contact page and homepage.
 */
$phone    = rsa_get( 'rsa_phone', '' );
$whatsapp = rsa_get( 'rsa_whatsapp', '' );
$email    = rsa_get( 'rsa_email', 'info@rudrakshsilverart.com' );
$address  = rsa_get( 'rsa_address', '' );
?>
<section class="rsa-inquiry py-5" id="contact">
    <div class="container">
        <?php rsa_section_header(
            rsa_get( 'rsa_inquiry_contact_title', 'Get in Touch' ),
            rsa_get( 'rsa_inquiry_title', 'Send Us an Enquiry' ),
            rsa_get( 'rsa_inquiry_subtitle', 'Fill the form and our team will reach you within 24 hours.' )
        ); ?>

        <div class="row g-5 rsa-inquiry__grid align-items-stretch">
            <div class="col-lg-4" data-animation="fade-right">
                <div class="rsa-contact-info-card rsa-inquiry__contact">
                    <h3 class="rsa-contact-info-card__title"><?php echo esc_html( rsa_get( 'rsa_inquiry_contact_title', 'Contact Details' ) ); ?></h3>

                    <?php if ( $phone ) : ?>
                        <div class="rsa-contact-info-card__item">
                            <span class="rsa-contact-info-card__icon" aria-hidden="true">📞</span>
                            <div>
                                <strong><?php esc_html_e( 'Call Us', 'rudraksh-silver-art' ); ?></strong>
                                <a href="<?php echo esc_url( rsa_phone_url() ); ?>" class="rsa-contact-info-card__link d-block"><?php echo esc_html( $phone ); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $whatsapp ) : ?>
                        <div class="rsa-contact-info-card__item">
                            <span class="rsa-contact-info-card__icon" aria-hidden="true">💬</span>
                            <div>
                                <strong><?php esc_html_e( 'WhatsApp', 'rudraksh-silver-art' ); ?></strong>
                                <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" target="_blank" rel="noopener" class="rsa-contact-info-card__link d-block">+<?php echo esc_html( preg_replace( '/[^0-9]/', '', $whatsapp ) ); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $email ) : ?>
                        <div class="rsa-contact-info-card__item">
                            <span class="rsa-contact-info-card__icon" aria-hidden="true">✉️</span>
                            <div>
                                <strong><?php esc_html_e( 'Email', 'rudraksh-silver-art' ); ?></strong>
                                <a href="mailto:<?php echo esc_attr( $email ); ?>" class="rsa-contact-info-card__link d-block"><?php echo esc_html( $email ); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $address ) : ?>
                        <div class="rsa-contact-info-card__item">
                            <span class="rsa-contact-info-card__icon" aria-hidden="true">📍</span>
                            <div>
                                <strong><?php esc_html_e( 'Visit Us', 'rudraksh-silver-art' ); ?></strong>
                                <address class="rsa-contact-info-card__address"><?php echo nl2br( esc_html( $address ) ); ?></address>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $whatsapp ) : ?>
                        <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" target="_blank" rel="noopener" class="rsa-btn rsa-btn--outline rsa-btn--wa-link w-100 mt-2">
                            <?php echo rsa_social_icon( 'whatsapp' ); ?>
                            <?php echo esc_html( rsa_get( 'rsa_inquiry_wa_btn_text', 'Quick WhatsApp Inquiry' ) ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-8" data-animation="fade-left">
                <?php
                rsa_render_inquiry_form( [
                    'shell_title' => __( 'Enquiry Form', 'rudraksh-silver-art' ),
                ] );
                ?>
            </div>
        </div>
    </div>
</section>

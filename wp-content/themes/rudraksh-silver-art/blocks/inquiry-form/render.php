<?php
$section_title    = $attributes['sectionTitle']    ?? 'Get in Touch';
$section_subtitle = $attributes['sectionSubtitle'] ?? '';
$form_type        = $attributes['formType']        ?? 'general';
$bg_color         = $attributes['bgColor']         ?? '#fdfaf5';
$pt               = $attributes['paddingTop']       ?? '80px';
$pb               = $attributes['paddingBottom']    ?? '80px';

$phone     = rsa_get( 'rsa_phone', '' );
$whatsapp  = rsa_get( 'rsa_whatsapp', '' );
$email     = rsa_get( 'rsa_email', 'info@rudrakshsilverart.com' );
$address   = rsa_get( 'rsa_address', '' );
$hours     = rsa_option( 'rsa_business_hours', 'Mon–Sat: 10am – 7pm' );

$form_titles = [
    'general'      => 'General Inquiry',
    'product'      => 'Product Inquiry',
    'bulk'         => 'Bulk Order Inquiry',
    'custom-design'=> 'Custom Design Inquiry',
];
$form_title = $form_titles[ $form_type ] ?? 'Send Inquiry';
$block_id   = 'inquiry-' . wp_unique_id();
?>
<section
    id="<?php echo esc_attr( $block_id ); ?>"
    class="rsa-inquiry-section wp-block-rudraksh-inquiry-form"
    style="background-color:<?php echo esc_attr( $bg_color ); ?>;padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;"
>
    <div class="container">

        <div class="rsa-section-header text-center" data-animation="fade-up">
            <?php if ( $section_title ) : ?>
                <h2 class="rsa-section-title"><?php echo wp_kses_post( $section_title ); ?></h2>
            <?php endif; ?>
            <?php if ( $section_subtitle ) : ?>
                <p class="rsa-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p>
            <?php endif; ?>
            <span class="rsa-section-divider" aria-hidden="true"></span>
        </div>

        <div class="row g-5 align-items-start">

            <!-- Contact Info -->
            <div class="col-lg-4" data-animation="fade-right">
                <div class="rsa-contact-info-card">
                    <h3 class="rsa-contact-info-card__title"><?php esc_html_e( 'Contact Details', 'rudraksh-silver-art' ); ?></h3>

                    <?php if ( $phone ) : ?>
                        <div class="rsa-contact-info-card__item">
                            <span class="rsa-contact-info-card__icon" aria-hidden="true">📞</span>
                            <div>
                                <strong><?php esc_html_e( 'Call Us', 'rudraksh-silver-art' ); ?></strong>
                                <a href="<?php echo esc_url( rsa_phone_url() ); ?>" class="rsa-contact-info-card__link d-block">
                                    <?php echo esc_html( $phone ); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $whatsapp ) : ?>
                        <div class="rsa-contact-info-card__item">
                            <span class="rsa-contact-info-card__icon" aria-hidden="true">💬</span>
                            <div>
                                <strong><?php esc_html_e( 'WhatsApp', 'rudraksh-silver-art' ); ?></strong>
                                <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" target="_blank" rel="noopener" class="rsa-contact-info-card__link d-block">
                                    +<?php echo esc_html( $whatsapp ); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $email ) : ?>
                        <div class="rsa-contact-info-card__item">
                            <span class="rsa-contact-info-card__icon" aria-hidden="true">✉️</span>
                            <div>
                                <strong><?php esc_html_e( 'Email', 'rudraksh-silver-art' ); ?></strong>
                                <a href="mailto:<?php echo esc_attr( $email ); ?>" class="rsa-contact-info-card__link d-block">
                                    <?php echo esc_html( $email ); ?>
                                </a>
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

                    <?php if ( $hours ) : ?>
                        <div class="rsa-contact-info-card__item">
                            <span class="rsa-contact-info-card__icon" aria-hidden="true">🕐</span>
                            <div>
                                <strong><?php esc_html_e( 'Business Hours', 'rudraksh-silver-art' ); ?></strong>
                                <p class="mb-0"><?php echo nl2br( esc_html( $hours ) ); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" target="_blank" rel="noopener" class="rsa-btn rsa-btn--outline rsa-btn--wa-link w-100 mt-4">
                        <?php echo rsa_social_icon( 'whatsapp' ); ?>
                        <?php echo esc_html( rsa_get( 'rsa_inquiry_wa_btn_text', 'Quick WhatsApp Inquiry' ) ); ?>
                    </a>
                </div>
            </div>

            <!-- Form -->
            <div class="col-lg-8" data-animation="fade-left">
                <?php
                rsa_render_inquiry_form( [
                    'shell_title' => $form_title,
                ] );
                ?>
            </div>

        </div>
    </div>
</section>

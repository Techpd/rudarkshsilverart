<?php
/**
 * Homepage: CTA Banner + FAQ + Inquiry Form + WhatsApp Strip
 */

/* ── CTA Banner ──────────────────────────────────────────────── */
if ( rsa_section_enabled( 'cta' ) ) :
$badge  = rsa_get( 'rsa_cta_badge',     'Limited Slots' );
$head   = rsa_get( 'rsa_cta_heading',   'Commission Your Silver Masterpiece Today' );
$sub    = rsa_get( 'rsa_cta_subheading','Join 10,000+ families who trust Rudraksh Silver Art.' );
$btn1t  = rsa_get( 'rsa_cta_btn1_text', 'Get Free Consultation' );
$btn1u  = rsa_get( 'rsa_cta_btn1_url',  '#contact' );
$btn2t  = rsa_get( 'rsa_cta_btn2_text', 'Call Us Now' );
$phone  = rsa_get( 'rsa_phone', '' );
$bg_img = rsa_section_image( 'rsa_cta_bg_image' );
?>
<section class="rsa-cta-banner<?php echo $bg_img ? ' rsa-cta-banner--has-bg' : ''; ?>" aria-label="<?php esc_attr_e( 'Call to action', 'rudraksh-silver-art' ); ?>">
    <?php if ( $bg_img ) : ?>
    <div class="rsa-cta-banner__bg" aria-hidden="true">
        <?php
        rsa_responsive_img( [
            'src'     => $bg_img,
            'alt'     => '',
            'class'   => 'rsa-cta-banner__bg-img',
            'loading' => 'lazy',
            'sizes'   => '100vw',
        ] );
        ?>
        <div class="rsa-cta-banner__overlay" aria-hidden="true"></div>
    </div>
    <?php endif; ?>
    <div class="container">
        <div class="rsa-cta-banner__inner text-center" data-animation="fade-up">
            <?php if ( $badge ) : ?>
                <span class="rsa-section-badge rsa-section-badge--light"><?php echo esc_html( $badge ); ?></span>
            <?php endif; ?>
            <h2 class="rsa-cta-banner__heading"><?php echo esc_html( $head ); ?></h2>
            <?php if ( $sub ) : ?>
                <p class="rsa-cta-banner__subheading"><?php echo esc_html( $sub ); ?></p>
            <?php endif; ?>
            <div class="rsa-cta-banner__actions">
                <?php if ( $btn1t ) : ?>
                    <a href="<?php echo esc_url( rsa_page_url( $btn1u ?: '#contact' ) ); ?>" class="rsa-btn rsa-btn--primary rsa-btn--lg"><?php echo esc_html( $btn1t ); ?></a>
                <?php endif; ?>
                <?php if ( $btn2t && $phone ) : ?>
                    <a href="<?php echo esc_url( rsa_phone_url() ); ?>" class="rsa-btn rsa-btn--outline-light rsa-btn--lg"><?php echo esc_html( $btn2t ); ?></a>
                <?php endif; ?>
                <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" class="rsa-btn rsa-btn--outline-light rsa-btn--lg rsa-btn--wa-link" target="_blank" rel="noopener">
                    <?php echo rsa_social_icon( 'whatsapp' ); ?>
                    <?php echo esc_html( rsa_get( 'rsa_cta_wa_btn_text', 'WhatsApp Now' ) ); ?>
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
/* ── FAQ Accordion ───────────────────────────────────────────── */
if ( rsa_section_enabled( 'faq' ) ) :
$faqs = new WP_Query( [
    'post_type'      => 'rsa_faq',
    'posts_per_page' => 10,
    'post_status'    => 'publish',
    'meta_key'       => 'rsa_faq_order',
    'orderby'        => 'meta_value_num',
    'order'          => 'ASC',
] );
if ( $faqs->have_posts() ) :
?>
<section class="rsa-faq">
    <div class="container rsa-container--narrow">
        <?php rsa_section_header(
            rsa_get( 'rsa_faq_badge', 'FAQ' ),
            rsa_get( 'rsa_faq_title', 'Frequently Asked Questions' )
        ); ?>
        <div class="rsa-faq-accordion" data-animation-group>
            <?php $n = 0; while ( $faqs->have_posts() ) : $faqs->the_post(); ?>
                <div class="rsa-faq-item <?php echo $n === 0 ? 'rsa-faq-item--open' : ''; ?>" data-animation="fade-up" data-delay="<?php echo $n * 60; ?>">
                    <button class="rsa-faq-question" aria-expanded="<?php echo $n === 0 ? 'true' : 'false'; ?>">
                        <?php the_title(); ?>
                        <span class="rsa-faq-icon" aria-hidden="true"></span>
                    </button>
                    <div class="rsa-faq-answer" <?php echo $n > 0 ? 'hidden' : ''; ?>>
                        <?php echo wp_kses_post( get_the_content() ?: get_the_excerpt() ); ?>
                    </div>
                </div>
            <?php $n++; endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>
<?php endif; endif; ?>

<?php
/* ── Inquiry Form ────────────────────────────────────────────── */
if ( rsa_section_enabled( 'inquiry' ) ) :
?>
<section class="rsa-inquiry" id="contact">
    <div class="container">
        <?php rsa_section_header(
            rsa_get( 'rsa_inquiry_contact_title', 'Get in Touch' ),
            rsa_get( 'rsa_inquiry_title', 'Send Us an Enquiry' ),
            rsa_get( 'rsa_inquiry_subtitle', 'Fill the form and our team will reach you within 24 hours.' )
        ); ?>

        <?php
        $phone    = rsa_get( 'rsa_phone', '' );
        $whatsapp = rsa_get( 'rsa_whatsapp', '' );
        $email    = rsa_get( 'rsa_email', 'info@rudrakshsilverart.com' );
        $address  = rsa_get( 'rsa_address', '' );
        ?>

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
<?php endif; ?>

<?php
/* ── WhatsApp CTA Strip ───────────────────────────────────────── */
if ( rsa_section_enabled( 'wa_cta' ) && rsa_get( 'rsa_whatsapp', '' ) ) :
?>
<section class="rsa-whatsapp-strip">
    <div class="container">
        <div class="rsa-whatsapp-strip__inner text-center">
            <p class="rsa-whatsapp-strip__text">
                <?php echo esc_html( rsa_get( 'rsa_wa_strip_text', 'Need immediate assistance? Chat with our silver experts on WhatsApp!' ) ); ?>
            </p>
            <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" class="rsa-btn rsa-btn--white rsa-btn--wa-link" target="_blank" rel="noopener">
                <?php echo rsa_social_icon( 'whatsapp' ); ?>
                <?php echo esc_html( rsa_get( 'rsa_wa_strip_btn_text', 'Chat on WhatsApp' ) ); ?>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

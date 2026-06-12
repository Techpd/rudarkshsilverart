<?php
$section_title    = $attributes['sectionTitle']    ?? 'Get in Touch';
$section_subtitle = $attributes['sectionSubtitle'] ?? '';
$form_type        = $attributes['formType']        ?? 'general';
$bg_color         = $attributes['bgColor']         ?? '#FAF8F3';
$pt               = $attributes['paddingTop']       ?? '80px';
$pb               = $attributes['paddingBottom']    ?? '80px';

$phone     = rsa_option( 'rsa_phone_number', '' );
$whatsapp  = rsa_option( 'rsa_whatsapp_number', '' );
$email     = rsa_option( 'rsa_email_address', '' );
$address   = rsa_option( 'rsa_office_address', '' );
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

                    <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" target="_blank" rel="noopener" class="rsa-btn rsa-btn--whatsapp w-100 mt-4">
                        <?php esc_html_e( 'Quick WhatsApp Inquiry', 'rudraksh-silver-art' ); ?>
                    </a>
                </div>
            </div>

            <!-- Form -->
            <div class="col-lg-8" data-animation="fade-left">
                <div class="rsa-inquiry-form-wrap">
                    <h3 class="rsa-inquiry-form-wrap__title"><?php echo esc_html( $form_title ); ?></h3>

                    <form
                        class="rsa-inquiry-form"
                        id="<?php echo esc_attr( $block_id ); ?>-form"
                        data-form-type="<?php echo esc_attr( $form_type ); ?>"
                        novalidate
                    >
                        <?php wp_nonce_field( 'rsa_inquiry_form', '_rsa_nonce', false ); ?>
                        <input type="hidden" name="action" value="rsa_submit_inquiry">
                        <input type="hidden" name="form_type" value="<?php echo esc_attr( $form_type ); ?>">
                        <!-- Honeypot -->
                        <div class="rsa-hp" aria-hidden="true" style="display:none !important;">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="<?php echo esc_attr( $block_id ); ?>-name" class="form-label">
                                    <?php esc_html_e( 'Full Name', 'rudraksh-silver-art' ); ?> <span aria-hidden="true">*</span>
                                </label>
                                <input type="text" name="name" id="<?php echo esc_attr( $block_id ); ?>-name"
                                       class="form-control rsa-input" required
                                       placeholder="<?php esc_attr_e( 'Your full name', 'rudraksh-silver-art' ); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="<?php echo esc_attr( $block_id ); ?>-phone" class="form-label">
                                    <?php esc_html_e( 'Phone / WhatsApp', 'rudraksh-silver-art' ); ?> <span aria-hidden="true">*</span>
                                </label>
                                <input type="tel" name="phone" id="<?php echo esc_attr( $block_id ); ?>-phone"
                                       class="form-control rsa-input" required
                                       placeholder="+91 98765 43210">
                            </div>
                            <div class="col-md-6">
                                <label for="<?php echo esc_attr( $block_id ); ?>-email" class="form-label">
                                    <?php esc_html_e( 'Email Address', 'rudraksh-silver-art' ); ?>
                                </label>
                                <input type="email" name="email" id="<?php echo esc_attr( $block_id ); ?>-email"
                                       class="form-control rsa-input"
                                       placeholder="you@email.com">
                            </div>
                            <div class="col-md-6">
                                <label for="<?php echo esc_attr( $block_id ); ?>-city" class="form-label">
                                    <?php esc_html_e( 'City', 'rudraksh-silver-art' ); ?>
                                </label>
                                <input type="text" name="city" id="<?php echo esc_attr( $block_id ); ?>-city"
                                       class="form-control rsa-input"
                                       placeholder="<?php esc_attr_e( 'Your city', 'rudraksh-silver-art' ); ?>">
                            </div>

                            <?php if ( in_array( $form_type, [ 'product', 'bulk', 'custom-design' ], true ) ) : ?>
                            <div class="col-12">
                                <label for="<?php echo esc_attr( $block_id ); ?>-interest" class="form-label">
                                    <?php esc_html_e( 'Product / Category of Interest', 'rudraksh-silver-art' ); ?>
                                </label>
                                <select name="interest" id="<?php echo esc_attr( $block_id ); ?>-interest" class="form-select rsa-input">
                                    <option value=""><?php esc_html_e( '— Select Category —', 'rudraksh-silver-art' ); ?></option>
                                    <?php
                                    $cats = get_terms( [ 'taxonomy' => 'rsa_product_cat', 'hide_empty' => false ] );
                                    if ( ! is_wp_error( $cats ) ) :
                                        foreach ( $cats as $cat ) : ?>
                                            <option value="<?php echo esc_attr( $cat->slug ); ?>"><?php echo esc_html( $cat->name ); ?></option>
                                        <?php endforeach;
                                    endif; ?>
                                    <option value="custom"><?php esc_html_e( 'Custom / Bespoke Design', 'rudraksh-silver-art' ); ?></option>
                                    <option value="gift"><?php esc_html_e( 'Silver Gifts', 'rudraksh-silver-art' ); ?></option>
                                    <option value="bulk"><?php esc_html_e( 'Bulk Corporate Order', 'rudraksh-silver-art' ); ?></option>
                                </select>
                            </div>
                            <?php endif; ?>

                            <?php if ( $form_type === 'bulk' ) : ?>
                            <div class="col-md-6">
                                <label for="<?php echo esc_attr( $block_id ); ?>-qty" class="form-label">
                                    <?php esc_html_e( 'Approximate Quantity', 'rudraksh-silver-art' ); ?>
                                </label>
                                <select name="quantity" id="<?php echo esc_attr( $block_id ); ?>-qty" class="form-select rsa-input">
                                    <option value="">— Select —</option>
                                    <option value="10-50">10–50 pieces</option>
                                    <option value="50-200">50–200 pieces</option>
                                    <option value="200-500">200–500 pieces</option>
                                    <option value="500+">500+ pieces</option>
                                </select>
                            </div>
                            <?php endif; ?>

                            <div class="col-12">
                                <label for="<?php echo esc_attr( $block_id ); ?>-message" class="form-label">
                                    <?php esc_html_e( 'Message / Requirements', 'rudraksh-silver-art' ); ?> <span aria-hidden="true">*</span>
                                </label>
                                <textarea name="message" id="<?php echo esc_attr( $block_id ); ?>-message"
                                          class="form-control rsa-input" rows="4" required
                                          placeholder="<?php esc_attr_e( 'Tell us about your requirements...', 'rudraksh-silver-art' ); ?>"></textarea>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="rsa-btn rsa-btn--primary rsa-btn--lg w-100 rsa-inquiry-submit">
                                    <span class="rsa-btn__text"><?php esc_html_e( 'Send Inquiry', 'rudraksh-silver-art' ); ?></span>
                                    <span class="rsa-btn__loading" aria-hidden="true" style="display:none">
                                        <span class="spinner-border spinner-border-sm me-2"></span>
                                        <?php esc_html_e( 'Sending…', 'rudraksh-silver-art' ); ?>
                                    </span>
                                </button>
                            </div>
                        </div>

                        <div class="rsa-form-response mt-3" aria-live="polite"></div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

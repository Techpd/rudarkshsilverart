<?php
/* Reusable inline inquiry form for product/collection pages */
$block_id = 'quick-inquiry-' . wp_unique_id();
?>
<section id="inquiry-section" class="rsa-inquiry-section" style="background:#FAF8F3; padding:60px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="rsa-inquiry-form-wrap">
                    <h3 class="rsa-inquiry-form-wrap__title"><?php esc_html_e( 'Send Product Inquiry', 'rudraksh-silver-art' ); ?></h3>
                    <form class="rsa-inquiry-form" id="<?php echo esc_attr( $block_id ); ?>-form" data-form-type="product" novalidate>
                        <?php wp_nonce_field( 'rsa_inquiry_form', '_rsa_nonce', false ); ?>
                        <input type="hidden" name="action" value="rsa_submit_inquiry">
                        <input type="hidden" name="form_type" value="product">
                        <input type="hidden" name="product_name" value="<?php echo esc_attr( get_the_title() ); ?>">
                        <div class="rsa-hp" aria-hidden="true" style="display:none !important;"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label"><?php esc_html_e( 'Full Name', 'rudraksh-silver-art' ); ?> *</label><input type="text" name="name" class="form-control rsa-input" required placeholder="Your name"></div>
                            <div class="col-md-6"><label class="form-label"><?php esc_html_e( 'Phone / WhatsApp', 'rudraksh-silver-art' ); ?> *</label><input type="tel" name="phone" class="form-control rsa-input" required placeholder="+91 98765 43210"></div>
                            <div class="col-md-6"><label class="form-label"><?php esc_html_e( 'Email', 'rudraksh-silver-art' ); ?></label><input type="email" name="email" class="form-control rsa-input" placeholder="you@email.com"></div>
                            <div class="col-md-6"><label class="form-label"><?php esc_html_e( 'City', 'rudraksh-silver-art' ); ?></label><input type="text" name="city" class="form-control rsa-input" placeholder="Your city"></div>
                            <div class="col-12"><label class="form-label"><?php esc_html_e( 'Message', 'rudraksh-silver-art' ); ?> *</label><textarea name="message" class="form-control rsa-input" rows="3" required placeholder="<?php esc_attr_e( 'Tell us about your requirements...', 'rudraksh-silver-art' ); ?>"></textarea></div>
                            <div class="col-12"><button type="submit" class="rsa-btn rsa-btn--primary rsa-btn--lg w-100 rsa-inquiry-submit"><span class="rsa-btn__text"><?php esc_html_e( 'Submit Inquiry', 'rudraksh-silver-art' ); ?></span><span class="rsa-btn__loading" style="display:none"><span class="spinner-border spinner-border-sm me-2"></span><?php esc_html_e( 'Sending…', 'rudraksh-silver-art' ); ?></span></button></div>
                        </div>
                        <div class="rsa-form-response mt-3" aria-live="polite"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

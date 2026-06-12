<?php
$footer_logo   = rsa_option( 'rsa_footer_logo',   [] );
$site_logo     = rsa_option( 'rsa_site_logo',     [] );
$tagline       = rsa_option( 'rsa_site_tagline',  get_bloginfo( 'description' ) );
$phone         = rsa_option( 'rsa_phone_number',  '' );
$phone2        = rsa_option( 'rsa_phone_number_2','');
$email         = rsa_option( 'rsa_email_address', '' );
$address       = rsa_option( 'rsa_office_address', '' );
$hours         = rsa_option( 'rsa_business_hours', '' );
$facebook      = rsa_option( 'rsa_facebook',   '' );
$instagram     = rsa_option( 'rsa_instagram',  '' );
$youtube       = rsa_option( 'rsa_youtube',    '' );
$linkedin      = rsa_option( 'rsa_linkedin',   '' );
$pinterest     = rsa_option( 'rsa_pinterest',  '' );
$wa_number     = rsa_option( 'rsa_whatsapp_number', '' );
$logo_display  = $footer_logo['url'] ?? $site_logo['url'] ?? '';
?>
<footer class="rsa-footer" role="contentinfo">

    <!-- Footer Top -->
    <div class="rsa-footer__top">
        <div class="container">
            <div class="row g-5">

                <!-- Brand Column -->
                <div class="col-lg-4">
                    <div class="rsa-footer__brand">
                        <?php if ( $logo_display ) : ?>
                            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="rsa-footer__logo-link">
                                <img src="<?php echo esc_url( $logo_display ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="rsa-footer__logo" width="160" height="60" loading="lazy">
                            </a>
                        <?php else : ?>
                            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="rsa-footer__brand-text"><?php bloginfo( 'name' ); ?></a>
                        <?php endif; ?>

                        <?php if ( $tagline ) : ?>
                            <p class="rsa-footer__tagline"><?php echo esc_html( $tagline ); ?></p>
                        <?php endif; ?>

                        <!-- Social Links -->
                        <div class="rsa-footer__social">
                            <?php
                            $socials = [
                                'Facebook'  => [ $facebook,  'f' ],
                                'Instagram' => [ $instagram, '◈' ],
                                'YouTube'   => [ $youtube,   '▶' ],
                                'LinkedIn'  => [ $linkedin,  'in' ],
                                'Pinterest' => [ $pinterest, '𝒫' ],
                            ];
                            foreach ( $socials as $name => [ $url, $icon ] ) :
                                if ( $url ) :
                            ?>
                                <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"
                                   aria-label="<?php echo esc_attr( $name ); ?>"
                                   class="rsa-footer__social-link">
                                    <?php echo esc_html( $icon ); ?>
                                </a>
                            <?php   endif;
                            endforeach; ?>
                        </div>

                        <?php if ( $wa_number ) : ?>
                            <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" target="_blank" rel="noopener" class="rsa-btn rsa-btn--whatsapp rsa-btn--sm mt-3">
                                💬 <?php esc_html_e( 'WhatsApp Us', 'rudraksh-silver-art' ); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-6 col-lg-2">
                    <h3 class="rsa-footer__widget-title"><?php esc_html_e( 'Quick Links', 'rudraksh-silver-art' ); ?></h3>
                    <?php wp_nav_menu( [ 'theme_location' => 'footer-1', 'container' => false, 'menu_class' => 'rsa-footer__menu', 'fallback_cb' => false ] ); ?>
                </div>

                <!-- Products -->
                <div class="col-6 col-lg-2">
                    <h3 class="rsa-footer__widget-title"><?php esc_html_e( 'Products', 'rudraksh-silver-art' ); ?></h3>
                    <?php wp_nav_menu( [ 'theme_location' => 'footer-2', 'container' => false, 'menu_class' => 'rsa-footer__menu', 'fallback_cb' => false ] ); ?>
                </div>

                <!-- Contact -->
                <div class="col-lg-4">
                    <h3 class="rsa-footer__widget-title"><?php esc_html_e( 'Contact Us', 'rudraksh-silver-art' ); ?></h3>
                    <ul class="rsa-footer__contact-list">
                        <?php if ( $phone ) : ?>
                            <li><a href="<?php echo esc_url( rsa_phone_url() ); ?>">📞 <?php echo esc_html( $phone ); ?></a></li>
                        <?php endif; ?>
                        <?php if ( $phone2 ) : ?>
                            <li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone2 ) ); ?>">📞 <?php echo esc_html( $phone2 ); ?></a></li>
                        <?php endif; ?>
                        <?php if ( $email ) : ?>
                            <li><a href="mailto:<?php echo esc_attr( $email ); ?>">✉️ <?php echo esc_html( $email ); ?></a></li>
                        <?php endif; ?>
                        <?php if ( $address ) : ?>
                            <li><address>📍 <?php echo nl2br( esc_html( $address ) ); ?></address></li>
                        <?php endif; ?>
                        <?php if ( $hours ) : ?>
                            <li>🕐 <?php echo nl2br( esc_html( $hours ) ); ?></li>
                        <?php endif; ?>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="rsa-footer__bottom">
        <div class="container">
            <div class="d-md-flex justify-content-between align-items-center">
                <p class="rsa-footer__copy mb-2 mb-md-0">
                    &copy; <?php echo esc_html( date( 'Y' ) ); ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>.
                    <?php esc_html_e( 'All rights reserved.', 'rudraksh-silver-art' ); ?>
                </p>
                <?php wp_nav_menu( [ 'theme_location' => 'footer-3', 'container' => 'nav', 'container_class' => 'rsa-footer__bottom-links', 'menu_class' => 'rsa-footer__bottom-menu', 'fallback_cb' => false, 'depth' => 1 ] ); ?>
            </div>
        </div>
    </div>

</footer>

<?php wp_footer(); ?>
</body>
</html>

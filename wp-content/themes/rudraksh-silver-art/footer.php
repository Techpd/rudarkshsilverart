<?php
$footer_about = rsa_get( 'rsa_footer_about', 'Rudraksh Silver Art — crafting silver masterpieces since 1985. BIS hallmarked 925 sterling silver.' );
$copyright    = rsa_get( 'rsa_footer_copyright', '© ' . date('Y') . ' Rudraksh Silver Art. All rights reserved.' );
$phone        = rsa_get( 'rsa_phone', '' );
$email        = rsa_get( 'rsa_email', '' );
$address      = rsa_get( 'rsa_address', '' );
$hours        = rsa_get( 'rsa_hours', '' );
$logo_id      = get_theme_mod( 'custom_logo' );
$logo_url     = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
$socials      = [ 'instagram', 'facebook', 'youtube', 'pinterest', 'twitter' ];
?>

</div><!-- /#main-content -->

<footer class="rsa-footer" role="contentinfo">
    <div class="container">
        <div class="row g-5 rsa-footer__grid">

            <!-- Brand Column -->
            <div class="col-lg-4 col-md-6">
                <div class="rsa-footer__brand">
                    <?php if ( $logo_url ) : ?>
                        <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="160" height="54" loading="lazy" class="rsa-footer__logo">
                    <?php else : ?>
                        <span class="rsa-footer__logo-text"><?php bloginfo( 'name' ); ?></span>
                    <?php endif; ?>
                    <p class="rsa-footer__about"><?php echo esc_html( $footer_about ); ?></p>

                    <!-- Social Links -->
                    <div class="rsa-footer__social" aria-label="Social media links">
                        <?php foreach ( $socials as $platform ) :
                            $url = rsa_get( "rsa_{$platform}", '' );
                            if ( ! $url ) continue;
                        ?>
                            <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst($platform) ); ?>" class="rsa-footer__social-link">
                                <?php echo rsa_social_icon( $platform ); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 col-6">
                <div class="rsa-footer__widget">
                    <h4 class="rsa-footer__widget-title"><?php esc_html_e( 'Quick Links', 'rudraksh-silver-art' ); ?></h4>
                    <?php
                    wp_nav_menu( [
                        'theme_location' => 'footer-1',
                        'container'      => false,
                        'menu_class'     => 'rsa-footer__links',
                        'depth'          => 1,
                        'fallback_cb'    => function() {
                            $links = [
                                'Home'        => home_url('/'),
                                'About Us'    => home_url('/about/'),
                                'Products'    => home_url('/products/'),
                                'Collections' => home_url('/collections/'),
                                'Gallery'     => home_url('/gallery/'),
                                'Contact'     => home_url( '/#contact' ),
                            ];
                            echo '<ul class="rsa-footer__links">';
                            foreach ( $links as $label => $url ) {
                                echo '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
                            }
                            echo '</ul>';
                        },
                    ] );
                    ?>
                </div>
            </div>

            <!-- Collections Links -->
            <div class="col-lg-2 col-md-6 col-6">
                <div class="rsa-footer__widget">
                    <h4 class="rsa-footer__widget-title"><?php esc_html_e( 'Collections', 'rudraksh-silver-art' ); ?></h4>
                    <?php
                    $collections = new WP_Query([
                        'post_type'      => 'rsa_collection',
                        'posts_per_page' => 5,
                        'post_status'    => 'publish',
                    ]);
                    if ( $collections->have_posts() ) :
                    ?>
                    <ul class="rsa-footer__links">
                        <?php while ( $collections->have_posts() ) : $collections->the_post(); ?>
                            <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                        <?php endwhile; wp_reset_postdata(); ?>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Contact -->
            <div class="col-lg-4 col-md-6">
                <div class="rsa-footer__widget">
                    <h4 class="rsa-footer__widget-title"><?php esc_html_e( 'Contact Us', 'rudraksh-silver-art' ); ?></h4>
                    <ul class="rsa-footer__contact">
                        <?php if ( $phone ) : ?>
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 8.63a19.79 19.79 0 01-3.07-8.67A2 2 0 012 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 7.91a16 16 0 006.09 6.09l1.27-.83a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 15.5v1.42z"/></svg>
                                <a href="<?php echo esc_url( rsa_phone_url() ); ?>"><?php echo esc_html( $phone ); ?></a>
                            </li>
                        <?php endif; ?>
                        <?php if ( $email ) : ?>
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
                            </li>
                        <?php endif; ?>
                        <?php if ( $address ) : ?>
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span><?php echo nl2br( esc_html( $address ) ); ?></span>
                            </li>
                        <?php endif; ?>
                        <?php if ( $hours ) : ?>
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <span><?php echo esc_html( $hours ); ?></span>
                            </li>
                        <?php endif; ?>
                    </ul>

                    <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" class="rsa-btn rsa-btn--outline rsa-btn--sm rsa-btn--wa-link" target="_blank" rel="noopener">
                        <?php echo rsa_social_icon( 'whatsapp' ); ?>
                        <?php esc_html_e( 'Chat on WhatsApp', 'rudraksh-silver-art' ); ?>
                    </a>
                </div>
            </div>

        </div><!-- /.row -->
    </div>

    <!-- Footer Bottom -->
    <div class="rsa-footer__bottom">
        <div class="container">
            <div class="rsa-footer__bottom-inner">
                <span>
                    © <?php echo esc_html( date( 'Y' ) ); ?>
                    <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
                    · <a href="https://rudrakshsilverart.com" target="_blank" rel="noopener">rudrakshsilverart.com</a>
                </span>
                <span class="rsa-footer__craft">
                    <?php
                    echo wp_kses_post(
                        sprintf(
                            __( 'Crafted with ♥ &amp; Devotion · Designed by <a href="%1$s" target="_blank" rel="noopener">%2$s</a>', 'rudraksh-silver-art' ),
                            'https://amitydigitech.com',
                            'Amity Digitech'
                        )
                    );
                    ?>
                </span>
            </div>
        </div>
    </div>
</footer>

<!-- WhatsApp Float Button -->
<?php if ( rsa_get( 'rsa_whatsapp', '' ) ) : ?>
<a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>"
   class="rsa-wa-float"
   target="_blank"
   rel="noopener"
   aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'rudraksh-silver-art' ); ?>">
    <?php echo rsa_social_icon( 'whatsapp' ); ?>
</a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>

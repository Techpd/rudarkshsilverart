<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$loader_enabled = rsa_option( 'rsa_enable_loader', 1 );
$loader_logo    = rsa_option( 'rsa_loader_logo', [] );
if ( $loader_enabled ) :
?>
<div id="rsa-loader" class="rsa-loader" aria-hidden="true" role="status">
    <div class="rsa-loader__inner">
        <?php if ( ! empty( $loader_logo['url'] ) ) : ?>
            <img src="<?php echo esc_url( $loader_logo['url'] ); ?>" alt="" class="rsa-loader__logo" width="80" height="80">
        <?php else : ?>
            <div class="rsa-loader__spinner"></div>
        <?php endif; ?>
        <div class="rsa-loader__bar"><div class="rsa-loader__progress"></div></div>
    </div>
</div>
<?php endif; ?>

<!-- Global WhatsApp Float -->
<?php $wa_number = rsa_option( 'rsa_whatsapp_number', '' ); if ( $wa_number ) : ?>
<a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>"
   target="_blank" rel="noopener"
   class="rsa-wa-float"
   aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'rudraksh-silver-art' ); ?>"
   title="<?php esc_attr_e( 'Chat on WhatsApp', 'rudraksh-silver-art' ); ?>">
    <svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
    <span class="rsa-wa-float__pulse" aria-hidden="true"></span>
</a>
<?php endif; ?>

<!-- Sticky Mobile CTA bar -->
<div class="rsa-sticky-mobile-cta d-lg-none" id="rsa-mobile-cta">
    <?php if ( $wa_number ) : ?>
        <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" target="_blank" rel="noopener" class="rsa-sticky-mobile-cta__btn rsa-sticky-mobile-cta__btn--wa">
            <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            <?php esc_html_e( 'WhatsApp', 'rudraksh-silver-art' ); ?>
        </a>
    <?php endif; ?>
    <?php $phone = rsa_option( 'rsa_phone_number', '' ); if ( $phone ) : ?>
        <a href="<?php echo esc_url( rsa_phone_url() ); ?>" class="rsa-sticky-mobile-cta__btn rsa-sticky-mobile-cta__btn--call">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 12 19.79 19.79 0 01.1 3.38 2 2 0 012.07 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
            <?php esc_html_e( 'Call Now', 'rudraksh-silver-art' ); ?>
        </a>
    <?php endif; ?>
    <a href="#rsa-inquiry-section" class="rsa-sticky-mobile-cta__btn rsa-sticky-mobile-cta__btn--enquire">
        <?php esc_html_e( 'Enquire', 'rudraksh-silver-art' ); ?>
    </a>
</div>

<!-- Header -->
<?php
// WordPress native custom_logo takes priority over ACF option
$wp_logo_id = get_theme_mod( 'custom_logo' );
$site_logo  = [];
if ( $wp_logo_id ) {
    $img = wp_get_attachment_image_src( $wp_logo_id, 'full' );
    if ( $img ) {
        $site_logo = [ 'url' => $img[0], 'width' => $img[1], 'height' => $img[2] ];
    }
}
if ( empty( $site_logo['url'] ) ) {
    $site_logo = rsa_option( 'rsa_site_logo', [] );
}
$mobile_logo = rsa_option( 'rsa_mobile_logo', [] );
if ( empty( $mobile_logo['url'] ) && ! empty( $site_logo['url'] ) ) {
    $mobile_logo = $site_logo;
}
$phone       = rsa_option( 'rsa_phone_number', '' );
$email       = rsa_option( 'rsa_email_address', '' );
$facebook    = rsa_option( 'rsa_facebook', '' );
$instagram   = rsa_option( 'rsa_instagram', '' );
$youtube     = rsa_option( 'rsa_youtube', '' );
?>
<header class="rsa-header" id="rsa-header" role="banner">

    <!-- Top Bar -->
    <?php if ( $phone || $email ) : ?>
    <div class="rsa-header__topbar d-none d-lg-block">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="rsa-header__topbar-left">
                    <?php if ( $phone ) : ?>
                        <a href="<?php echo esc_url( rsa_phone_url() ); ?>" class="rsa-header__topbar-link">
                            📞 <?php echo esc_html( $phone ); ?>
                        </a>
                    <?php endif; ?>
                    <?php if ( $email ) : ?>
                        <a href="mailto:<?php echo esc_attr( $email ); ?>" class="rsa-header__topbar-link">
                            ✉️ <?php echo esc_html( $email ); ?>
                        </a>
                    <?php endif; ?>
                </div>
                <div class="rsa-header__topbar-social">
                    <?php if ( $facebook ) : ?><a href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noopener" aria-label="Facebook" class="rsa-header__social-link">f</a><?php endif; ?>
                    <?php if ( $instagram ) : ?><a href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener" aria-label="Instagram" class="rsa-header__social-link">in</a><?php endif; ?>
                    <?php if ( $youtube ) : ?><a href="<?php echo esc_url( $youtube ); ?>" target="_blank" rel="noopener" aria-label="YouTube" class="rsa-header__social-link">▶</a><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Main Nav -->
    <nav class="rsa-nav navbar navbar-expand-lg" aria-label="<?php esc_attr_e( 'Main navigation', 'rudraksh-silver-art' ); ?>">
        <div class="container">

            <!-- Logo -->
            <a class="rsa-nav__brand navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?> – <?php esc_attr_e( 'Home', 'rudraksh-silver-art' ); ?>">
                <?php if ( ! empty( $mobile_logo['url'] ) ) : ?>
                    <img src="<?php echo esc_url( $mobile_logo['url'] ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="rsa-nav__logo rsa-nav__logo--mobile d-lg-none" width="120" height="50" loading="eager">
                <?php endif; ?>
                <?php if ( ! empty( $site_logo['url'] ) ) : ?>
                    <img src="<?php echo esc_url( $site_logo['url'] ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="rsa-nav__logo d-none d-lg-block" width="160" height="60" loading="eager">
                <?php else : ?>
                    <span class="rsa-nav__logo-text"><?php bloginfo( 'name' ); ?></span>
                <?php endif; ?>
            </a>

            <!-- Hamburger -->
            <button class="navbar-toggler rsa-nav__toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#rsaNavMenu"
                    aria-controls="rsaNavMenu" aria-expanded="false"
                    aria-label="<?php esc_attr_e( 'Toggle navigation', 'rudraksh-silver-art' ); ?>">
                <span class="rsa-nav__toggler-bar"></span>
                <span class="rsa-nav__toggler-bar"></span>
                <span class="rsa-nav__toggler-bar"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse rsa-nav__menu" id="rsaNavMenu">
                <?php
                wp_nav_menu( [
                    'theme_location'  => 'primary',
                    'menu_class'      => 'navbar-nav ms-auto rsa-nav__list',
                    'container'       => false,
                    'walker'          => new RSA_Walker_Nav_Menu(),
                    'fallback_cb'     => false,
                ] );
                ?>
                <div class="rsa-nav__cta ms-lg-3">
                    <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" target="_blank" rel="noopener" class="rsa-btn rsa-btn--primary rsa-btn--sm">
                        <?php esc_html_e( 'Get Enquiry', 'rudraksh-silver-art' ); ?>
                    </a>
                </div>
            </div>

        </div>
    </nav>
</header>
<!-- /Header -->

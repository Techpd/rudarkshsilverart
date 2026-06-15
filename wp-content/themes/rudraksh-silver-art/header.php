<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to content', 'rudraksh-silver-art' ); ?></a>

<?php
$sticky      = rsa_get( 'rsa_header_sticky', '1' ) ? ' rsa-header--sticky' : '';
$show_phone  = rsa_get( 'rsa_header_show_phone', '1' );
$show_wa     = rsa_get( 'rsa_header_show_wa', '1' );
$cta_text    = rsa_get( 'rsa_header_cta_text', 'Get Quote' );
$cta_url     = rsa_get( 'rsa_header_cta_url',  '#contact' );
$phone       = rsa_get( 'rsa_phone', '' );
$logo_id     = get_theme_mod( 'custom_logo' );
$logo_url    = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
?>

<header class="rsa-header<?php echo esc_attr( $sticky ); ?>" id="site-header" role="banner">
    <div class="container">
        <div class="rsa-header__inner">

            <!-- Logo -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="rsa-header__logo" aria-label="<?php bloginfo( 'name' ); ?> — Home">
                <?php if ( $logo_url ) : ?>
                    <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="180" height="60" loading="eager">
                <?php else : ?>
                    <span class="rsa-header__logo-text"><?php bloginfo( 'name' ); ?></span>
                <?php endif; ?>
            </a>

            <!-- Primary Navigation -->
            <nav class="rsa-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary', 'rudraksh-silver-art' ); ?>">
                <?php
                wp_nav_menu( [
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'rsa-nav__menu',
                    'depth'          => 2,
                    'fallback_cb'    => 'rsa_header_fallback_menu',
                ] );
                ?>
            </nav>

            <!-- Header Actions -->
            <div class="rsa-header__actions">
                <?php if ( $show_phone && $phone ) : ?>
                    <a href="<?php echo esc_url( rsa_phone_url() ); ?>" class="rsa-header__phone" aria-label="Call us">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 8.63a19.79 19.79 0 01-3.07-8.67A2 2 0 012 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 7.91a16 16 0 006.09 6.09l1.27-.83a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 15.5v1.42z"/></svg>
                        <span><?php echo esc_html( $phone ); ?></span>
                    </a>
                <?php endif; ?>

                <?php if ( $show_wa ) : ?>
                    <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" class="rsa-header__wa" target="_blank" rel="noopener" aria-label="WhatsApp">
                        <?php echo rsa_social_icon( 'whatsapp' ); ?>
                    </a>
                <?php endif; ?>

                <?php if ( $cta_text ) : ?>
                    <a href="<?php echo esc_url( rsa_page_url( $cta_url ?: '#contact' ) ); ?>" class="rsa-btn rsa-btn--primary rsa-btn--sm">
                        <?php echo esc_html( $cta_text ); ?>
                    </a>
                <?php endif; ?>

                <!-- Mobile Toggle -->
                <button class="rsa-nav__toggle" aria-label="<?php esc_attr_e( 'Open Menu', 'rudraksh-silver-art' ); ?>" aria-expanded="false" aria-controls="rsa-mobile-menu">
                    <span></span><span></span><span></span>
                </button>
            </div>

        </div><!-- /.rsa-header__inner -->
    </div>

    <!-- Mobile Menu -->
    <div class="rsa-mobile-menu" id="rsa-mobile-menu" aria-hidden="true">
        <div class="rsa-mobile-menu__inner">
            <?php
            wp_nav_menu( [
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'rsa-mobile-menu__list',
                'depth'          => 2,
                'fallback_cb'    => 'rsa_header_fallback_menu',
            ] );
            ?>
            <div class="rsa-mobile-menu__cta">
                <?php if ( $cta_text ) : ?>
                    <a href="<?php echo esc_url( rsa_page_url( $cta_url ?: '#contact' ) ); ?>" class="rsa-btn rsa-btn--primary rsa-btn--lg w-100 mb-3">
                        <?php echo esc_html( $cta_text ); ?>
                    </a>
                <?php endif; ?>
                <?php if ( $show_wa && rsa_get( 'rsa_whatsapp', '' ) ) : ?>
                    <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" class="rsa-btn rsa-btn--outline rsa-btn--lg rsa-btn--wa-link w-100" target="_blank" rel="noopener">
                        <?php echo rsa_social_icon( 'whatsapp' ); ?>
                        <?php esc_html_e( 'Chat on WhatsApp', 'rudraksh-silver-art' ); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<div id="main-content">
<?php

function rsa_header_fallback_menu(): void {
    echo '<ul class="rsa-nav__menu">';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/about/' ) ) . '">About</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/products/' ) ) . '">Products</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/collections/' ) ) . '">Collections</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/gallery/' ) ) . '">Gallery</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/#contact' ) ) . '">Contact</a></li>';
    echo '</ul>';
}

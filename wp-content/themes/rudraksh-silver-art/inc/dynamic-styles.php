<?php
/**
 * Dynamic CSS and fallback enqueue when Vite dist is not yet built.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_enqueue_scripts', 'rsa_fallback_styles', 5 );
function rsa_fallback_styles(): void {
    /* If Vite manifest exists, enqueue.php handles styles — skip */
    if ( file_exists( RSA_DIST_DIR . '/.vite/manifest.json' ) ) return;

    /* Fallback: inline critical CSS so the site is usable without build */
    wp_register_style( 'rsa-fallback', false );
    wp_enqueue_style(  'rsa-fallback' );
    wp_add_inline_style( 'rsa-fallback', rsa_critical_css_inline() );
}

function rsa_critical_css_inline(): string {
    return <<<CSS
:root{--rsa-primary:#C9A84C;--rsa-secondary:#1A1A2E;font-family:'Jost',system-ui,sans-serif}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:var(--rsa-font-body,'Jost'),system-ui,sans-serif;color:#2D2D2D;background:#fff;overflow-x:hidden}
img{max-width:100%;display:block}
a{color:#C9A84C;text-decoration:none}
.container{max-width:1280px;margin:0 auto;padding:0 20px}
.rsa-header{position:sticky;top:0;z-index:1010;background:#fff;box-shadow:0 2px 20px rgba(0,0,0,.08)}
.rsa-nav{min-height:80px;display:flex;align-items:center}
.navbar-brand{font-size:1.5rem;font-weight:700;color:#1A1A2E}
.rsa-footer{background:#1A1A2E;color:rgba(255,255,255,.8);padding:60px 0 20px}
.rsa-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:14px 32px;font-weight:600;text-decoration:none;cursor:pointer;border:2px solid transparent;border-radius:4px;transition:all .3s ease}
.rsa-btn--primary{background:linear-gradient(135deg,#8B6914,#C9A84C);color:#fff}
.rsa-btn--whatsapp{background:#25D366;color:#fff}
.rsa-wa-float{position:fixed;right:24px;bottom:90px;z-index:1000;width:58px;height:58px;background:#25D366;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center}
.rsa-hero-banner{display:flex;align-items:center;min-height:100vh;position:relative;overflow:hidden}
.rsa-hero__bg,.rsa-hero__overlay{position:absolute;inset:0}
.rsa-hero__img{width:100%;height:100%;object-fit:cover}
.rsa-hero__container{position:relative;z-index:2;padding:120px 0}
CSS;
}

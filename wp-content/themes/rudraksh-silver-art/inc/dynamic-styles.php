<?php
/**
 * Dynamic CSS and fallback enqueue when Vite dist is not yet built.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_enqueue_scripts', 'rsa_fallback_styles', 5 );
function rsa_fallback_styles(): void {
    /* If main CSS from Vite build exists, theme-assets.php handles styles */
    $manifest = rsa_vite_manifest();
    $css_file = $manifest['js/main.js']['css'][0] ?? '';
    if ( $css_file && file_exists( RSA_DIST_DIR . '/' . $css_file ) ) return;

    /* Fallback: inline critical CSS so the site is usable without build */
    wp_register_style( 'rsa-fallback', false );
    wp_enqueue_style(  'rsa-fallback' );
    wp_add_inline_style( 'rsa-fallback', rsa_critical_css_inline() );
}

function rsa_critical_css_inline(): string {
    return <<<CSS
:root{--rsa-primary:#d4a843;--rsa-secondary:#2b2118;--rsa-light:#fdfaf5;--rsa-dark:#5a4a38;--bg:#fdfaf5;--gold:#b8860b;--gold2:#d4a843;--rose:#c4788a;--dark:#2b2118;--mid:#5a4a38;--muted:#9a8870;font-family:'Nunito Sans',system-ui,sans-serif}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:var(--rsa-font-body,'Nunito Sans'),system-ui,sans-serif;font-weight:300;color:var(--mid);background:var(--bg);overflow-x:hidden}
img{max-width:100%;display:block}
a{color:inherit;text-decoration:none}
.container{max-width:1280px;margin:0 auto;padding:0 20px}
.rsa-header{position:sticky;top:0;z-index:1010;background:rgba(253,250,245,.96);backdrop-filter:blur(12px);border-bottom:1px solid rgba(184,134,11,.18);box-shadow:0 2px 20px rgba(90,60,20,.06)}
.rsa-header__inner{display:flex;align-items:center;justify-content:space-between;min-height:68px}
.rsa-footer{background:#2b2118;color:rgba(232,217,176,.7);padding:56px 0 0}
.rsa-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:14px 32px;font-weight:600;text-decoration:none;cursor:pointer;border:2px solid transparent;transition:all .3s ease}
.rsa-btn--primary{background:#2b2118;color:#e8d9b0}
.rsa-btn--whatsapp{background:#25D366;color:#fff}
.rsa-wa-float{position:fixed;right:24px;bottom:90px;z-index:1000;width:58px;height:58px;background:#25D366;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center}
.rsa-hero-banner{display:flex;align-items:center;min-height:100vh;position:relative;overflow:hidden}
.rsa-hero-banner--light{background:linear-gradient(135deg,#fdf6e8,#faf0f3,#f3ece0);color:#2b2118}
CSS;
}

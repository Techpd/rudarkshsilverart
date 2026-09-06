<?php
/**
 * Theme Customizer — all site settings editable from Appearance > Customize.
 * Replaces ACF options pages. Uses native WordPress Customizer API.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'customize_register', 'rsa_customizer_register' );
function rsa_customizer_register( WP_Customize_Manager $wp_customize ): void {

    /* ── Panels ──────────────────────────────────────────────────────── */
    $panels = [
        'rsa_homepage'  => [ 'title' => 'Homepage Sections',  'priority' => 30 ],
        'rsa_contact'   => [ 'title' => 'Contact & Social',   'priority' => 40 ],
        'rsa_branding'  => [ 'title' => 'Brand & Colors',     'priority' => 50 ],
        'rsa_header'    => [ 'title' => 'Header Settings',    'priority' => 60 ],
        'rsa_footer'    => [ 'title' => 'Footer Settings',    'priority' => 70 ],
        'rsa_scripts'   => [ 'title' => 'Analytics & Scripts','priority' => 80 ],
    ];
    foreach ( $panels as $id => $args ) {
        $wp_customize->add_panel( $id, $args );
    }

    /* ─────────────────────────────────────────────────────────────────
       HELPER: register text / textarea / image / color / url / toggle
    ───────────────────────────────────────────────────────────────── */
    $add = function(
        string $id,
        string $label,
        string $section,
        string $type  = 'text',
        mixed  $default = '',
        string $description = ''
    ) use ( $wp_customize ): void {
        $wp_customize->add_setting( $id, [
            'default'           => $default,
            'sanitize_callback' => match( $type ) {
                'url'      => 'esc_url_raw',
                'color'    => 'sanitize_hex_color',
                'textarea' => 'sanitize_textarea_field',
                'checkbox' => 'rsa_sanitize_checkbox',
                'html'     => 'wp_kses_post',
                'media'    => 'absint',
                default    => 'sanitize_text_field',
            },
            'transport' => 'refresh',
        ] );
        $control_args = [
            'label'       => $label,
            'section'     => $section,
            'type'        => match( $type ) {
                'textarea' => 'textarea',
                'checkbox' => 'checkbox',
                'color'    => 'text',
                'url'      => 'url',
                default    => 'text',
            },
            'description' => $description,
        ];
        if ( $type === 'color' ) {
            $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array_merge( $control_args, [ 'type' => 'color' ] ) ) );
        } elseif ( $type === 'image' ) {
            $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $id, $control_args ) );
        } elseif ( $type === 'media' ) {
            $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $id, array_merge( $control_args, [ 'mime_type' => 'image' ] ) ) );
        } else {
            $wp_customize->add_control( $id, $control_args );
        }
    };

    /* ── SECTION: Hero Banner ─────────────────────────────────────────── */
    $wp_customize->add_section( 'rsa_hero', [
        'title' => 'Hero Banner', 'panel' => 'rsa_homepage', 'priority' => 10,
    ] );
    $add( 'rsa_hero_badge',       'Badge Text',             'rsa_hero',  'text',     '' );
    $add( 'rsa_hero_heading',     'Heading (HTML allowed)', 'rsa_hero',  'html',     '' );
    $add( 'rsa_hero_subheading',  'Sub-heading',            'rsa_hero',  'textarea', '' );
    $add( 'rsa_hero_btn1_text',   'Primary Button Text',    'rsa_hero',  'text',     '' );
    $add( 'rsa_hero_btn1_url',    'Primary Button URL',     'rsa_hero',  'url',      '' );
    $add( 'rsa_hero_btn2_text',   'Secondary Button Text',  'rsa_hero',  'text',     '' );
    $add( 'rsa_hero_btn2_url',    'Secondary Button URL',   'rsa_hero',  'url',      '' );
    $add( 'rsa_hero_bg_image',    'Background Image',       'rsa_hero',  'image',    '' );
    $add( 'rsa_hero_overlay',     'Overlay Color',          'rsa_hero',  'color',    '#1a0f05' );
    $add( 'rsa_hero_show_wa',     'Show WhatsApp Button',   'rsa_hero',  'checkbox', '1' );
    // Hero swiper slides (5)
    $wp_customize->add_section( 'rsa_hero_slides', [
        'title' => 'Hero Slider Slides', 'panel' => 'rsa_homepage', 'priority' => 15,
    ] );
    $slide_defaults = rsa_get_default_hero_slides();
    foreach ( range( 1, 5 ) as $n ) {
        $def = $slide_defaults[ $n - 1 ] ?? [];
        $add( "rsa_hero_slide{$n}_eyebrow",     "Slide {$n} Eyebrow",     'rsa_hero_slides', 'text',     $def['eyebrow'] ?? '' );
        $add( "rsa_hero_slide{$n}_heading",      "Slide {$n} Heading",      'rsa_hero_slides', 'text',     $def['heading'] ?? '' );
        $add( "rsa_hero_slide{$n}_heading_em",   "Slide {$n} Emphasis",     'rsa_hero_slides', 'text',     $def['heading_em'] ?? '' );
        $add( "rsa_hero_slide{$n}_subheading",   "Slide {$n} Subheading",   'rsa_hero_slides', 'textarea', $def['subheading'] ?? '' );
        $add( "rsa_hero_slide{$n}_bg",           "Slide {$n} Background",   'rsa_hero_slides', 'media',    '' );
        $add( "rsa_hero_slide{$n}_product",      "Slide {$n} Product Image",'rsa_hero_slides', 'media',    '' );
        $add( "rsa_hero_slide{$n}_product_alt",  "Slide {$n} Product Alt",  'rsa_hero_slides', 'text',     $def['product_alt'] ?? '' );
    }
    // Stats — empty by default; only output when filled in Customizer
    foreach ( range(1,4) as $i ) {
        $add( "rsa_hero_stat{$i}_num",   "Stat {$i} Number", 'rsa_hero', 'text', '' );
        $add( "rsa_hero_stat{$i}_label", "Stat {$i} Label",  'rsa_hero', 'text', '' );
    }

    /* ── SECTION: Products Showcase ──────────────────────────────────── */
    $wp_customize->add_section( 'rsa_products_section', [
        'title' => 'Products Showcase', 'panel' => 'rsa_homepage', 'priority' => 25,
    ] );
    $add( 'rsa_products_title',    'Section Title',    'rsa_products_section', 'text',     '' );
    $add( 'rsa_products_subtitle', 'Section Subtitle', 'rsa_products_section', 'textarea', '' );
    $add( 'rsa_products_count',    'Products to Show', 'rsa_products_section', 'text',     '12' );

    /* ── SECTION: Testimonials & Collections headers ─────────────────── */
    $wp_customize->add_section( 'rsa_testimonials_section', [
        'title' => 'Testimonials', 'panel' => 'rsa_homepage', 'priority' => 55,
    ] );
    $add( 'rsa_testimonials_badge', 'Badge Text',    'rsa_testimonials_section', 'text', '' );
    $add( 'rsa_testimonials_title', 'Section Title', 'rsa_testimonials_section', 'text', '' );

    $wp_customize->add_section( 'rsa_collections_section', [
        'title' => 'Collections Showcase', 'panel' => 'rsa_homepage', 'priority' => 56,
    ] );
    $add( 'rsa_collections_badge',    'Badge Text',    'rsa_collections_section', 'text',     '' );
    $add( 'rsa_collections_title',    'Section Title', 'rsa_collections_section', 'text',     '' );
    $add( 'rsa_collections_subtitle', 'Section Subtitle', 'rsa_collections_section', 'textarea', '' );

    /* ── SECTION: Trust Bar ──────────────────────────────────────────── */
    $wp_customize->add_section( 'rsa_trust_bar', [
        'title' => 'Trust Bar (Marquee)', 'panel' => 'rsa_homepage', 'priority' => 12,
    ] );
    $trust_defaults = [
        '✦ Authentic Rudraksha', '✦ 925 Sterling Silver', '✦ Handcrafted in India', '✦ Certified Purity',
        '✦ Vedic Energised', '✦ Pan-India Shipping', '✦ Custom Orders', '✦ Secure Payments',
    ];
    foreach ( range( 1, 8 ) as $i ) {
        $add( "rsa_trust_item{$i}", "Trust Item {$i}", 'rsa_trust_bar', 'text', $trust_defaults[ $i - 1 ] ?? '' );
    }

    /* ── SECTION: FAQ & Inquiry headers ──────────────────────────────── */
    $wp_customize->add_section( 'rsa_faq_section', [
        'title' => 'FAQ Section', 'panel' => 'rsa_homepage', 'priority' => 65,
    ] );
    $add( 'rsa_faq_badge',    'Badge Text',    'rsa_faq_section', 'text', '' );
    $add( 'rsa_faq_title',    'Section Title', 'rsa_faq_section', 'text', '' );
    $add( 'rsa_inquiry_title',    'Inquiry Form Title',    'rsa_faq_section', 'text', '' );
    $add( 'rsa_inquiry_subtitle', 'Inquiry Form Subtitle', 'rsa_faq_section', 'textarea', '' );
    $add( 'rsa_inquiry_contact_title', 'Contact Card Title', 'rsa_faq_section', 'text', '' );
    $add( 'rsa_inquiry_wa_btn_text', 'WhatsApp Button Text (Inquiry)', 'rsa_faq_section', 'text', '' );
    $add( 'rsa_wa_strip_text', 'WhatsApp Strip Text', 'rsa_faq_section', 'textarea', '' );
    $add( 'rsa_wa_strip_btn_text', 'WhatsApp Strip Button Text', 'rsa_faq_section', 'text', '' );
    $add( 'rsa_cta_wa_btn_text', 'WhatsApp Button Text (CTA Banner)', 'rsa_cta', 'text', '' );

    /* ── SECTION: Inner Page Heroes ──────────────────────────────────── */
    $wp_customize->add_section( 'rsa_inner_pages', [
        'title' => 'Archive Page Heroes', 'panel' => 'rsa_homepage', 'priority' => 90,
    ] );
    $add( 'rsa_products_archive_badge',    'Products Archive Badge',    'rsa_inner_pages', 'text', '' );
    $add( 'rsa_products_archive_title',    'Products Archive Title',    'rsa_inner_pages', 'text', '' );
    $add( 'rsa_products_archive_subtitle', 'Products Archive Subtitle', 'rsa_inner_pages', 'textarea', '' );
    $add( 'rsa_collections_archive_badge',    'Collections Archive Badge',    'rsa_inner_pages', 'text', '' );
    $add( 'rsa_collections_archive_title',    'Collections Archive Title',    'rsa_inner_pages', 'text', '' );
    $add( 'rsa_collections_archive_subtitle', 'Collections Archive Subtitle', 'rsa_inner_pages', 'textarea', '' );
    $add( 'rsa_gallery_archive_badge',    'Gallery Archive Badge',    'rsa_inner_pages', 'text', '' );
    $add( 'rsa_gallery_archive_title',    'Gallery Archive Title',    'rsa_inner_pages', 'text', '' );
    $add( 'rsa_gallery_archive_subtitle', 'Gallery Archive Subtitle', 'rsa_inner_pages', 'textarea', '' );

    /* ── SECTION: About ──────────────────────────────────────────────── */
    $wp_customize->add_section( 'rsa_about', [
        'title' => 'About Section', 'panel' => 'rsa_homepage', 'priority' => 20,
    ] );
    $add( 'rsa_about_badge',       'Badge Text',        'rsa_about', 'text',     '' );
    $add( 'rsa_about_heading',     'Heading',           'rsa_about', 'text',     '' );
    $add( 'rsa_about_description', 'Description',       'rsa_about', 'textarea', '' );
    $add( 'rsa_about_image1',      'Main Image',        'rsa_about', 'image',    '' );
    $add( 'rsa_about_image2',      'Secondary Image',   'rsa_about', 'image',    '' );
    $add( 'rsa_about_years',       'Years Badge Number','rsa_about', 'text',     '38' );
    $add( 'rsa_about_years_label', 'Years Badge Label', 'rsa_about', 'text',     '' );
    $add( 'rsa_about_btn1_text',   'Button 1 Text',     'rsa_about', 'text',     '' );
    $add( 'rsa_about_btn1_url',    'Button 1 URL',      'rsa_about', 'url',      '' );
    $add( 'rsa_about_btn2_text',   'Button 2 Text',     'rsa_about', 'text',     '' );
    $add( 'rsa_about_btn2_url',    'Button 2 URL',      'rsa_about', 'url',      '' );
    foreach ( range(1,5) as $i ) {
        $defaults = [
            1 => 'BIS Hallmarked 925 Sterling Silver',
            2 => 'Master artisans with 20+ years experience',
            3 => 'Custom engravings & bespoke commissions',
            4 => 'Pan-India delivery with secure packaging',
            5 => 'Lifetime polishing guarantee',
        ];
        $add( "rsa_about_feature{$i}", "Feature {$i}", 'rsa_about', 'text', $defaults[$i] );
    }

    /* ── SECTION: Statistics ─────────────────────────────────────────── */
    $wp_customize->add_section( 'rsa_stats', [
        'title' => 'Statistics Counter', 'panel' => 'rsa_homepage', 'priority' => 30,
    ] );
    $add( 'rsa_stats_title', 'Section Title', 'rsa_stats', 'text', '' );
    $add( 'rsa_stats_bg_image', 'Background Image', 'rsa_stats', 'media', '' );
    $stat_defaults = [
        1 => ['10000', '+', 'Happy Customers'],
        2 => ['38',    '+', 'Years of Legacy'],
        3 => ['500',   '+', 'Unique Designs'],
        4 => ['50',    '+', 'Cities Served'],
    ];
    foreach ( range(1,4) as $i ) {
        $add( "rsa_stat{$i}_number", "Stat {$i} Number", 'rsa_stats', 'text', $stat_defaults[$i][0] );
        $add( "rsa_stat{$i}_suffix", "Stat {$i} Suffix", 'rsa_stats', 'text', $stat_defaults[$i][1] );
        $add( "rsa_stat{$i}_label",  "Stat {$i} Label",  'rsa_stats', 'text', $stat_defaults[$i][2] );
    }

    /* ── SECTION: Why Choose Us ──────────────────────────────────────── */
    $wp_customize->add_section( 'rsa_why', [
        'title' => 'Why Choose Us', 'panel' => 'rsa_homepage', 'priority' => 40,
    ] );
    $add( 'rsa_why_badge', 'Badge Text',    'rsa_why', 'text', '' );
    $add( 'rsa_why_title', 'Section Title', 'rsa_why', 'text', '' );
    $why_defaults = [
        1 => ['BIS Hallmarked Silver',     'Every piece certified with BIS 925 hallmark — guaranteeing purity you can trust.'],
        2 => ['Master Artisans',           'Over 50 skilled craftsmen with 20+ years of traditional silversmithing experience.'],
        3 => ['Custom Creations',          'Bespoke silver gifts and idols crafted to your exact specifications and vision.'],
        4 => ['Secure Nationwide Delivery','Premium tamper-proof packaging with insurance, delivered safely across India.'],
        5 => ['Lifetime Polishing',        'Complimentary lifetime polishing service to keep your silver gleaming forever.'],
        6 => ['Transparent Pricing',       'Honest weight-based pricing with no hidden charges. What you see is what you pay.'],
    ];
    foreach ( range(1,6) as $i ) {
        $add( "rsa_why{$i}_title", "Feature {$i} Title", 'rsa_why', 'text',     $why_defaults[$i][0] );
        $add( "rsa_why{$i}_desc",  "Feature {$i} Desc",  'rsa_why', 'textarea', $why_defaults[$i][1] );
    }

    /* ── SECTION: Process Timeline ───────────────────────────────────── */
    $wp_customize->add_section( 'rsa_process', [
        'title' => 'Process Timeline', 'panel' => 'rsa_homepage', 'priority' => 50,
    ] );
    $add( 'rsa_process_badge', 'Badge Text',    'rsa_process', 'text', '' );
    $add( 'rsa_process_title', 'Section Title', 'rsa_process', 'text', '' );
    $add( 'rsa_process_bg_image', 'Background Image', 'rsa_process', 'media', '' );
    $steps = [
        1 => ['Consultation',       'Share your vision with our design team. We understand your requirements, budget, and timeline.'],
        2 => ['Design & Approval',  'Our artisans sketch the design and share a preview for your approval before crafting begins.'],
        3 => ['Master Crafting',    'Skilled silversmiths hand-craft your piece using traditional techniques and 925 sterling silver.'],
        4 => ['Quality Hallmarking','Every piece is BIS hallmarked, polished, and quality-checked before delivery.'],
        5 => ['Secure Delivery',    'Your masterpiece is packed in premium gift packaging and delivered safely to your doorstep.'],
    ];
    foreach ( range(1,5) as $i ) {
        $add( "rsa_step{$i}_title", "Step {$i} Title", 'rsa_process', 'text',     $steps[$i][0] );
        $add( "rsa_step{$i}_desc",  "Step {$i} Desc",  'rsa_process', 'textarea', $steps[$i][1] );
    }

    /* ── SECTION: CTA Banner ─────────────────────────────────────────── */
    $wp_customize->add_section( 'rsa_cta', [
        'title' => 'CTA Banner', 'panel' => 'rsa_homepage', 'priority' => 60,
    ] );
    $add( 'rsa_cta_badge',     'Badge Text',   'rsa_cta', 'text',     '' );
    $add( 'rsa_cta_heading',   'Heading',      'rsa_cta', 'text',     '' );
    $add( 'rsa_cta_subheading','Sub-heading',  'rsa_cta', 'textarea', '' );
    $add( 'rsa_cta_btn1_text', 'Button 1 Text','rsa_cta', 'text',     '' );
    $add( 'rsa_cta_btn1_url',  'Button 1 URL', 'rsa_cta', 'url',      '' );
    $add( 'rsa_cta_btn2_text', 'Button 2 Text','rsa_cta', 'text',     '' );
    $add( 'rsa_cta_bg_image',  'Background Image', 'rsa_cta', 'image', '' );

    /* ── SECTION: Section Visibility ─────────────────────────────────── */
    $wp_customize->add_section( 'rsa_visibility', [
        'title' => 'Section Visibility', 'panel' => 'rsa_homepage', 'priority' => 100,
    ] );
    $sections = [
        'trust'    => 'Trust Bar',
        'about'    => 'About Section',
        'products' => 'Product Showcase',
        'stats'    => 'Statistics Counter',
        'why'      => 'Why Choose Us',
        'process'  => 'Process Timeline',
        'testimonials' => 'Testimonials',
        'collections'  => 'Collections Showcase',
        'cta'      => 'CTA Banner',
        'faq'      => 'FAQ Accordion',
        'inquiry'  => 'Inquiry Form',
        'wa_cta'   => 'WhatsApp CTA Strip',
    ];
    foreach ( $sections as $key => $label ) {
        $add( "rsa_show_{$key}", "Show {$label}", 'rsa_visibility', 'checkbox', '1' );
    }

    /* ── PANEL: Contact & Social ──────────────────────────────────────── */
    $wp_customize->add_section( 'rsa_contact_info', [
        'title' => 'Contact Information', 'panel' => 'rsa_contact', 'priority' => 10,
    ] );
    $add( 'rsa_phone',        'Phone Number',      'rsa_contact_info', 'text',     '' );
    $add( 'rsa_whatsapp',     'WhatsApp Number',   'rsa_contact_info', 'text',     '919457625911', 'Include country code, no spaces' );
    $add( 'rsa_email',        'Email Address',     'rsa_contact_info', 'text',     '' );
    $add( 'rsa_address',      'Address',           'rsa_contact_info', 'textarea', '' );
    $add( 'rsa_hours',        'Working Hours',     'rsa_contact_info', 'text',     '' );
    $add( 'rsa_map_embed',    'Google Maps Embed URL', 'rsa_contact_info', 'url',  '' );
    $add( 'rsa_wa_float_msg', 'WhatsApp Float Message', 'rsa_contact_info', 'text', '' );

    $wp_customize->add_section( 'rsa_gravity_forms', [
        'title' => 'Inquiry Form (Gravity Forms)', 'panel' => 'rsa_contact', 'priority' => 15,
    ] );

    require_once RSA_DIR . '/inc/gravity-forms/customizer-control.php';

    if ( function_exists( 'rsa_gf_ensure_inquiry_form' ) ) {
        rsa_gf_ensure_inquiry_form();
    }

    $default_form_id = function_exists( 'rsa_gf_resolve_inquiry_form_id' )
        ? rsa_gf_resolve_inquiry_form_id()
        : 0;

    $wp_customize->add_setting( 'rsa_gf_inquiry_form_id', [
        'default'           => $default_form_id,
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ] );

    $wp_customize->add_control( new RSA_Customize_Gravity_Form_Control( $wp_customize, 'rsa_gf_inquiry_form_id', [
        'label'       => __( 'Inquiry Form', 'rudraksh-silver-art' ),
        'section'     => 'rsa_gravity_forms',
        'description' => __( 'Auto-detected from active Gravity Forms. Choose a different form if needed.', 'rudraksh-silver-art' ),
    ] ) );

    $wp_customize->add_section( 'rsa_social_links', [
        'title' => 'Social Media Links', 'panel' => 'rsa_contact', 'priority' => 20,
    ] );
    foreach ( ['instagram','facebook','youtube','pinterest','twitter'] as $platform ) {
        $add( "rsa_{$platform}", ucfirst($platform) . ' URL', 'rsa_social_links', 'url', '' );
    }

    /* ── PANEL: Brand & Colors ────────────────────────────────────────── */
    $wp_customize->add_section( 'rsa_colors', [
        'title' => 'Brand Colors', 'panel' => 'rsa_branding', 'priority' => 10,
    ] );
    $add( 'rsa_color_primary', 'Primary Gold Color', 'rsa_colors', 'color', '#d4a843' );
    $add( 'rsa_color_dark',    'Dark Brown Color',   'rsa_colors', 'color', '#2b2118' );
    $add( 'rsa_color_ivory',   'Background Ivory',   'rsa_colors', 'color', '#fdfaf5' );

    $wp_customize->add_section( 'rsa_typography', [
        'title' => 'Typography', 'panel' => 'rsa_branding', 'priority' => 20,
    ] );
    $add( 'rsa_font_heading', 'Heading Font', 'rsa_typography', 'text', '' );
    $add( 'rsa_font_body',    'Body Font',    'rsa_typography', 'text', '' );

    /* ── PANEL: Header Settings ───────────────────────────────────────── */
    $wp_customize->add_section( 'rsa_header_opts', [
        'title' => 'Header Options', 'panel' => 'rsa_header', 'priority' => 10,
    ] );
    $add( 'rsa_header_sticky',      'Sticky Header',            'rsa_header_opts', 'checkbox', '1' );
    $add( 'rsa_header_show_phone',  'Show Phone in Header',     'rsa_header_opts', 'checkbox', '1' );
    $add( 'rsa_header_show_wa',     'Show WhatsApp in Header',  'rsa_header_opts', 'checkbox', '1' );
    $add( 'rsa_header_cta_text',    'Header CTA Button Text',   'rsa_header_opts', 'text',     '' );
    $add( 'rsa_header_cta_url',     'Header CTA Button URL',    'rsa_header_opts', 'url',      '' );

    /* ── PANEL: Footer Settings ───────────────────────────────────────── */
    $wp_customize->add_section( 'rsa_footer_opts', [
        'title' => 'Footer Options', 'panel' => 'rsa_footer', 'priority' => 10,
    ] );
    $add( 'rsa_footer_about',     'Footer About Text', 'rsa_footer_opts', 'textarea', '' );
    $add( 'rsa_footer_copyright', 'Copyright Text',    'rsa_footer_opts', 'text',     '' . date('Y') . ' Rudraksh Silver Art. All rights reserved.' );

    /* ── PANEL: Analytics & Scripts ──────────────────────────────────── */
    $wp_customize->add_section( 'rsa_analytics', [
        'title' => 'Analytics', 'panel' => 'rsa_scripts', 'priority' => 10,
    ] );
    $add( 'rsa_google_analytics', 'Google Analytics ID (G-XXXXXX)', 'rsa_analytics', 'text', '' );
    $add( 'rsa_gtm_id',           'Google Tag Manager ID (GTM-XXXXX)', 'rsa_analytics', 'text', '' );
    $add( 'rsa_meta_pixel',       'Meta Pixel ID', 'rsa_analytics', 'text', '' );
    $add( 'rsa_custom_css',       'Custom CSS',    'rsa_analytics', 'textarea', '' );
    $add( 'rsa_custom_js',        'Custom JS (footer)', 'rsa_analytics', 'textarea', '' );
}

/* Sanitize checkbox */
function rsa_sanitize_checkbox( $value ): string {
    return $value ? '1' : '';
}

/**
 * Get theme option — Customizer first, ACF fallback, then optional default.
 * An explicitly saved empty string is respected (no forced fallback text).
 */
function rsa_get( string $key, mixed $default = '' ): mixed {
	$mods = get_theme_mods();
	if ( is_array( $mods ) && array_key_exists( $key, $mods ) ) {
		return $mods[ $key ];
	}
	// ACF fallback (if plugin still active and field has a value)
	if ( function_exists( 'get_field' ) ) {
		$acf = get_field( $key, 'option' );
		if ( $acf !== null && $acf !== false && $acf !== '' ) {
			return $acf;
		}
	}
	return $default;
}

/** Backward-compatible alias used throughout the theme */
function rsa_option( string $key, mixed $fallback = '' ): mixed {
    return rsa_get( $key, $fallback );
}

/**
 * Output dynamic CSS from Customizer values.
 */
add_action( 'wp_head', 'rsa_output_dynamic_styles', 99 );
function rsa_output_dynamic_styles(): void {
    $gold  = sanitize_hex_color( rsa_get( 'rsa_color_primary', '#d4a843' ) );
    $dark  = sanitize_hex_color( rsa_get( 'rsa_color_dark',    '#2b2118' ) );
    $ivory = sanitize_hex_color( rsa_get( 'rsa_color_ivory',   '#fdfaf5' ) );
    $rose  = '#c4788a';
    $muted = '#9a8870';
    $custom_css = wp_strip_all_tags( rsa_get( 'rsa_custom_css', '' ) );
    ?>
    <style id="rsa-dynamic-styles">
        :root {
            --rsa-primary: <?php echo esc_attr( $gold ); ?>;
            --rsa-secondary: <?php echo esc_attr( $dark ); ?>;
            --rsa-accent: #b8860b;
            --rsa-light: <?php echo esc_attr( $ivory ); ?>;
            --rsa-dark: #5a4a38;
            --bg: <?php echo esc_attr( $ivory ); ?>;
            --bg2: #f9f4ec;
            --bg3: #f3ece0;
            --gold: #b8860b;
            --gold2: <?php echo esc_attr( $gold ); ?>;
            --gold3: #f0d080;
            --rose: <?php echo esc_attr( $rose ); ?>;
            --dark: <?php echo esc_attr( $dark ); ?>;
            --mid: #5a4a38;
            --muted: <?php echo esc_attr( $muted ); ?>;
        }
        <?php if ( $custom_css ) echo $custom_css; ?>
    </style>
    <?php
    // Analytics
    $ga  = esc_attr( rsa_get( 'rsa_google_analytics', '' ) );
    $gtm = esc_attr( rsa_get( 'rsa_gtm_id', '' ) );
    $pixel = esc_attr( rsa_get( 'rsa_meta_pixel', '' ) );
    if ( $ga ) {
        echo '<script async src="https://www.googletagmanager.com/gtag/js?id=' . $ga . '"></script>';
        echo '<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag("js",new Date());gtag("config","' . $ga . '");</script>' . "\n";
    }
    if ( $gtm ) {
        echo '<!-- GTM --><script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({"gtm.start":new Date().getTime(),event:"gtm.js"});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!="dataLayer"?"&l="+l:"";j.async=true;j.src="https://www.googletagmanager.com/gtm.js?id="+i+dl;f.parentNode.insertBefore(j,f);})(window,document,"script","dataLayer","' . $gtm . '");</script>' . "\n";
    }
    if ( $pixel ) {
        echo '<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version="2.0";n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,"script","https://connect.facebook.net/en_US/fbevents.js");fbq("init","' . $pixel . '");fbq("track","PageView");</script>' . "\n";
    }
}

add_action( 'wp_footer', 'rsa_output_footer_scripts', 100 );
function rsa_output_footer_scripts(): void {
    $js = rsa_get( 'rsa_custom_js', '' );
    if ( $js ) echo '<script id="rsa-custom-js">' . $js . '</script>' . "\n"; // phpcs:ignore
}

<?php
/**
 * Kirki Customizer extensions for Rudraksh Silver Art.
 *
 * @see https://github.com/themeum/kirki
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'rsa_kirki_register', 20 );
function rsa_kirki_register(): void {
	if ( ! class_exists( '\Kirki\Compatibility\Kirki' ) && ! class_exists( 'Kirki' ) ) {
		return;
	}

	\Kirki\Compatibility\Kirki::add_config(
		'rsa_theme',
		array(
			'capability'  => 'edit_theme_options',
			'option_type' => 'theme_mod',
		)
	);

	/* ── Panels / sections (Kirki) ───────────────────────────────────── */
	new \Kirki\Panel(
		'rsa_kirki_homepage',
		array(
			'priority'    => 28,
			'title'       => esc_html__( 'Homepage (Kirki)', 'rudraksh-silver-art' ),
			'description' => esc_html__( 'Advanced homepage controls powered by Kirki — repeaters, toggles, and richer fields.', 'rudraksh-silver-art' ),
		)
	);

	new \Kirki\Section(
		'rsa_kirki_hero',
		array(
			'title'    => esc_html__( 'Hero Slider (Repeater)', 'rudraksh-silver-art' ),
			'panel'    => 'rsa_kirki_homepage',
			'priority' => 10,
		)
	);

	new \Kirki\Section(
		'rsa_kirki_shop',
		array(
			'title'    => esc_html__( 'Ready to Shop Coverflow', 'rudraksh-silver-art' ),
			'panel'    => 'rsa_kirki_homepage',
			'priority' => 20,
		)
	);

	new \Kirki\Section(
		'rsa_kirki_gifting',
		array(
			'title'    => esc_html__( 'Gifting Someone?', 'rudraksh-silver-art' ),
			'panel'    => 'rsa_kirki_homepage',
			'priority' => 30,
		)
	);

	new \Kirki\Section(
		'rsa_kirki_trust',
		array(
			'title'    => esc_html__( 'Trust Features Strip', 'rudraksh-silver-art' ),
			'panel'    => 'rsa_kirki_homepage',
			'priority' => 40,
		)
	);

	new \Kirki\Section(
		'rsa_kirki_collections_strip',
		array(
			'title'    => esc_html__( 'Collections / Men Strip', 'rudraksh-silver-art' ),
			'panel'    => 'rsa_kirki_homepage',
			'priority' => 50,
		)
	);

	/* ── Hero slides repeater ────────────────────────────────────────── */
	$slide_defaults = array();

	new \Kirki\Field\Repeater(
		array(
			'settings'     => 'rsa_kirki_hero_slides',
			'label'        => esc_html__( 'Hero Slides', 'rudraksh-silver-art' ),
			'section'      => 'rsa_kirki_hero',
			'priority'     => 10,
			'row_label'    => array(
				'type'  => 'field',
				'value' => esc_html__( 'Slide', 'rudraksh-silver-art' ),
				'field' => 'heading',
			),
			'button_label' => esc_html__( 'Add Hero Slide', 'rudraksh-silver-art' ),
			'default'      => $slide_defaults,
			'fields'       => array(
				'eyebrow'    => array(
					'type'  => 'text',
					'label' => esc_html__( 'Eyebrow / Badge', 'rudraksh-silver-art' ),
				),
				'heading'    => array(
					'type'  => 'text',
					'label' => esc_html__( 'Heading line', 'rudraksh-silver-art' ),
				),
				'heading_em' => array(
					'type'  => 'text',
					'label' => esc_html__( 'Emphasis line (script style)', 'rudraksh-silver-art' ),
				),
				'subheading' => array(
					'type'  => 'textarea',
					'label' => esc_html__( 'Subheading', 'rudraksh-silver-art' ),
				),
				'bg_image'   => array(
					'type'  => 'image',
					'label' => esc_html__( 'Background image', 'rudraksh-silver-art' ),
				),
				'btn1_text'  => array(
					'type'        => 'text',
					'label'       => esc_html__( 'Primary button (optional override)', 'rudraksh-silver-art' ),
					'description' => esc_html__( 'Leave empty to use global Hero Banner buttons.', 'rudraksh-silver-art' ),
				),
				'btn1_url'   => array(
					'type'  => 'text',
					'label' => esc_html__( 'Primary button URL', 'rudraksh-silver-art' ),
				),
				'btn2_text'  => array(
					'type'  => 'text',
					'label' => esc_html__( 'Secondary link text', 'rudraksh-silver-art' ),
				),
				'btn2_url'   => array(
					'type'  => 'text',
					'label' => esc_html__( 'Secondary link URL', 'rudraksh-silver-art' ),
				),
			),
		)
	);

	new \Kirki\Field\Checkbox_Switch(
		array(
			'settings'    => 'rsa_kirki_hero_use_repeater',
			'label'       => esc_html__( 'Use Kirki repeater for hero slides', 'rudraksh-silver-art' ),
			'description' => esc_html__( 'When on, Appearance → Customize → Homepage (Kirki) → Hero Slider controls the homepage hero.', 'rudraksh-silver-art' ),
			'section'     => 'rsa_kirki_hero',
			'default'     => true,
		)
	);

	/* ── Shop coverflow ──────────────────────────────────────────────── */
	new \Kirki\Field\Text(
		array(
			'settings' => 'rsa_products_title',
			'label'    => esc_html__( 'Section title', 'rudraksh-silver-art' ),
			'section'  => 'rsa_kirki_shop',
			'default'  => '',
		)
	);
	new \Kirki\Field\Text(
		array(
			'settings' => 'rsa_products_subtitle',
			'label'    => esc_html__( 'Section subtitle', 'rudraksh-silver-art' ),
			'section'  => 'rsa_kirki_shop',
			'default'  => '',
		)
	);
	new \Kirki\Field\Radio_Buttonset(
		array(
			'settings' => 'rsa_shop_coverflow_source',
			'label'    => esc_html__( 'Coverflow source', 'rudraksh-silver-art' ),
			'section'  => 'rsa_kirki_shop',
			'default'  => 'categories',
			'choices'  => array(
				'categories' => esc_html__( 'Product categories', 'rudraksh-silver-art' ),
				'products'   => esc_html__( 'Products', 'rudraksh-silver-art' ),
			),
		)
	);

	/* ── Gifting cards repeater ──────────────────────────────────────── */
	new \Kirki\Field\Checkbox_Switch(
		array(
			'settings' => 'rsa_gifting_enable',
			'label'    => esc_html__( 'Show “Gifting Someone?” section', 'rudraksh-silver-art' ),
			'section'  => 'rsa_kirki_gifting',
			'default'  => true,
		)
	);
	new \Kirki\Field\Text(
		array(
			'settings' => 'rsa_gifting_title',
			'label'    => esc_html__( 'Section title', 'rudraksh-silver-art' ),
			'section'  => 'rsa_kirki_gifting',
			'default'  => '',
		)
	);
	new \Kirki\Field\Textarea(
		array(
			'settings'    => 'rsa_gifting_text',
			'label'       => esc_html__( 'Text below gift cards', 'rudraksh-silver-art' ),
			'description' => esc_html__( 'Shown under the image cards. Leave empty to hide.', 'rudraksh-silver-art' ),
			'section'     => 'rsa_kirki_gifting',
			'default'     => '',
		)
	);
	new \Kirki\Field\Repeater(
		array(
			'settings'     => 'rsa_gifting_cards',
			'label'        => esc_html__( 'Gift collection cards', 'rudraksh-silver-art' ),
			'section'      => 'rsa_kirki_gifting',
			'row_label'    => array(
				'type'  => 'field',
				'value' => esc_html__( 'Card', 'rudraksh-silver-art' ),
				'field' => 'title',
			),
			'button_label' => esc_html__( 'Add Card', 'rudraksh-silver-art' ),
			'default'      => array(),
			'fields'       => array(
				'title'     => array(
					'type'  => 'text',
					'label' => esc_html__( 'Title', 'rudraksh-silver-art' ),
				),
				'image'     => array(
					'type'  => 'image',
					'label' => esc_html__( 'Image', 'rudraksh-silver-art' ),
				),
				'link'      => array(
					'type'  => 'text',
					'label' => esc_html__( 'Link URL', 'rudraksh-silver-art' ),
				),
				'btn_label' => array(
					'type'  => 'text',
					'label' => esc_html__( 'Button label', 'rudraksh-silver-art' ),
				),
			),
		)
	);

	/* ── Trust features ──────────────────────────────────────────────── */
	new \Kirki\Field\Checkbox_Switch(
		array(
			'settings' => 'rsa_trust_features_enable',
			'label'    => esc_html__( 'Show trust features strip', 'rudraksh-silver-art' ),
			'section'  => 'rsa_kirki_trust',
			'default'  => true,
		)
	);
	new \Kirki\Field\Repeater(
		array(
			'settings'     => 'rsa_trust_features',
			'label'        => esc_html__( 'Trust features', 'rudraksh-silver-art' ),
			'section'      => 'rsa_kirki_trust',
			'row_label'    => array(
				'type'  => 'field',
				'value' => esc_html__( 'Feature', 'rudraksh-silver-art' ),
				'field' => 'title',
			),
			'button_label' => esc_html__( 'Add Feature', 'rudraksh-silver-art' ),
			'default'      => array(),
			'fields'       => array(
				'icon'  => array(
					'type'  => 'text',
					'label' => esc_html__( 'Icon / emoji', 'rudraksh-silver-art' ),
				),
				'title' => array(
					'type'  => 'text',
					'label' => esc_html__( 'Title', 'rudraksh-silver-art' ),
				),
				'text'  => array(
					'type'  => 'text',
					'label' => esc_html__( 'Supporting text', 'rudraksh-silver-art' ),
				),
			),
		)
	);

	/* ── Collections strip ───────────────────────────────────────────── */
	new \Kirki\Field\Checkbox_Switch(
		array(
			'settings' => 'rsa_collections_strip_enable',
			'label'    => esc_html__( 'Show collections strip', 'rudraksh-silver-art' ),
			'section'  => 'rsa_kirki_collections_strip',
			'default'  => true,
		)
	);
	new \Kirki\Field\Text(
		array(
			'settings' => 'rsa_collections_strip_title',
			'label'    => esc_html__( 'Strip title', 'rudraksh-silver-art' ),
			'section'  => 'rsa_kirki_collections_strip',
			'default'  => '',
		)
	);
	new \Kirki\Field\Textarea(
		array(
			'settings'    => 'rsa_collections_strip_text',
			'label'       => esc_html__( 'Text below collection cards', 'rudraksh-silver-art' ),
			'description' => esc_html__( 'Shown under the image row. Leave empty to hide.', 'rudraksh-silver-art' ),
			'section'     => 'rsa_kirki_collections_strip',
			'default'     => '',
		)
	);
	new \Kirki\Field\Repeater(
		array(
			'settings'     => 'rsa_collections_strip_items',
			'label'        => esc_html__( 'Strip items', 'rudraksh-silver-art' ),
			'section'      => 'rsa_kirki_collections_strip',
			'row_label'    => array(
				'type'  => 'field',
				'value' => esc_html__( 'Item', 'rudraksh-silver-art' ),
				'field' => 'label',
			),
			'button_label' => esc_html__( 'Add Item', 'rudraksh-silver-art' ),
			'default'      => array(),
			'fields'       => array(
				'label' => array(
					'type'  => 'text',
					'label' => esc_html__( 'Label', 'rudraksh-silver-art' ),
				),
				'link'  => array(
					'type'  => 'text',
					'label' => esc_html__( 'URL', 'rudraksh-silver-art' ),
				),
				'image' => array(
					'type'  => 'image',
					'label' => esc_html__( 'Image', 'rudraksh-silver-art' ),
				),
			),
		)
	);
}

/**
 * Admin notice if Kirki is missing.
 */
add_action( 'admin_notices', static function () {
	if ( ! current_user_can( 'install_plugins' ) ) {
		return;
	}
	if ( class_exists( '\Kirki\Compatibility\Kirki' ) || class_exists( 'Kirki' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>';
	echo esc_html__( 'Rudraksh Silver Art: Install and activate the Kirki plugin for advanced Customizer repeaters (Homepage → Homepage (Kirki)).', 'rudraksh-silver-art' );
	echo ' <a href="https://wordpress.org/plugins/kirki/" target="_blank" rel="noopener">Kirki</a>';
	echo '</p></div>';
} );

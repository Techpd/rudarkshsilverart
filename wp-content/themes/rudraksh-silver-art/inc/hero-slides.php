<?php
/**
 * Homepage hero slider — Customizer / Kirki helpers.
 * No marketing copy fallbacks: empty fields stay empty.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Empty slide scaffold (used only for Customizer control registration).
 *
 * @return array<int, array<string, string>>
 */
function rsa_get_default_hero_slides(): array {
	$blank = array(
		'eyebrow'     => '',
		'heading'     => '',
		'heading_em'  => '',
		'subheading'  => '',
		'bg_image'    => '',
		'product'     => '',
		'product_alt' => '',
		'btn1_text'   => '',
		'btn1_url'    => '',
		'btn2_text'   => '',
		'btn2_url'    => '',
	);

	return array( $blank, $blank, $blank, $blank, $blank );
}

/**
 * Normalize a Kirki image field (URL or attachment ID) to a URL.
 */
function rsa_kirki_image_url( $value ): string {
	if ( is_numeric( $value ) ) {
		$url = wp_get_attachment_image_url( (int) $value, 'full' );
		return $url ? $url : '';
	}
	if ( is_string( $value ) && $value !== '' ) {
		return esc_url_raw( $value );
	}
	if ( is_array( $value ) ) {
		if ( ! empty( $value['url'] ) ) {
			return esc_url_raw( $value['url'] );
		}
		if ( ! empty( $value['id'] ) ) {
			$url = wp_get_attachment_image_url( (int) $value['id'], 'full' );
			return $url ? $url : '';
		}
	}
	return '';
}

/**
 * Whether a slide has any visible content or media.
 */
function rsa_hero_slide_has_content( array $slide ): bool {
	foreach ( array( 'eyebrow', 'heading', 'heading_em', 'subheading', 'bg_image', 'product', 'btn1_text', 'btn2_text' ) as $key ) {
		if ( ! empty( $slide[ $key ] ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Hero slides for the homepage swiper.
 * Prefer Kirki repeater when enabled; otherwise legacy per-slide Customizer settings.
 * Empty fields are not replaced with marketing copy.
 *
 * @return array<int, array<string, string>>
 */
function rsa_get_hero_slides(): array {
	$use_kirki = (bool) get_theme_mod( 'rsa_kirki_hero_use_repeater', true );
	$kirki     = get_theme_mod( 'rsa_kirki_hero_slides', null );

	if ( $use_kirki && is_array( $kirki ) && ! empty( $kirki ) ) {
		$slides = array();
		foreach ( $kirki as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$slide = array(
				'eyebrow'     => trim( (string) ( $row['eyebrow'] ?? '' ) ),
				'heading'     => trim( (string) ( $row['heading'] ?? '' ) ),
				'heading_em'  => trim( (string) ( $row['heading_em'] ?? '' ) ),
				'subheading'  => trim( (string) ( $row['subheading'] ?? '' ) ),
				'bg_image'    => rsa_kirki_image_url( $row['bg_image'] ?? '' ),
				'product'     => '',
				'product_alt' => '',
				'btn1_text'   => trim( (string) ( $row['btn1_text'] ?? '' ) ),
				'btn1_url'    => trim( (string) ( $row['btn1_url'] ?? '' ) ),
				'btn2_text'   => trim( (string) ( $row['btn2_text'] ?? '' ) ),
				'btn2_url'    => trim( (string) ( $row['btn2_url'] ?? '' ) ),
			);
			if ( rsa_hero_slide_has_content( $slide ) ) {
				$slides[] = $slide;
			}
		}
		return apply_filters( 'rsa_hero_slides', $slides );
	}

	$slides = array();
	foreach ( range( 1, 5 ) as $n ) {
		$bg_custom   = rsa_get( "rsa_hero_slide{$n}_bg", '' );
		$prod_custom = rsa_get( "rsa_hero_slide{$n}_product", '' );
		$slide       = array(
			'eyebrow'     => trim( (string) rsa_get( "rsa_hero_slide{$n}_eyebrow", '' ) ),
			'heading'     => trim( (string) rsa_get( "rsa_hero_slide{$n}_heading", '' ) ),
			'heading_em'  => trim( (string) rsa_get( "rsa_hero_slide{$n}_heading_em", '' ) ),
			'subheading'  => trim( (string) rsa_get( "rsa_hero_slide{$n}_subheading", '' ) ),
			'bg_image'    => rsa_resolve_image_url( $bg_custom ) ?: '',
			'product'     => rsa_resolve_image_url( $prod_custom ) ?: '',
			'product_alt' => trim( (string) rsa_get( "rsa_hero_slide{$n}_product_alt", '' ) ),
			'btn1_text'   => '',
			'btn1_url'    => '',
			'btn2_text'   => '',
			'btn2_url'    => '',
		);
		if ( rsa_hero_slide_has_content( $slide ) ) {
			$slides[] = $slide;
		}
	}

	return apply_filters( 'rsa_hero_slides', $slides );
}

<?php
/**
 * Customizer: contact data & social links.
 *
 * @package psl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function psl_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'psl_contact', array(
		'title'    => __( 'Dane kontaktowe i social media', 'psl' ),
		'priority' => 30,
	) );

	$fields = array(
		'psl_email'     => array( 'E-mail kontaktowy (nagłówek, stopka, formularz)', 'sanitize_email' ),
		'psl_phone'     => array( 'Telefon', 'sanitize_text_field' ),
		'psl_facebook'  => array( 'Facebook – adres URL', 'esc_url_raw' ),
		'psl_instagram' => array( 'Instagram – adres URL', 'esc_url_raw' ),
		'psl_tiktok'    => array( 'TikTok – adres URL', 'esc_url_raw' ),
		'psl_youtube'   => array( 'YouTube – adres URL', 'esc_url_raw' ),
	);
	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting( $id, array( 'default' => '', 'sanitize_callback' => $f[1] ) );
		$wp_customize->add_control( $id, array( 'label' => $f[0], 'section' => 'psl_contact', 'type' => 'text' ) );
	}
}
add_action( 'customize_register', 'psl_customize_register' );

function psl_opt( $key ) {
	return trim( (string) get_theme_mod( 'psl_' . $key, '' ) );
}

/**
 * Social links markup. Links without a URL point to "#" so the layout matches the design
 * until real profiles are added in the Customizer.
 */
function psl_social_links( $networks = array( 'facebook', 'instagram', 'tiktok' ) ) {
	$labels = array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'youtube' => 'YouTube' );
	$out    = '';
	foreach ( $networks as $n ) {
		$url = psl_opt( $n );
		if ( ! $url ) {
			continue;
		}
		$out .= '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $labels[ $n ] ) . '">' . psl_icon( $n ) . '</a>';
	}
	return $out;
}

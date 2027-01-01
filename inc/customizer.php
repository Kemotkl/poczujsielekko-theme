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
		'psl_address'   => array( 'Adres do korespondencji (regulamin, polityka prywatności, stopka)', 'sanitize_text_field' ),
		'psl_nip'       => array( 'NIP (jeśli jest działalność gospodarcza)', 'sanitize_text_field' ),
		'psl_facebook'  => array( 'Facebook – adres URL', 'esc_url_raw' ),
		'psl_instagram' => array( 'Instagram – adres URL', 'esc_url_raw' ),
		'psl_tiktok'    => array( 'TikTok – adres URL', 'esc_url_raw' ),
		'psl_youtube'   => array( 'YouTube – adres URL', 'esc_url_raw' ),
	);
	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting( $id, array( 'default' => '', 'sanitize_callback' => $f[1] ) );
		$wp_customize->add_control( $id, array( 'label' => $f[0], 'section' => 'psl_contact', 'type' => 'text' ) );
	}
	// Strona główna – pasek z liczbami (domyślnie wyłączony).
	$wp_customize->add_section( 'psl_stats', array(
		'title'       => __( 'Strona główna – pasek z liczbami', 'psl' ),
		'description' => __( 'Pasek pod sekcją „O mnie”. Wpisuj tylko prawdziwe, możliwe do udokumentowania dane. Puste pole liczby ukrywa daną pozycję.', 'psl' ),
		'priority'    => 31,
	) );
	$wp_customize->add_setting( 'psl_stats_on', array( 'default' => false, 'sanitize_callback' => 'wp_validate_boolean' ) );
	$wp_customize->add_control( 'psl_stats_on', array( 'label' => __( 'Pokaż pasek z liczbami', 'psl' ), 'section' => 'psl_stats', 'type' => 'checkbox' ) );
	foreach ( psl_stats_defaults() as $i => $d ) {
		$wp_customize->add_setting( 'psl_stat' . $i . '_value', array( 'default' => $d[0], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( 'psl_stat' . $i . '_value', array( 'label' => sprintf( __( 'Pozycja %d – liczba', 'psl' ), $i ), 'section' => 'psl_stats', 'type' => 'text' ) );
		$wp_customize->add_setting( 'psl_stat' . $i . '_label', array( 'default' => $d[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( 'psl_stat' . $i . '_label', array( 'label' => sprintf( __( 'Pozycja %d – opis', 'psl' ), $i ), 'section' => 'psl_stats', 'type' => 'text' ) );
	}
	// O mnie – sekcja „Moja przemiana”.
	$wp_customize->add_section( 'psl_story', array(
		'title'       => __( 'O mnie – Moja przemiana', 'psl' ),
		'description' => __( 'Tekst i zdjęcia „przed” i „po” w sekcji „Moja przemiana” na stronie O mnie. Dopóki nie ma obu zdjęć, pokazują się zdjęcia zastępcze bez podpisów.', 'psl' ),
		'priority'    => 32,
	) );
	$wp_customize->add_setting( 'psl_story_title', array( 'default' => psl_story_defaults()['title'], 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'psl_story_title', array( 'label' => __( 'Mały napis nad nagłówkiem', 'psl' ), 'section' => 'psl_story', 'type' => 'text' ) );
	$wp_customize->add_setting( 'psl_story_text', array( 'default' => psl_story_defaults()['text'], 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'psl_story_text', array( 'label' => __( 'Tekst obok zdjęcia „przed” (nowa linia = nowy akapit)', 'psl' ), 'section' => 'psl_story', 'type' => 'textarea' ) );
	$wp_customize->add_setting( 'psl_story_text2', array( 'default' => '', 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'psl_story_text2', array( 'label' => __( 'Tekst obok zdjęcia „po”', 'psl' ), 'description' => __( 'Puste pole = tekst powyżej dzieli się na pół.', 'psl' ), 'section' => 'psl_story', 'type' => 'textarea' ) );
	foreach ( array( 'before' => 'Zdjęcie „przed”', 'after' => 'Zdjęcie „po”' ) as $k => $label ) {
		$wp_customize->add_setting( 'psl_story_' . $k, array( 'default' => '', 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'psl_story_' . $k, array( 'label' => $label, 'section' => 'psl_story', 'mime_type' => 'image' ) ) );
	}
}
add_action( 'customize_register', 'psl_customize_register' );

/**
 * Domyślna treść sekcji „Moja przemiana”.
 */
function psl_story_defaults() {
	return array(
		'title' => 'Moja przemiana',
		'text'  => "Wiem, jak trudno jest zacząć – sama przeszłam tę drogę. Były diety cud, zmęczenie i poczucie, że nic nie działa.\nDopiero spokojna zmiana nawyków, bez głodówek i wyrzeczeń, dała mi lekkość i energię, które mam do dziś. Dlatego dziś pomagam innym przejść tę drogę łagodniej i szybciej.",
	);
}

/**
 * Domyślne pozycje paska z liczbami: [liczba, opis, gwiazdki, ikonki Google/Instagram/Facebook].
 */
function psl_stats_defaults() {
	return array(
		1 => array( '4,9/5', 'średnia ocena z 12 opinii podopiecznych', true, true ),
		2 => array( '7', 'osób osiągnęło wymarzoną sylwetkę', false ),
		3 => array( '600', 'przepisów w jadłospisach', false ),
	);
}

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

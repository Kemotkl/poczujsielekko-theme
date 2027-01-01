<?php
/**
 * Poczuj się lekko – funkcje motywu.
 *
 * @package psl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PSL_VERSION', '2.6.3' );
define( 'PSL_DIR', get_template_directory() );
define( 'PSL_URI', get_template_directory_uri() );

require PSL_DIR . '/inc/icons.php';
require PSL_DIR . '/inc/customizer.php';
require PSL_DIR . '/inc/contact-form.php';
require PSL_DIR . '/inc/woocommerce.php';
require PSL_DIR . '/inc/setup-content.php';
require PSL_DIR . '/inc/content-types.php';
require PSL_DIR . '/inc/site-texts.php';
require PSL_DIR . '/inc/admin-simple.php';
require PSL_DIR . '/inc/audit-fixes.php';
require PSL_DIR . '/inc/feedback-2026-12.php';
require PSL_DIR . '/inc/meta-front.php';

/**
 * Theme supports & menus.
 */
function psl_setup() {
	load_theme_textdomain( 'psl', PSL_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-logo', array( 'height' => 200, 'width' => 240, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 500,
		'single_image_width'    => 700,
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	add_image_size( 'psl-card', 640, 640, true );

	register_nav_menus( array(
		'primary'      => __( 'Menu główne', 'psl' ),
		'footer_menu'  => __( 'Stopka – Menu', 'psl' ),
		'footer_info'  => __( 'Stopka – Informacje', 'psl' ),
		'footer_blog'  => __( 'Stopka – Blog', 'psl' ),
	) );
}
add_action( 'after_setup_theme', 'psl_setup' );

/**
 * Assets.
 */
function psl_assets() {
	$ver = PSL_VERSION . '.' . filemtime( PSL_DIR . '/style.css' );
	wp_enqueue_style( 'psl-style', get_stylesheet_uri(), array(), $ver );
	wp_enqueue_script( 'psl-main', PSL_URI . '/assets/js/main.js', array(), PSL_VERSION . '.' . filemtime( PSL_DIR . '/assets/js/main.js' ), true );

	// Preload heading font.
	add_action( 'wp_head', function () {
		echo '<link rel="preload" href="' . esc_url( PSL_URI . '/assets/fonts/dm-serif-display-latin-normal.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}, 1 );
}
add_action( 'wp_enqueue_scripts', 'psl_assets' );

/**
 * URL of a bundled image.
 */
function psl_img( $file ) {
	return esc_url( PSL_URI . '/assets/img/' . $file );
}

/**
 * Permalink by page slug (with fallback to home).
 */
function psl_page_url( $slug, $fallback = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return $fallback ? $fallback : home_url( '/' . $slug . '/' );
}

/**
 * Shop URL (WooCommerce shop page or fallback).
 */
function psl_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}
	return home_url( '/sklep/' );
}

/**
 * Fallback for primary menu before a menu is assigned.
 */
function psl_primary_fallback() {
	$items = array(
		home_url( '/' )              => 'Strona Główna',
		psl_page_url( 'wspolpraca' ) => 'Współpraca',
		psl_page_url( 'metamorfozy' ) => 'Metamorfozy',
		psl_page_url( 'o-mnie' )     => 'O Mnie',
		psl_page_url( 'blog' )       => 'Blog',
		psl_shop_url()               => 'Sklep',
		psl_page_url( 'kontakt' )    => 'Kontakt',
	);
	echo '<ul id="primary-menu" class="menu">';
	foreach ( $items as $url => $label ) {
		echo '<li class="menu-item"><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Body classes.
 */
function psl_body_class( $classes ) {
	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		$classes[] = 'psl-woo';
	}
	return $classes;
}
add_filter( 'body_class', 'psl_body_class' );

/**
 * Excerpt tweaks.
 */
add_filter( 'excerpt_length', function () {
	return 14;
} );
add_filter( 'excerpt_more', function () {
	return '…';
} );

/**
 * Category + date meta for cards.
 */
function psl_post_meta() {
	$cats = get_the_category_list( ', ' );
	echo '<div class="post-meta">';
	if ( $cats ) {
		echo '<span>' . psl_icon( 'edit' ) . wp_kses_post( wp_strip_all_tags( $cats ) ) . '</span>';
	}
	echo '<span>' . psl_icon( 'calendar' ) . esc_html( get_the_date( 'j F, Y' ) ) . '</span>';
	echo '</div>';
}

/**
 * Remove emoji scripts (performance).
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/**
 * Data: metamorphoses (used on several pages).
 */
function psl_default_metamorphoses() {
	return array(
		array(
			'name'   => 'Angelika',
			'handle' => '@AniaJanecka',
			'tag'    => '#2months',
			'kg'     => '-15kg',
			'before' => 'meta-1-before.webp',
			'after'  => 'meta-1-after.webp',
			'time'   => '5 miesięcy',
			'effect' => 'Redukcja masy ciała po ciąży',
		),
		array(
			'name'   => 'Adrianna',
			'handle' => '@Weronika02pl',
			'tag'    => '#Lost10KGoals',
			'kg'     => '-10kg',
			'before' => 'meta-2-before.webp',
			'after'  => 'meta-2-after.webp',
			'time'   => '3 miesiące',
			'effect' => 'Zmniejszenie obwodów brzucha',
		),
		array(
			'name'   => 'Natalia',
			'handle' => '@MajaWaw12',
			'tag'    => '#AnewDayAnewMe',
			'kg'     => '-16kg',
			'before' => 'meta-3-before.webp',
			'after'  => 'meta-3-after.webp',
			'time'   => '8 miesięcy',
			'effect' => 'Ubrania kilka rozmiarów mniejsze',
		),
	);
}

/**
 * Data: testimonials.
 */
function psl_default_testimonials() {
	return array(
		array( 'Przez lata zmagałam się z wagą, ale spersonalizowany plan posiłków od Poczuj się lekko zmienił wszystko. Schudłam 9 kilogramów i czuję się bardziej energiczna niż kiedykolwiek. Gorąco polecam!', 'Anna, Menedżer marketingu, 35' ),
		array( 'Dostarczone materiały edukacyjne są niesamowite. E-booki są łatwe do zrozumienia i pełne praktycznych wskazówek. Dowiedziałam się tak wiele o zdrowym odżywianiu i zaczęłam podejmować lepsze decyzje.', 'Angelika, Policjantka, 29' ),
		array( 'Jako osoba zmagająca się z insulinoopornością odkryłam, że dostosowane plany posiłków są przełomem. Wsparcie Oli było nieocenione w mojej drodze do lepszego zdrowia.', 'Katarzyna, Nauczycielka, 42' ),
	);
}

/**
 * Data: FAQ defaults.
 */
function psl_default_faq() {
	return array(
		'Brakuje Ci czasu na przygotowanie skomplikowanych posiłków?' => 'W jadłospisie umieszczam szybkie i proste posiłki – większość przygotujesz w 15–20 minut, a wiele z nich nawet na kilka dni do przodu. Dostajesz też listę zakupów, więc nie tracisz czasu w sklepie.',
		'Masz ciągłą ochotę na słodycze?'                              => 'Ciągła ochota na słodkie to bardzo często efekt wahań poziomu glukozy i nieregularnych posiłków. Ułożymy jadłospis, który ustabilizuje cukier we krwi – a słodkie przekąski w zdrowszej wersji też się w nim znajdą.',
		'Czy masz trudności z redukcją masy ciała?'                    => 'Pracujemy na indywidualnie dobranym deficycie kalorycznym, bez głodówek i cudownych diet. Regularnie analizuję Twoje raporty i na bieżąco modyfikuję plan, żeby efekty były trwałe.',
		'A może czujesz się ciągle zmęczona i ociężała?'               => 'Zmęczenie i uczucie ciężkości często wynikają ze sposobu odżywiania, insulinooporności lub niedoborów. Przeanalizuję Twoje wyniki badań i nawyki, a zalecenia żywieniowe pomogą Ci odzyskać energię.',
	);
}

/**
 * Lists editable in the admin (after the one-time import); defaults before that.
 */
function psl_lists_ready() {
	return (bool) get_option( 'psl_lists_seeded_v1' );
}

function psl_metamorphoses() {
	if ( ! psl_lists_ready() ) {
		return array_map( function ( $m ) {
			return array(
				'name'       => $m['name'],
				'id'         => 0,
				'gen'        => '',
				'anchor'     => 'historia-' . sanitize_title( $m['name'] ),
				'effect'     => $m['effect'],
				'time'       => $m['time'],
				'time_on'    => true,
				'kg'         => $m['kg'],
				'cm'         => '',
				'ongoing'    => false,
				'story1'     => '',
				'story2'     => '',
				'before_url' => psl_img( $m['before'] ),
				'after_url'  => psl_img( $m['after'] ),
			);
		}, psl_default_metamorphoses() );
	}
	$out = array();
	foreach ( psl_items( 'psl_meta' ) as $p ) {
		$b = (int) get_post_meta( $p->ID, '_psl_before', true );
		$a = (int) get_post_meta( $p->ID, '_psl_after', true );
		if ( ! $b || ! $a ) {
			continue;
		}
		$out[] = array(
			'name'       => get_the_title( $p ),
			'id'         => $p->ID,
			'gen'        => trim( (string) get_post_meta( $p->ID, '_psl_gen', true ) ),
			'anchor'     => 'historia-' . $p->ID,
			'effect'     => (string) get_post_meta( $p->ID, '_psl_effect', true ),
			'time_on'    => '0' !== get_post_meta( $p->ID, '_psl_time_on', true ),
			'cm'         => (string) get_post_meta( $p->ID, '_psl_cm', true ),
			'ongoing'    => '1' === get_post_meta( $p->ID, '_psl_ongoing', true ),
			'story1'     => trim( (string) get_post_meta( $p->ID, '_psl_story1', true ) ),
			'story2'     => trim( (string) get_post_meta( $p->ID, '_psl_story2', true ) ),
			'time'       => (string) get_post_meta( $p->ID, '_psl_time', true ),
			'kg'         => (string) get_post_meta( $p->ID, '_psl_kg', true ),
			'before_url' => wp_get_attachment_image_url( $b, 'medium_large' ),
			'after_url'  => wp_get_attachment_image_url( $a, 'medium_large' ),
		);
	}
	return $out;
}

function psl_testimonials() {
	if ( ! psl_lists_ready() ) {
		return psl_default_testimonials();
	}
	$out = array();
	foreach ( psl_items( 'psl_opinion' ) as $p ) {
		$out[] = array( trim( wp_strip_all_tags( $p->post_content ) ), get_the_title( $p ) );
	}
	return $out;
}

function psl_faq_items() {
	if ( ! psl_lists_ready() ) {
		return array_map( null, array_keys( psl_default_faq() ), array_values( psl_default_faq() ) );
	}
	$out = array();
	foreach ( psl_items( 'psl_faq' ) as $p ) {
		$out[] = array( get_the_title( $p ), $p->post_content );
	}
	return $out;
}

/**
 * Meta description + Open Graph (no SEO plugin installed).
 */
function psl_meta_description() {
	$desc = '';
	if ( is_front_page() ) {
		$desc = 'Dietetyk Aleksandra Łapanowska – indywidualne jadłospisy, pomoc w insulinooporności, Hashimoto i PCOS, e-booki i gotowe diety. Bez głodówek i diet cud.';
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$p    = wc_get_product( get_queried_object_id() );
		$desc = $p ? $p->get_short_description() : '';
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$desc = 'E-booki i gotowe jadłospisy dietetyczki Aleksandry Łapanowskiej – pliki od razu po opłaceniu zamówienia.';
	} elseif ( ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) || is_category() || is_tag() ) {
		$desc = term_description();
		if ( '' === trim( wp_strip_all_tags( (string) $desc ) ) ) {
			$desc = psl_term_meta_description();
		}
	} elseif ( is_singular() ) {
		$map  = array(
			'wspolpraca' => 'Współpraca z dietetykiem online: pakiety na 1, 3 lub 6 miesięcy albo jednorazowa konsultacja wyników badań i dobór suplementacji.',
			'o-mnie'     => 'Poznaj Aleksandrę Łapanowską – dietetyczkę, która pomaga zmienić nawyki bez głodówek i diet cud.',
			'metamorfozy' => 'Metamorfozy podopiecznych dietetyczki Aleksandry Łapanowskiej: prawdziwe historie, droga do zmiany i efekty współpracy.',
			'kontakt'    => 'Masz pytania o współpracę lub e-booki? Napisz – chętnie pomogę.',
			'blog'       => 'Blog dietetyczny: proste przepisy, praktyczne porady i inspiracje do zdrowego życia.',
			'polityka-prywatnosci' => 'Polityka prywatności Poczuj się lekko: kto przetwarza Twoje dane, w jakim celu, jak długo i jakie masz prawa.',
			'regulamin'  => 'Regulamin sklepu Poczuj się lekko: zamówienia e-booków i współpracy dietetycznej online, płatności, odstąpienie od umowy i reklamacje.',
		);
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$desc = isset( $map[ $slug ] ) ? $map[ $slug ] : get_the_excerpt( get_queried_object_id() );
	} elseif ( is_home() ) {
		$desc = 'Blog dietetyczny: proste przepisy, praktyczne porady i inspiracje do zdrowego życia.';
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $desc ) ) );
	if ( '' === $desc ) {
		$desc = get_bloginfo( 'description' );
	}
	return mb_strlen( $desc ) > 160 ? rtrim( mb_substr( $desc, 0, 157 ) ) . '…' : $desc;
}
add_action( 'wp_head', function () {
	if ( is_404() || is_search() ) {
		return;
	}
	$desc  = psl_meta_description();
	$thumb = has_post_thumbnail( get_queried_object_id() ) && is_singular();
	$img   = $thumb ? get_the_post_thumbnail_url( get_queried_object_id(), 'large' ) : psl_img( 'og-default-2.jpg' );
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink( get_queried_object_id() ) : home_url( add_query_arg( array() ) );
	echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:type" content="' . ( is_singular( array( 'post', 'product' ) ) ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:locale" content="pl_PL">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n";
	if ( ! $thumb ) {
		echo '<meta property="og:image:width" content="1200">' . "\n" . '<meta property="og:image:height" content="630">' . "\n";
		echo '<meta property="og:image:alt" content="Aleksandra Łapanowska – dietetyk, Poczuj się lekko">' . "\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}, 1 );

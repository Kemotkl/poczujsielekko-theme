<?php
/**
 * Poprawki po audycie (2026-12-19): bezpieczeństwo, prywatność, SEO, ceny, kasa.
 *
 * @package psl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------------------------------------------------------------
 * Bezpieczeństwo: nagłówki HTTP.
 * ------------------------------------------------------------- */
function psl_security_headers() {
	if ( headers_sent() ) {
		return;
	}
	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000' );
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(self), interest-cohort=()' );
	header( "Content-Security-Policy: upgrade-insecure-requests; frame-ancestors 'self'; base-uri 'self'; object-src 'none'" );
}
add_action( 'send_headers', 'psl_security_headers' );
add_action( 'login_init', 'psl_security_headers' );
add_action( 'admin_init', 'psl_security_headers' );

/* ---------------------------------------------------------------
 * Bezpieczeństwo: bez numerów wersji w kodzie strony.
 * ------------------------------------------------------------- */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/* ---------------------------------------------------------------
 * Bezpieczeństwo: nie zdradzamy loginów kont.
 * ------------------------------------------------------------- */
// Archiwa autorów (/?author=1, /author/…) prowadzą na stronę główną.
add_action( 'template_redirect', function () {
	if ( is_author() || ( isset( $_GET['author'] ) && ! is_admin() ) ) { // phpcs:ignore
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 1 );
// Link do autora nigdzie nie wskazuje na archiwum.
add_filter( 'author_link', function () {
	return home_url( '/' );
} );
// Lista i profile użytkowników w REST API tylko dla zalogowanych.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
} );
// oEmbed bez nazwy konta.
add_filter( 'oembed_response_data', function ( $data ) {
	$data['author_name'] = get_bloginfo( 'name' );
	$data['author_url']  = home_url( '/' );
	return $data;
} );
// Komunikat logowania nie mówi, czy login istnieje.
add_filter( 'login_errors', function () {
	return 'Nieprawidłowy login lub hasło.';
} );

/* ---------------------------------------------------------------
 * SEO: mapa strony bez użytkowników i stron koszyka/konta.
 * ------------------------------------------------------------- */
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $post_type ) {
	if ( 'page' === $post_type && function_exists( 'wc_get_page_id' ) ) {
		$exclude = array_filter( array( wc_get_page_id( 'cart' ), wc_get_page_id( 'checkout' ), wc_get_page_id( 'myaccount' ) ), function ( $id ) {
			return $id > 0;
		} );
		$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array(), $exclude );
	}
	return $args;
}, 10, 2 );

/* ---------------------------------------------------------------
 * SEO: tytuł strony głównej, canonical dla archiwów, dane strukturalne.
 * ------------------------------------------------------------- */
add_filter( 'pre_get_document_title', function ( $title ) {
	if ( is_front_page() ) {
		return 'Dietetyk online Aleksandra Łapanowska – Poczuj się lekko';
	}
	return $title;
} );

add_action( 'wp_head', function () {
	if ( is_paged() ) {
		return;
	}
	$url = '';
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		$url = wc_get_page_permalink( 'shop' );
	} elseif ( is_home() && ! is_front_page() ) {
		$url = get_permalink( (int) get_option( 'page_for_posts' ) );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		$url  = $term ? get_term_link( $term ) : '';
	}
	if ( $url && ! is_wp_error( $url ) ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}
}, 2 );

/**
 * Opisy meta dla kategorii (gdy kategoria nie ma własnego opisu).
 */
function psl_term_meta_description() {
	$map  = array(
		'ebooki-dietetyczne' => 'E-booki dietetyczne Aleksandry Łapanowskiej: poradniki o insulinooporności i komponowaniu posiłków, w formie PDF do pobrania.',
		'gotowe-diety'       => 'Gotowe jadłospisy w formie e-booka PDF: dieta na start, letnia, sportowa, z Lidla i Biedronki oraz pakiety z niskim IG.',
		'wspolpraca'         => 'Pakiety współpracy z dietetykiem online na 1, 3 lub 6 miesięcy oraz jednorazowa konsultacja wyników badań.',
		'blog-dietetyka'     => 'Blog dietetyczki Aleksandry Łapanowskiej: proste przepisy i praktyczne porady o zdrowym odżywianiu.',
		'strefa-wiedzy'      => 'Strefa wiedzy: artykuły o insulinooporności, Hashimoto, PCOS i zdrowych nawykach żywieniowych.',
	);
	$term = get_queried_object();
	return ( $term && isset( $term->slug ) && isset( $map[ $term->slug ] ) ) ? $map[ $term->slug ] : '';
}

add_action( 'wp_head', function () {
	if ( ! is_front_page() && ! is_page( array( 'o-mnie', 'wspolpraca', 'kontakt' ) ) ) {
		return;
	}
	$home   = home_url( '/' );
	$social = array_values( array_filter( array( psl_opt( 'instagram' ), psl_opt( 'tiktok' ), psl_opt( 'facebook' ) ) ) );
	$person = array(
		'@type'    => 'Person',
		'@id'      => $home . '#aleksandra',
		'name'     => 'Aleksandra Łapanowska',
		'jobTitle' => 'Dietetyk',
		'url'      => psl_page_url( 'o-mnie' ),
		'image'    => psl_img( 'ola.webp' ),
		'worksFor' => array( '@id' => $home . '#firma' ),
	);
	if ( $social ) {
		$person['sameAs'] = $social;
	}
	$business = array(
		'@type'       => 'ProfessionalService',
		'@id'         => $home . '#firma',
		'name'        => 'Poczuj się lekko – Dietetyk Aleksandra Łapanowska',
		'url'         => $home,
		'logo'        => psl_img( 'logo.webp' ),
		'image'       => psl_img( 'ola.webp' ),
		'description' => 'Dietetyk online: indywidualne jadłospisy, pomoc w insulinooporności, Hashimoto i PCOS, e-booki i gotowe diety.',
		'areaServed'  => array( '@type' => 'Country', 'name' => 'Polska' ),
		'founder'     => array( '@id' => $home . '#aleksandra' ),
		'priceRange'  => '49–1254 zł',
	);
	if ( psl_opt( 'email' ) ) {
		$business['email'] = psl_opt( 'email' );
	}
	if ( psl_opt( 'phone' ) ) {
		$business['telephone'] = psl_opt( 'phone' );
	}
	if ( $social ) {
		$business['sameAs'] = $social;
	}
	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array( $business, $person ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}, 20 );

/* ---------------------------------------------------------------
 * Wydajność: style WooCommerce tylko tam, gdzie są potrzebne.
 * ------------------------------------------------------------- */
add_filter( 'woocommerce_enqueue_styles', function ( $styles ) {
	if ( is_admin() ) {
		return $styles;
	}
	$woo = ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) || ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) );
	return $woo ? $styles : array();
} );

/* ---------------------------------------------------------------
 * Poczta: nadawca z domeny strony, odpowiedzi trafiają do Oli.
 * ------------------------------------------------------------- */
function psl_mail_from_address() {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	return 'sklep@' . preg_replace( '/^www\./', '', (string) $host );
}
add_filter( 'wp_mail_from', function ( $from ) {
	return ( 0 === strpos( $from, 'wordpress@' ) ) ? psl_mail_from_address() : $from;
} );
add_filter( 'wp_mail_from_name', function ( $name ) {
	return 'WordPress' === $name ? 'Poczuj się lekko' : $name;
} );
add_filter( 'woocommerce_email_headers', function ( $headers, $id ) {
	$reply = psl_opt( 'email' );
	if ( $reply && false === stripos( $headers, 'Reply-to:' ) ) {
		$headers .= 'Reply-to: Poczuj się lekko <' . $reply . ">\r\n";
	}
	return $headers;
}, 10, 2 );

/* ---------------------------------------------------------------
 * Kasa: e-booki i usługi online nie wymagają pełnego adresu.
 * ------------------------------------------------------------- */
add_filter( 'woocommerce_get_country_locale', function ( $locale ) {
	foreach ( array( 'address_1', 'postcode', 'city' ) as $field ) {
		$locale['PL'][ $field ]['required'] = false;
	}
	return $locale;
} );

/**
 * Osobna, wymagana zgoda na rozpoczęcie usługi / dostarczenie treści cyfrowych
 * przed upływem 14 dni (art. 38 pkt 1 i 13 ustawy o prawach konsumenta).
 */
add_action( 'woocommerce_init', function () {
	if ( ! function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
		return;
	}
	woocommerce_register_additional_checkout_field( array(
		'id'       => 'psl/zgoda-14-dni',
		'label'    => 'Proszę o dostarczenie e-booka lub rozpoczęcie współpracy przed upływem 14 dni na odstąpienie od umowy. Wiem, że po pobraniu e-booka albo po pełnym wykonaniu usługi tracę prawo do odstąpienia.',
		'location' => 'order',
		'type'     => 'checkbox',
		'required' => true,
	) );
} );

/* ---------------------------------------------------------------
 * Jednorazowe zmiany w bazie (uruchamiane przy wejściu admina do panelu).
 * ------------------------------------------------------------- */

/**
 * Zamienia fragment zapisanego tekstu strony (Dostosuj → Teksty i zdjęcia).
 */
function psl_fix_saved_text( $key, $search, $replace ) {
	$mod = get_theme_mod( 'psl_txt_' . $key, null );
	if ( null === $mod || ! is_string( $mod ) ) {
		return;
	}
	$new = is_array( $search ) ? preg_replace( $search[0], $replace, $mod ) : str_replace( $search, $replace, $mod );
	if ( is_string( $new ) && $new !== $mod ) {
		set_theme_mod( 'psl_txt_' . $key, $new );
	}
}

add_action( 'admin_init', function () {
	if ( get_option( 'psl_audit_fixes_v1' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	// Omnibus: koniec przekreślonych cen, które nigdy nie obowiązywały – cena regularna = obecna cena.
	if ( function_exists( 'wc_get_products' ) ) {
		foreach ( wc_get_products( array( 'limit' => -1, 'status' => array( 'publish', 'private', 'draft' ) ) ) as $p ) {
			if ( $p->is_type( 'simple' ) && '' !== $p->get_sale_price() ) {
				$p->set_regular_price( $p->get_sale_price() );
				$p->set_sale_price( '' );
				$p->set_date_on_sale_from( null );
				$p->set_date_on_sale_to( null );
				$p->save();
			}
		}
	}

	// Ciasteczka śledzące źródło wizyty (sbjs_*) – wyłączone, bo strona nie ma banera zgody.
	update_option( 'woocommerce_feature_order_attribution_enabled', 'no' );

	// Nadawca maili sklepu z domeny strony (SPF/DMARC), odpowiedzi idą na gmail Oli.
	update_option( 'woocommerce_email_from_address', psl_mail_from_address() );

	// Teksty stron: odmiana, spójność oferty, 1. osoba, bez obietnicy rat.
	psl_fix_saved_text( 'coop_yes_list', array( '/^cukrzyca typu 2$/mu' ), 'cukrzycą typu 2' );
	psl_fix_saved_text( 'coop_yes_list', 'insulinoopornością / cukrzyca typu 2', 'insulinoopornością / cukrzycą typu 2' );
	psl_fix_saved_text( 'coop_yes_list', array( '/^wypadanie włosów$/mu' ), 'wypadaniem włosów' );
	psl_fix_saved_text( 'coop_yes_list', array( '/^anemia$/mu' ), 'anemią' );
	psl_fix_saved_text( 'coop_pack_extra', array( '/\R?Możliwość płatności ratalnej/u' ), '' );
	psl_fix_saved_text( 'coop_step3_text', 'spersonalizowany 14-dniowy jadłospis', 'spersonalizowany 4-tygodniowy jadłospis' );
	psl_fix_saved_text( 'coop_step5_text', 'Po zakończeniu 14-dniowego jadłospisu wysyłam Ci kolejny – biorąc pod uwagę posiłki, które chcesz zmienić lub dodać.', 'Co 14 dni wymieniam posiłki, które Ci się znudziły albo które chcesz zmienić lub dodać.' );
	psl_fix_saved_text( 'about_text', 'Nasz ekspert to ktoś, kto naprawdę żyje tym, co mówi – bez ściemy, bez cudownych diet. Pokazuje, jak krok po kroku odzyskać energię, dobre samopoczucie i równowagę. Zaufaj komuś, kto naprawdę rozumie, co znaczy zadbać o siebie – zanim zmusi Cię do tego życie.', 'Jestem dietetyczką, która naprawdę żyje tym, co mówi – bez ściemy i bez cudownych diet. Pokazuję, jak krok po kroku odzyskać energię, dobre samopoczucie i równowagę. Zadbajmy o Ciebie, zanim zmusi Cię do tego życie.' );
	psl_fix_saved_text( 'home_about_text', 'Nikt nie przejmuje się swoim zdrowiem, chyba że musi… Dopiero pandemia uświadomiła nam, że zdrowe odżywianie i zdrowy tryb życia to najlepsze narzędzia do radzenia sobie z naszym szalonym życiem.', 'O zdrowiu często myślimy dopiero wtedy, gdy zaczyna go brakować. A to, co jemy na co dzień, najbardziej wpływa na energię, samopoczucie i wyniki badań – i właśnie tu mogę Ci pomóc.' );

	// Blog: polskie tytuły zamiast kalek z angielskiego.
	$titles = array(
		'zielone-smoothie-superzywnosc' => 'Zielone smoothie – porcja warzyw w jednej szklance',
		'salatka-z-quinoa'              => 'Kolorowa sałatka z quinoa do pracy',
		'awokado-na-grzance'            => 'Grzanka z awokado – proste śniadanie, które syci',
	);
	foreach ( $titles as $slug => $title ) {
		$post = get_page_by_path( $slug, OBJECT, 'post' );
		if ( $post && $post->post_title !== $title ) {
			wp_update_post( array( 'ID' => $post->ID, 'post_title' => $title ) );
		}
	}

	update_option( 'psl_audit_fixes_v1', 1 );
} );

/**
 * Opisy pakietów współpracy: bez obietnicy płatności ratalnej (sklep jej nie oferuje).
 */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_audit_fixes_v2' ) || ! current_user_can( 'manage_options' ) || ! function_exists( 'wc_get_products' ) ) {
		return;
	}
	foreach ( wc_get_products( array( 'limit' => -1, 'status' => array( 'publish', 'private', 'draft' ) ) ) as $p ) {
		$changed = false;
		foreach ( array( 'description', 'short_description' ) as $f ) {
			$old = (string) $p->{"get_$f"}( 'edit' );
			$new = preg_replace( '/\s+i możliwość płatności ratalnej/u', '', $old );
			if ( is_string( $new ) && $new !== $old ) {
				$p->{"set_$f"}( $new );
				$changed = true;
			}
		}
		if ( $changed ) {
			$p->save();
		}
	}
	update_option( 'psl_audit_fixes_v2', 1 );
} );

/**
 * Regulamin i polityka prywatności: pełniejsze treści. Nadpisuje strony tylko wtedy,
 * gdy wciąż zawierają szablon z placeholderami (czyli nikt ich jeszcze nie uzupełnił).
 */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_legal_v2' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$pages = array(
		'polityka-prywatnosci' => psl_privacy_content_v2(),
		'regulamin'            => psl_terms_content_v2(),
	);
	foreach ( $pages as $slug => $content ) {
		$page = get_page_by_path( $slug );
		if ( $page && false !== strpos( $page->post_content, 'DO UZUPEŁNIENIA przed startem' ) ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_content' => wp_slash( $content ) ) );
		}
	}
	update_option( 'psl_legal_v2', 1 );
} );

/**
 * Dane sprzedawcy do dokumentów (Dostosuj → Dane kontaktowe). Brakujące pola są wyraźnie oznaczone.
 */
function psl_seller_line() {
	$addr = trim( (string) psl_opt( 'address' ) );
	$nip  = trim( (string) psl_opt( 'nip' ) );
	$out  = 'Aleksandra Łapanowska, prowadząca działalność pod marką „Poczuj się lekko”';
	$out .= $addr ? ', adres: ' . $addr : ', adres: [adres do korespondencji – do uzupełnienia]';
	if ( $nip ) {
		$out .= ', NIP: ' . $nip;
	}
	return $out;
}

/**
 * Shortcode [psl_sprzedawca] – dane sprzedawcy aktualizują się same po wpisaniu w Dostosuj.
 */
add_shortcode( 'psl_sprzedawca', function () {
	return esc_html( psl_seller_line() );
} );
add_shortcode( 'psl_email', function () {
	$e = psl_opt( 'email' );
	return $e ? '<a href="mailto:' . esc_attr( antispambot( $e ) ) . '">' . esc_html( antispambot( $e ) ) . '</a>' : '';
} );

function psl_privacy_content_v2() {
	$p = function ( $t ) {
		return '<!-- wp:paragraph --><p>' . $t . '</p><!-- /wp:paragraph -->' . "\n";
	};
	$h = function ( $t ) {
		return '<!-- wp:heading --><h2>' . $t . '</h2><!-- /wp:heading -->' . "\n";
	};
	$l = function ( $items ) {
		return '<!-- wp:list --><ul><li>' . implode( '</li><li>', $items ) . '</li></ul><!-- /wp:list -->' . "\n";
	};
	return $h( '1. Administrator danych' )
		. $p( 'Administratorem Twoich danych osobowych jest [psl_sprzedawca]. W sprawach danych osobowych napisz na [psl_email].' )
		. $h( '2. Cele i podstawy przetwarzania' )
		. $l( array(
			'odpowiedź na wiadomość z formularza kontaktowego lub e-mail – na podstawie Twojej zgody (art. 6 ust. 1 lit. a RODO),',
			'zawarcie i wykonanie umowy: sprzedaż e-booków i jadłospisów, pakiety współpracy, konsultacje (art. 6 ust. 1 lit. b RODO),',
			'prowadzenie konta klienta w sklepie (art. 6 ust. 1 lit. b RODO),',
			'obowiązki księgowe i podatkowe (art. 6 ust. 1 lit. c RODO),',
			'obsługa reklamacji, dochodzenie i obrona roszczeń (art. 6 ust. 1 lit. f RODO).',
		) )
		. $h( '3. Dane o zdrowiu' )
		. $p( 'W ramach współpracy dietetycznej przekazujesz dane o stanie zdrowia (np. wyniki badań, choroby, leki, wymiary ciała). Przetwarzam je wyłącznie na podstawie Twojej wyraźnej zgody (art. 9 ust. 2 lit. a RODO), o którą proszę w ankiecie żywieniowej, i tylko w celu przygotowania zaleceń. Zgodę możesz cofnąć w każdej chwili – nie wpływa to na zgodność z prawem wcześniejszego przetwarzania, ale bez tych danych nie mogę przygotować jadłospisu.' )
		. $h( '4. Odbiorcy danych' )
		. $p( 'Dane mogą otrzymać wyłącznie podmioty, które pomagają mi prowadzić działalność, w niezbędnym zakresie: dostawca hostingu i poczty (Hostinger International Ltd.), dostawca poczty e-mail Google (Gmail), bank obsługujący przelewy, biuro rachunkowe, a także komunikator, który wybierzesz do kontaktu w trakcie współpracy.' )
		. $h( '5. Przekazywanie danych poza EOG' )
		. $p( 'Google może przetwarzać dane poza Europejskim Obszarem Gospodarczym na podstawie standardowych klauzul umownych zatwierdzonych przez Komisję Europejską lub decyzji stwierdzającej odpowiedni stopień ochrony (EU-US Data Privacy Framework).' )
		. $h( '6. Okres przechowywania' )
		. $p( 'Wiadomości z formularza – do zakończenia korespondencji, nie dłużej niż 12 miesięcy. Dane z ankiety i współpracy – przez czas współpracy, a potem do upływu terminu przedawnienia roszczeń. Dane z zamówień i faktur – 5 lat od końca roku podatkowego. Konto w sklepie – do czasu jego usunięcia.' )
		. $h( '7. Twoje prawa' )
		. $p( 'Masz prawo dostępu do danych, ich sprostowania, usunięcia, ograniczenia przetwarzania, przenoszenia, wniesienia sprzeciwu oraz cofnięcia zgody w dowolnym momencie. Możesz też złożyć skargę do Prezesa Urzędu Ochrony Danych Osobowych (ul. Stawki 2, 00-193 Warszawa). Podanie danych jest dobrowolne, ale bez nich nie zrealizuję zamówienia ani nie odpowiem na wiadomość. Nie podejmuję decyzji w sposób zautomatyzowany ani nie profiluję.' )
		. $h( '8. Pliki cookies' )
		. $p( 'Strona używa wyłącznie niezbędnych plików cookies, bez których sklep nie działa: koszyk i sesja zamówienia (woocommerce_*, wp_woocommerce_session_*), logowanie do konta (wordpress_*), zabezpieczenia formularzy. Nie używam cookies analitycznych ani marketingowych, a czcionki są wczytywane z mojego serwera. Cookies możesz usunąć lub zablokować w ustawieniach przeglądarki – wtedy koszyk i logowanie mogą nie działać.' );
}

function psl_terms_content_v2() {
	$p = function ( $t ) {
		return '<!-- wp:paragraph --><p>' . $t . '</p><!-- /wp:paragraph -->' . "\n";
	};
	$h = function ( $t ) {
		return '<!-- wp:heading --><h2>' . $t . '</h2><!-- /wp:heading -->' . "\n";
	};
	$o = function ( $items ) {
		return '<!-- wp:list {"ordered":true} --><ol><li>' . implode( '</li><li>', $items ) . '</li></ol><!-- /wp:list -->' . "\n";
	};
	return $h( '§1 Sprzedawca i postanowienia ogólne' )
		. $o( array(
			'Sklep internetowy pod adresem poczujsięlekko.pl prowadzi [psl_sprzedawca] (dalej: Sprzedawca). Kontakt: [psl_email].',
			'Regulamin określa zasady zakupu treści cyfrowych (e-booki, jadłospisy w PDF) oraz usług dietetycznych świadczonych online (pakiety współpracy, konsultacje).',
			'Do korzystania ze sklepu potrzebne są urządzenie z dostępem do internetu, aktualna przeglądarka, adres e-mail oraz program do otwierania plików PDF.',
			'Zakazane jest dostarczanie przez klienta treści o charakterze bezprawnym.',
		) )
		. $h( '§2 Zamówienia i płatności' )
		. $o( array(
			'Ceny są cenami brutto w złotych polskich.',
			'Zamówienie składa się przez formularz w sklepie. Umowa zostaje zawarta z chwilą otrzymania przez klienta e-maila z potwierdzeniem zamówienia.',
			'Dostępna metoda płatności: przelew tradycyjny na rachunek bankowy Sprzedawcy podany w potwierdzeniu zamówienia. Zamówienie należy opłacić w ciągu 7 dni, inaczej zostanie anulowane.',
		) )
		. $h( '§3 Realizacja' )
		. $o( array(
			'Treści cyfrowe są udostępniane do pobrania w zakładce „Moje konto → Moje e-booki” oraz w e-mailu niezwłocznie po zaksięgowaniu płatności, nie później niż w ciągu 2 dni roboczych.',
			'Pakiety współpracy rozpoczynają się od przesłania klientowi ankiety żywieniowej w ciągu 2 dni roboczych od zaksięgowania płatności. Zakres pakietu jest opisany na stronie produktu.',
			'Usługi dietetyczne nie zastępują porady lekarskiej. Sprzedawca nie podejmuje współpracy z osobami z ciężkimi zaburzeniami odżywiania, dną moczanową oraz z pacjentami onkologicznymi.',
		) )
		. $h( '§4 Odstąpienie od umowy' )
		. $o( array(
			'Konsument (oraz przedsiębiorca na prawach konsumenta) może odstąpić od umowy w terminie 14 dni bez podania przyczyny, wysyłając oświadczenie na adres e-mail Sprzedawcy. Można skorzystać z formularza poniżej, ale nie jest to obowiązkowe.',
			'Prawo odstąpienia nie przysługuje w przypadku treści cyfrowych, jeżeli klient przed ich dostarczeniem wyraźnie zgodził się na dostarczenie przed upływem 14 dni i przyjął do wiadomości utratę prawa odstąpienia.',
			'W przypadku usług prawo odstąpienia wygasa po pełnym wykonaniu usługi, jeżeli klient wyraźnie zgodził się na rozpoczęcie świadczenia przed upływem 14 dni. Jeżeli klient odstąpi od umowy po rozpoczęciu usługi, płaci za świadczenia spełnione do chwili odstąpienia.',
			'Sprzedawca zwraca płatność w ciągu 14 dni od otrzymania oświadczenia, przelewem na rachunek, z którego dokonano zapłaty.',
		) )
		. $p( '<strong>Wzór formularza odstąpienia:</strong> „Ja, … (imię i nazwisko), niniejszym informuję o moim odstąpieniu od umowy dotyczącej … (nazwa produktu), numer zamówienia …, data zawarcia umowy …, adres e-mail użyty przy zamówieniu …, data …”' )
		. $h( '§5 Reklamacje' )
		. $o( array(
			'Sprzedawca odpowiada za zgodność treści cyfrowych i usług z umową. Reklamację można złożyć e-mailem na [psl_email], podając numer zamówienia i opis problemu.',
			'Sprzedawca odpowiada na reklamację w ciągu 14 dni. Jeżeli treść cyfrowa jest niezgodna z umową, klient może żądać doprowadzenia jej do zgodności, a gdy to niemożliwe – obniżenia ceny lub odstąpienia od umowy.',
			'Konsument może skorzystać z pozasądowych sposobów rozwiązywania sporów, m.in. pomocy miejskiego lub powiatowego rzecznika konsumentów oraz wojewódzkiego inspektoratu Inspekcji Handlowej.',
		) )
		. $h( '§6 Prawa autorskie' )
		. $p( 'E-booki i jadłospisy są chronione prawem autorskim. Klient może korzystać z nich wyłącznie na własny użytek; nie wolno ich udostępniać, kopiować dla innych ani sprzedawać.' )
		. $h( '§7 Postanowienia końcowe' )
		. $p( 'Dane osobowe są przetwarzane zgodnie z Polityką prywatności. W sprawach nieuregulowanych stosuje się przepisy prawa polskiego, w szczególności Kodeksu cywilnego i ustawy o prawach konsumenta. Regulamin obowiązuje od 19 grudnia 2026 r.' );
}

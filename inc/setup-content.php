<?php
/**
 * One-click starter content: pages, menus, blog posts, WooCommerce products & settings.
 * Runs once after the theme is activated, can be re-run from Wygląd → Konfiguracja motywu.
 * Idempotent: existing pages/products (matched by slug/SKU) are not duplicated.
 *
 * @package psl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Import a bundled image into the media library (once).
 */
function psl_import_image( $file, $title = '' ) {
	$map = get_option( 'psl_media_map', array() );
	if ( ! empty( $map[ $file ] ) && get_post( $map[ $file ] ) ) {
		return (int) $map[ $file ];
	}
	$src = PSL_DIR . '/assets/img/' . $file;
	if ( ! file_exists( $src ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( $file );
	copy( $src, $tmp );
	$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, $title );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore
		return 0;
	}
	if ( $title ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $title );
	}
	$map[ $file ] = $id;
	update_option( 'psl_media_map', $map, false );
	return (int) $id;
}

/**
 * Create page if missing; returns ID.
 */
function psl_ensure_page( $slug, $title, $content = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		if ( 'publish' !== $page->post_status ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'publish' ) );
		}
		return (int) $page->ID;
	}
	return (int) wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_name'    => $slug,
		'post_title'   => $title,
		'post_content' => $content,
	) );
}

/**
 * Build a nav menu for a location.
 */
function psl_build_menu( $name, $location, $items ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		$menu_id = $menu->term_id;
		foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $old ) {
			wp_delete_post( $old->ID, true );
		}
	} else {
		$menu_id = wp_create_nav_menu( $name );
	}
	if ( is_wp_error( $menu_id ) ) {
		return;
	}
	foreach ( $items as $item ) {
		$args = array( 'menu-item-status' => 'publish', 'menu-item-title' => $item[0] );
		if ( is_int( $item[1] ) ) {
			$args['menu-item-object-id'] = $item[1];
			$args['menu-item-object']    = 'page';
			$args['menu-item-type']      = 'post_type';
		} else {
			$args['menu-item-url']  = $item[1];
			$args['menu-item-type'] = 'custom';
		}
		wp_update_nav_menu_item( $menu_id, 0, $args );
	}
	$locations              = get_theme_mod( 'nav_menu_locations', array() );
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Legal page templates (to be completed with business data).
 */
function psl_privacy_content() {
	return '<!-- wp:paragraph --><p><strong>[DO UZUPEŁNIENIA przed startem sprzedaży: pełna nazwa firmy, adres, NIP, e-mail kontaktowy administratora danych.]</strong></p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>1. Administrator danych</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Administratorem Twoich danych osobowych jest Poczuj się lekko, Aleksandra Łapanowska [adres, NIP]. Kontakt w sprawie danych osobowych: [e-mail].</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>2. Cele i podstawy przetwarzania</h2><!-- /wp:heading -->
<!-- wp:list --><ul><li>odpowiedź na wiadomość wysłaną przez formularz kontaktowy – na podstawie Twojej zgody (art. 6 ust. 1 lit. a RODO),</li><li>realizacja zamówień i umów (pakiety współpracy, e-booki, jadłospisy) – art. 6 ust. 1 lit. b RODO,</li><li>obowiązki księgowe i podatkowe – art. 6 ust. 1 lit. c RODO,</li><li>dochodzenie i obrona roszczeń – art. 6 ust. 1 lit. f RODO.</li></ul><!-- /wp:list -->
<!-- wp:heading --><h2>3. Dane o zdrowiu</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>W ramach współpracy dietetycznej możesz przekazać dane o stanie zdrowia (np. wyniki badań). Przetwarzam je wyłącznie na podstawie Twojej wyraźnej zgody (art. 9 ust. 2 lit. a RODO) i tylko w celu przygotowania zaleceń żywieniowych.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>4. Odbiorcy danych</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Dane mogą być przekazywane podmiotom wspierającym działalność: dostawcy hostingu (Hostinger), operatorowi płatności, biuru rachunkowemu – wyłącznie w zakresie niezbędnym.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>5. Okres przechowywania</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Wiadomości z formularza przechowuję do czasu zakończenia korespondencji, nie dłużej niż 12 miesięcy. Dane z zamówień – przez okres wymagany przepisami podatkowymi (5 lat od końca roku podatkowego).</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>6. Twoje prawa</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Masz prawo do dostępu do danych, ich sprostowania, usunięcia, ograniczenia przetwarzania, przenoszenia, wniesienia sprzeciwu, cofnięcia zgody w dowolnym momencie oraz wniesienia skargi do Prezesa UODO.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>7. Pliki cookies</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Strona używa niezbędnych plików cookies (koszyk, logowanie, bezpieczeństwo formularzy). Czcionki są wczytywane z naszego serwera – nie korzystamy z zewnętrznych usług śledzących.</p><!-- /wp:paragraph -->';
}

function psl_terms_content() {
	return '<!-- wp:paragraph --><p><strong>[DO UZUPEŁNIENIA przed startem sprzedaży: dane sprzedawcy (nazwa, adres, NIP, e-mail, telefon), operator płatności. Regulamin warto zweryfikować z prawnikiem.]</strong></p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>§1 Postanowienia ogólne</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Sklep internetowy dostępny pod adresem poczujsięlekko.pl prowadzi Poczuj się lekko, Aleksandra Łapanowska [adres, NIP]. Regulamin określa zasady zakupu usług dietetycznych (pakiety współpracy) oraz treści cyfrowych (e-booki, jadłospisy).</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>§2 Zamówienia i płatności</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Ceny podane w sklepie są cenami brutto w złotych polskich. Zamówienie można opłacić metodami dostępnymi w koszyku. Umowa zostaje zawarta z chwilą potwierdzenia zamówienia.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>§3 Realizacja</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Treści cyfrowe są udostępniane do pobrania po zaksięgowaniu płatności. Pakiety współpracy rozpoczynają się od przesłania ankiety żywieniowej w ciągu 2 dni roboczych od płatności.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>§4 Odstąpienie od umowy</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Konsument może odstąpić od umowy w terminie 14 dni bez podania przyczyny. Prawo to nie przysługuje w przypadku treści cyfrowych, jeżeli konsument wyraził zgodę na ich dostarczenie przed upływem terminu do odstąpienia i przyjął do wiadomości utratę tego prawa, oraz w przypadku usług w pełni wykonanych za zgodą konsumenta.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>§5 Reklamacje</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Reklamacje można składać na adres e-mail [e-mail]. Odpowiedź udzielana jest w ciągu 14 dni.</p><!-- /wp:paragraph -->';
}

/**
 * Blog posts content.
 */
function psl_starter_posts() {
	return array(
		array(
			'slug'  => 'awokado-na-grzance',
			'title' => 'Awokado na Grzance: Prosty Luksus na Śniadanie',
			'img'   => 'blog-1.webp',
			'body'  => '<!-- wp:paragraph --><p>Grzanka z awokado to jedno z najprostszych śniadań, które syci na długo i dostarcza zdrowych tłuszczów. Wystarczy 5 minut, żeby zacząć dzień od porcji błonnika, potasu i witaminy E.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Składniki (1 porcja)</h2><!-- /wp:heading -->
<!-- wp:list --><ul><li>1–2 kromki pełnoziarnistego pieczywa na zakwasie</li><li>½ dojrzałego awokado</li><li>sok z ¼ cytryny</li><li>szczypta soli, pieprz, płatki chili</li><li>opcjonalnie: jajko w koszulce lub kilka pomidorków koktajlowych</li></ul><!-- /wp:list -->
<!-- wp:heading --><h2>Przygotowanie</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Opiecz pieczywo. Awokado pokrój w cienkie plasterki lub rozgnieć widelcem z sokiem z cytryny. Ułóż na grzance, dopraw solą, pieprzem i chili. Jeśli chcesz, aby posiłek był bardziej sycący, dodaj jajko – białko w połączeniu z tłuszczem stabilizuje poziom cukru we krwi.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p><strong>Wskazówka dietetyka:</strong> przy insulinooporności wybieraj pieczywo żytnie na zakwasie – ma niższy indeks glikemiczny niż pszenne.</p><!-- /wp:paragraph -->',
		),
		array(
			'slug'  => 'salatka-z-quinoa',
			'title' => 'Kolor na Talerzu: Sałatka z Quinoa, Która Cię Zachwyci',
			'img'   => 'blog-2.webp',
			'body'  => '<!-- wp:paragraph --><p>Komosa ryżowa (quinoa) to pełnowartościowe źródło białka roślinnego i świetna baza do lunchboxa. Ta sałatka jest kolorowa, chrupiąca i gotowa w 20 minut.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Składniki (2 porcje)</h2><!-- /wp:heading -->
<!-- wp:list --><ul><li>100 g suchej komosy ryżowej</li><li>garść pomidorków koktajlowych</li><li>½ ogórka, ½ czerwonej papryki</li><li>garść rukoli lub mieszanki sałat</li><li>2 łyżki pestek dyni lub słonecznika</li><li>dressing: 1 łyżka oliwy, sok z cytryny, łyżeczka musztardy, odrobina miodu</li></ul><!-- /wp:list -->
<!-- wp:heading --><h2>Przygotowanie</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Komosę dokładnie przepłucz i ugotuj w podwójnej ilości wody (ok. 15 minut). Ostudź. Warzywa pokrój w kostkę, wymieszaj z komosą i sałatą, polej dressingiem i posyp uprażonymi pestkami.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p><strong>Wskazówka dietetyka:</strong> dodaj pieczonego kurczaka, tuńczyka albo ciecierzycę – sałatka stanie się pełnym, sycącym obiadem.</p><!-- /wp:paragraph -->',
		),
		array(
			'slug'  => 'zielone-smoothie-superzywnosc',
			'title' => 'Zielone Marvels: Superżywność, Która Daje Moc',
			'img'   => 'blog-3.webp',
			'body'  => '<!-- wp:paragraph --><p>Zielone smoothie to prosty sposób, żeby „przemycić” do diety porcję warzyw liściastych. Szpinak i jarmuż dostarczają kwasu foliowego, magnezu i witaminy K, a owoce nadają przyjemną słodycz.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Składniki (1 duża szklanka)</h2><!-- /wp:heading -->
<!-- wp:list --><ul><li>garść świeżego szpinaku</li><li>½ banana lub ½ zielonego jabłka</li><li>1 kiwi</li><li>1 łyżka masła orzechowego lub nasion chia</li><li>200 ml wody lub niesłodzonego napoju roślinnego</li></ul><!-- /wp:list -->
<!-- wp:heading --><h2>Przygotowanie</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Wszystkie składniki zmiksuj na gładko. Pij od razu po przygotowaniu.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p><strong>Wskazówka dietetyka:</strong> dodatek tłuszczu (orzechy, chia) lub białka (skyr, odżywka) sprawi, że smoothie nie podniesie gwałtownie poziomu glukozy i dłużej zostaniesz syta.</p><!-- /wp:paragraph -->',
		),
	);
}

/**
 * Products.
 */
function psl_starter_products() {
	return array(
		// Pakiety współpracy.
		array( 'sku' => 'PSL-COOP-1', 'name' => 'Współpraca 1-miesięczna', 'price' => '299', 'regular' => '340', 'cat' => 'wspolpraca', 'img' => 'ola.webp', 'order' => 1, 'short' => 'Miesięczna współpraca dietetyczna: wywiad żywieniowy, indywidualny 4-tygodniowy jadłospis, stały kontakt, lista zakupów i zamienników, wymiana posiłków co 14 dni, analiza raportów i dostęp do aplikacji.' ),
		array( 'sku' => 'PSL-COOP-3', 'name' => 'Współpraca 3-miesięczna', 'price' => '687', 'regular' => '810', 'cat' => 'wspolpraca', 'img' => 'ola.webp', 'order' => 2, 'short' => 'Najczęściej wybierana: 3 miesiące współpracy (229 zł/mies). Wszystko z pakietu miesięcznego + autorski e-book i możliwość płatności ratalnej.' ),
		array( 'sku' => 'PSL-COOP-6', 'name' => 'Współpraca 6-miesięczna', 'price' => '1254', 'regular' => '1554', 'cat' => 'wspolpraca', 'img' => 'ola.webp', 'order' => 3, 'short' => '6 miesięcy współpracy (209 zł/mies). Wszystko z pakietu miesięcznego + autorski e-book i możliwość płatności ratalnej.' ),
		array( 'sku' => 'PSL-KONSULTACJA', 'name' => 'Konsultacja wyników badań i dobór suplementacji', 'price' => '149', 'regular' => '', 'cat' => 'wspolpraca', 'img' => 'ola.webp', 'order' => 4, 'short' => 'Jednorazowy pakiet: omówienie Twoich wyników badań i dobór ewentualnej suplementacji.' ),
		array( 'sku' => 'PSL-KONTYNUACJA', 'name' => 'Konsultacja wyników badań i dobór suplementacji – kontynuacja', 'price' => '129', 'regular' => '', 'cat' => 'wspolpraca', 'img' => 'ola.webp', 'order' => 5, 'short' => 'Kolejna konsultacja wyników badań i dobór ewentualnej suplementacji – dla osób po pierwszej konsultacji.' ),
		// E-booki.
		array( 'sku' => 'PSL-EBOOK-TALERZ', 'name' => 'Talerz bez zgadywania – e-book', 'price' => '129', 'regular' => '', 'cat' => 'ebooki-dietetyczne', 'img' => 'ebook-talerz.webp', 'order' => -1, 'short' => 'Prosty poradnik komponowania zbilansowanych posiłków – zwłaszcza dla osób z insulinoopornością. Wiesz, co wybrać. Wiesz, ile nałożyć.' ),
		array( 'sku' => 'PSL-EBOOK-IO', 'name' => 'Insulinooporność to nie wyrok! – e-book', 'price' => '200', 'regular' => '259', 'cat' => 'ebooki-dietetyczne', 'img' => 'ebook-cover.webp', 'order' => 0, 'short' => 'Praktyczny przewodnik dla osób z insulinoopornością: jak jeść smacznie, zdrowo i bez stresu. Zrozum ją, aby odzyskać lepsze samopoczucie.' ),
		// Gotowe diety.
		array( 'sku' => 'PSL-DIETA-LETNIA', 'name' => 'Dieta letnia', 'price' => '89.99', 'regular' => '', 'cat' => 'gotowe-diety', 'img' => 'book-1.webp', 'order' => 1, 'short' => 'Lekki, sezonowy jadłospis pełen warzyw i owoców – idealny na ciepłe dni.' ),
		array( 'sku' => 'PSL-DIETA-LIDL', 'name' => 'Dieta Lidl', 'price' => '89.99', 'regular' => '', 'cat' => 'gotowe-diety', 'img' => 'book-2.webp', 'order' => 2, 'short' => 'Jadłospis oparty na produktach dostępnych w Lidlu – z gotową listą zakupów.' ),
		array( 'sku' => 'PSL-DIETA-START', 'name' => 'Dieta na start', 'price' => '89.99', 'regular' => '', 'cat' => 'gotowe-diety', 'img' => 'book-3.webp', 'order' => 3, 'short' => 'Proste przepisy na początek zmiany nawyków żywieniowych.' ),
		array( 'sku' => 'PSL-DIETA-BIEDRONKA', 'name' => 'Dieta Biedronka', 'price' => '89.99', 'regular' => '', 'cat' => 'gotowe-diety', 'img' => 'book-4.webp', 'order' => 4, 'short' => 'Jadłospis oparty na produktach dostępnych w Biedronce – z gotową listą zakupów.' ),
		array( 'sku' => 'PSL-DIETA-SPORT', 'name' => 'Dieta sportowa', 'price' => '89.99', 'regular' => '', 'cat' => 'gotowe-diety', 'img' => 'book-5.webp', 'order' => 5, 'short' => 'Jadłospis dla osób aktywnych fizycznie, z większą podażą białka.' ),
		// Ebooki dietetyczne.
		array( 'sku' => 'PSL-PAKIET-5', 'name' => 'Pakiet 5 jadłospisów (aż 25 e-booków!)', 'price' => '149.99', 'regular' => '249.99', 'cat' => 'ebooki-dietetyczne', 'img' => 'book-pack.webp', 'order' => 1, 'short' => 'Pięć gotowych jadłospisów w pięciu kalorycznościach – razem 25 e-booków.' ),
		array( 'sku' => 'PSL-JADLOSPIS-IG', 'name' => 'Jadłospis z niskim IG (pakiet wszystkich 5 kaloryczności)', 'price' => '49.99', 'regular' => '89.99', 'cat' => 'ebooki-dietetyczne', 'img' => 'book-7.webp', 'order' => 2, 'short' => 'Jadłospis o niskim indeksie glikemicznym – polecany przy insulinooporności.' ),
		array( 'sku' => 'PSL-JADLOSPIS-ZAB', 'name' => 'Jadłospis dla Zabieganych (pakiet wszystkich 5 kaloryczności)', 'price' => '49.99', 'regular' => '89.99', 'cat' => 'ebooki-dietetyczne', 'img' => 'book-6.webp', 'order' => 3, 'short' => 'Szybkie posiłki dla osób, które mają mało czasu na gotowanie.' ),
	);
}

/**
 * Create a starter product if its SKU does not exist yet.
 */
function psl_create_product( $p, $cat_ids ) {
	if ( wc_get_product_id_by_sku( $p['sku'] ) ) {
		return 0;
	}
	$product = new WC_Product_Simple();
	$product->set_name( $p['name'] );
	$product->set_sku( $p['sku'] );
	$product->set_status( 'publish' );
	$product->set_catalog_visibility( 'visible' );
	$product->set_virtual( true );
	$product->set_sold_individually( 'wspolpraca' === $p['cat'] );
	if ( $p['regular'] ) {
		$product->set_regular_price( $p['regular'] );
		$product->set_sale_price( $p['price'] );
	} else {
		$product->set_regular_price( $p['price'] );
	}
	$product->set_short_description( $p['short'] );
	$product->set_description( $p['short'] );
	if ( ! empty( $cat_ids[ $p['cat'] ] ) ) {
		$product->set_category_ids( array( $cat_ids[ $p['cat'] ] ) );
	}
	$product->set_menu_order( $p['order'] );
	$img = psl_import_image( $p['img'], $p['name'] );
	if ( $img ) {
		$product->set_image_id( $img );
	}
	return $product->save();
}

/**
 * Main routine.
 */
function psl_run_setup() {
	$log = array();

	// General settings.
	update_option( 'blogname', 'Poczuj się lekko' );
	update_option( 'blogdescription', 'Dietetyk Aleksandra Łapanowska – spersonalizowane plany posiłków' );
	update_option( 'timezone_string', 'Europe/Warsaw' );
	update_option( 'date_format', 'j F Y' );
	update_option( 'default_comment_status', 'closed' );
	update_option( 'permalink_structure', '/%postname%/' );

	// Remove sample content of a fresh install.
	foreach ( array( 'witaj-swiecie', 'hello-world' ) as $hello_slug ) {
		$hello = get_page_by_path( $hello_slug, OBJECT, 'post' );
		if ( $hello ) {
			wp_trash_post( $hello->ID );
		}
	}
	foreach ( array( 'przykladowa-strona', 'sample-page' ) as $sample_slug ) {
		$sample = get_page_by_path( $sample_slug );
		if ( $sample ) {
			wp_trash_post( $sample->ID );
		}
	}

	// Pages.
	$home    = psl_ensure_page( 'strona-glowna', 'Strona Główna' );
	$coop    = psl_ensure_page( 'wspolpraca', 'Współpraca' );
	$about   = psl_ensure_page( 'o-mnie', 'O mnie' );
	$contact = psl_ensure_page( 'kontakt', 'Kontakt' );
	$blog    = psl_ensure_page( 'blog', 'Blog' );
	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	$pp      = get_page_by_path( 'polityka-prywatnosci' );
	if ( $pp ) {
		$privacy = $pp->ID;
		if ( 'publish' !== $pp->post_status && false === strpos( $pp->post_content, 'DO UZUPEŁNIENIA' ) ) {
			// WordPress default draft – replace with our template.
			wp_update_post( array( 'ID' => $pp->ID, 'post_content' => psl_privacy_content(), 'post_status' => 'publish', 'post_title' => 'Polityka prywatności i cookies' ) );
		}
	} else {
		$privacy = psl_ensure_page( 'polityka-prywatnosci', 'Polityka prywatności i cookies', psl_privacy_content() );
	}
	update_option( 'wp_page_for_privacy_policy', $privacy );
	$terms = psl_ensure_page( 'regulamin', 'Regulamin sklepu', psl_terms_content() );

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );
	update_option( 'page_for_posts', $blog );
	$log[] = 'Strony utworzone';

	// Blog posts.
	$cat_blog = term_exists( 'Blog dietetyka', 'category' );
	$cat_blog = $cat_blog ? (int) $cat_blog['term_id'] : (int) wp_insert_term( 'Blog dietetyka', 'category', array( 'slug' => 'blog-dietetyka' ) )['term_id'];
	$cat_wiedza = term_exists( 'Strefa wiedzy', 'category' );
	$cat_wiedza = $cat_wiedza ? (int) $cat_wiedza['term_id'] : (int) wp_insert_term( 'Strefa wiedzy', 'category', array( 'slug' => 'strefa-wiedzy' ) )['term_id'];
	foreach ( array_reverse( psl_starter_posts() ) as $i => $p ) {
		if ( get_page_by_path( $p['slug'], OBJECT, 'post' ) ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_name'     => $p['slug'],
			'post_title'    => $p['title'],
			'post_content'  => $p['body'],
			'post_category' => array( $cat_blog, $cat_wiedza ),
			'post_date'     => gmdate( 'Y-m-d H:i:s', time() - ( 3 - $i ) * HOUR_IN_SECONDS ),
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			$img = psl_import_image( $p['img'], $p['title'] );
			if ( $img ) {
				set_post_thumbnail( $id, $img );
			}
		}
	}
	$log[] = 'Wpisy na blogu';

	// WooCommerce.
	$shop = 0;
	if ( class_exists( 'WooCommerce' ) ) {
		$shop = psl_setup_woocommerce( $terms );
		$log[] = 'WooCommerce skonfigurowany';
	}

	// Menus.
	$primary = array(
		array( 'Strona Główna', $home ),
		array( 'Współpraca', $coop ),
		array( 'O Mnie', $about ),
		array( 'Kontakt', $contact ),
		array( 'Blog', $blog ),
	);
	if ( $shop ) {
		$primary[] = array( 'Sklep', (int) $shop );
	}
	psl_build_menu( 'Menu główne', 'primary', $primary );
	psl_build_menu( 'Stopka – Menu', 'footer_menu', array(
		array( 'Strona Główna', $home ),
		array( 'O mnie', $about ),
		array( 'Oferta', get_permalink( $coop ) . '#oferta' ),
		array( 'Kontakt', $contact ),
	) );
	$info = array(
		array( 'Polityka prywatności i Cookies', $privacy ),
		array( 'Regulamin sklepu', $terms ),
	);
	if ( class_exists( 'WooCommerce' ) ) {
		$info[] = array( 'Moje konto', (int) wc_get_page_id( 'myaccount' ) );
		$info[] = array( 'Koszyk', (int) wc_get_page_id( 'cart' ) );
		$info[] = array( 'Zamówienie', (int) wc_get_page_id( 'checkout' ) );
	}
	$info[] = array( 'Kontakt', $contact );
	$info[] = array( 'Opinie', home_url( '/#opinie' ) );
	psl_build_menu( 'Stopka – Informacje', 'footer_info', $info );
	psl_build_menu( 'Stopka – Blog', 'footer_blog', array(
		array( 'Wiedza', get_category_link( $cat_wiedza ) ),
		array( 'Porady', get_category_link( $cat_blog ) ),
	) );
	$log[] = 'Menu';

	// Site icon.
	if ( ! get_option( 'site_icon' ) ) {
		$icon = psl_import_image( 'favicon.png', 'Poczuj się lekko' );
		if ( $icon ) {
			update_option( 'site_icon', $icon );
		}
	}

	flush_rewrite_rules();
	update_option( 'psl_setup_done', current_time( 'mysql' ) );
	return $log;
}

/**
 * WooCommerce: settings, categories, products. Returns shop page ID.
 */
function psl_setup_woocommerce( $terms_page ) {
	update_option( 'woocommerce_currency', 'PLN' );
	update_option( 'woocommerce_currency_pos', 'right_space' );
	update_option( 'woocommerce_price_thousand_sep', ' ' );
	update_option( 'woocommerce_price_decimal_sep', ',' );
	update_option( 'woocommerce_price_num_decimals', '2' );
	update_option( 'woocommerce_default_country', 'PL' );
	update_option( 'woocommerce_allowed_countries', 'all' );
	update_option( 'woocommerce_calc_taxes', 'no' );
	update_option( 'woocommerce_prices_include_tax', 'yes' );
	update_option( 'woocommerce_enable_guest_checkout', 'yes' );
	update_option( 'woocommerce_enable_checkout_login_reminder', 'yes' );
	update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'yes' );
	update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
	update_option( 'woocommerce_terms_page_id', $terms_page );
	update_option( 'woocommerce_ship_to_countries', 'disabled' );
	update_option( 'woocommerce_enable_reviews', 'no' );
	update_option( 'woocommerce_coming_soon', 'no' );
	update_option( 'woocommerce_store_pages_only', 'no' );
	update_option( 'woocommerce_onboarding_profile', array( 'skipped' => true, 'completed' => true ) );
	update_option( 'woocommerce_task_list_hidden', 'yes' );
	update_option( 'woocommerce_downloads_require_login', 'no' );
	update_option( 'woocommerce_downloads_grant_access_after_payment', 'yes' );

	// Payment: bank transfer as a safe default until Przelewy24 is configured.
	$bacs = get_option( 'woocommerce_bacs_settings', array() );
	if ( empty( $bacs ) || empty( $bacs['enabled'] ) || 'yes' !== $bacs['enabled'] ) {
		$bacs = array_merge( (array) $bacs, array(
			'enabled'      => 'yes',
			'title'        => 'Przelew tradycyjny',
			'description'  => 'Dane do przelewu otrzymasz w e-mailu z potwierdzeniem zamówienia. W tytule przelewu wpisz numer zamówienia.',
			'instructions' => 'Prosimy o wpłatę na rachunek podany poniżej. W tytule przelewu wpisz numer zamówienia. Realizacja rozpocznie się po zaksięgowaniu wpłaty.',
		) );
		update_option( 'woocommerce_bacs_settings', $bacs );
	}

	// Pages.
	if ( class_exists( 'WC_Install' ) ) {
		WC_Install::create_pages();
	}
	psl_localize_woo_pages();
	psl_checkout_terms();

	// Categories.
	$cats = array(
		'wspolpraca'         => 'Współpraca',
		'gotowe-diety'       => 'Gotowe diety',
		'ebooki-dietetyczne' => 'Ebooki dietetyczne',
	);
	$cat_ids = array();
	foreach ( $cats as $slug => $name ) {
		$t = term_exists( $slug, 'product_cat' );
		if ( ! $t ) {
			$t = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
		}
		$cat_ids[ $slug ] = is_array( $t ) ? (int) $t['term_id'] : (int) $t;
	}

	// Products.
	foreach ( psl_starter_products() as $p ) {
		psl_create_product( $p, $cat_ids );
	}

	// Remove default "Uncategorized" from count clutter: nothing to do.
	return $shop_id > 0 ? $shop_id : 0;
}

/**
 * Polish titles/slugs for WooCommerce pages; trash WooCommerce/WP English sample policy pages.
 */
function psl_localize_woo_pages() {
	if ( ! function_exists( 'wc_get_page_id' ) ) {
		return;
	}
	$map = array(
		'shop'      => array( 'Sklep', 'sklep' ),
		'cart'      => array( 'Koszyk', 'koszyk' ),
		'checkout'  => array( 'Zamówienie', 'zamowienie' ),
		'myaccount' => array( 'Moje konto', 'moje-konto' ),
	);
	foreach ( $map as $key => $v ) {
		$id = wc_get_page_id( $key );
		if ( $id > 0 ) {
			wp_update_post( array( 'ID' => $id, 'post_title' => $v[0], 'post_name' => $v[1], 'post_status' => 'publish' ) );
		}
	}
	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	foreach ( array( 'privacy-policy', 'refund_returns' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page && (int) $page->ID !== $privacy && (int) $page->ID !== (int) get_option( 'woocommerce_terms_page_id' ) ) {
			wp_trash_post( $page->ID );
		}
	}
	flush_rewrite_rules();
}
/**
 * Required checkout consent (terms + immediate delivery of digital content, art. 38 pkt 13 u.p.k.).
 */
function psl_checkout_terms() {
	if ( ! function_exists( 'wc_get_page_id' ) ) {
		return;
	}
	$id = wc_get_page_id( 'checkout' );
	if ( $id <= 0 ) {
		return;
	}
	$content = get_post_field( 'post_content', $id );
	$text    = sprintf(
		'Akceptuję <a href="%1$s" target="_blank">Regulamin sklepu</a> i zapoznałam/em się z <a href="%2$s" target="_blank">Polityką prywatności</a>. Wyrażam zgodę na dostarczenie treści cyfrowych przed upływem terminu na odstąpienie od umowy i przyjmuję do wiadomości, że tracę wtedy prawo do odstąpienia.',
		esc_url( wp_make_link_relative( get_permalink( (int) get_option( 'woocommerce_terms_page_id' ) ) ) ),
		esc_url( wp_make_link_relative( get_privacy_policy_url() ) )
	);
	$attrs   = serialize_block_attributes( array( 'checkbox' => true, 'text' => $text ) );
	$block   = '<!-- wp:woocommerce/checkout-terms-block ' . $attrs . ' -->' . "\n" . '<div class="wp-block-woocommerce-checkout-terms-block"></div>' . "\n" . '<!-- /wp:woocommerce/checkout-terms-block -->';
	$new     = preg_replace( '#<!-- wp:woocommerce/checkout-terms-block(\s+\{.*?\})?\s*(/-->|-->.*?<!-- /wp:woocommerce/checkout-terms-block -->)#s', $block, $content, 1, $count );
	if ( $count ) {
		wp_update_post( array( 'ID' => $id, 'post_content' => wp_slash( $new ) ) );
	}
}
add_action( 'admin_init', function () {
	if ( get_option( 'psl_setup_done' ) && ! get_option( 'psl_checkout_terms_v4' ) && current_user_can( 'manage_options' ) ) {
		psl_checkout_terms();
		update_option( 'psl_checkout_terms_v4', 1 );
	}
} );

add_action( 'admin_init', function () {
	if ( get_option( 'psl_setup_done' ) && ! get_option( 'psl_woo_pages_pl' ) && current_user_can( 'manage_options' ) ) {
		psl_localize_woo_pages();
		update_option( 'psl_woo_pages_pl', 1 );
	}
} );

/**
 * Run after activation (and once WooCommerce becomes active later).
 */
add_action( 'after_switch_theme', function () {
	psl_run_setup();
} );
add_action( 'admin_init', function () {
	if ( class_exists( 'WooCommerce' ) && ! get_option( 'psl_woo_setup_done' ) && get_option( 'psl_setup_done' ) && current_user_can( 'manage_options' ) ) {
		psl_run_setup();
		update_option( 'psl_woo_setup_done', 1 );
	}
} );

/**
 * Admin page: Wygląd → Konfiguracja motywu.
 */
add_action( 'admin_menu', function () {
	add_theme_page( 'Konfiguracja motywu', 'Konfiguracja motywu', 'manage_options', 'psl-setup', function () {
		$done = '';
		if ( isset( $_POST['psl_run'] ) && check_admin_referer( 'psl_run_setup' ) ) {
			$done = implode( ', ', psl_run_setup() );
		}
		echo '<div class="wrap"><h1>Poczuj się lekko – konfiguracja</h1>';
		if ( $done ) {
			echo '<div class="notice notice-success"><p>Gotowe: ' . esc_html( $done ) . '</p></div>';
		}
		echo '<p>Tworzy brakujące strony, menu, wpisy startowe, kategorie i produkty WooCommerce. Istniejących treści nie nadpisuje.</p>';
		echo '<p>Ostatnie uruchomienie: ' . esc_html( (string) get_option( 'psl_setup_done', '–' ) ) . '</p>';
		echo '<form method="post">';
		wp_nonce_field( 'psl_run_setup' );
		echo '<p><button class="button button-primary" name="psl_run" value="1">Uruchom konfigurację</button></p></form>';
		echo '<p>Dane kontaktowe i linki do social mediów: <a href="' . esc_url( admin_url( 'customize.php?autofocus[section]=psl_contact' ) ) . '">Wygląd → Dostosuj → Dane kontaktowe</a>.</p></div>';
	} );
} );

/**
 * One-time: Ola's contact e-mail for the site, contact form and WooCommerce notifications.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_contact_email_v1' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$email = 'poczujsielekko@gmail.com';
	set_theme_mod( 'psl_email', $email );
	update_option( 'admin_email', $email );
	update_option( 'woocommerce_email_from_address', $email );
	update_option( 'woocommerce_email_from_name', 'Poczuj się lekko' );
	foreach ( array( 'woocommerce_new_order_settings', 'woocommerce_cancelled_order_settings', 'woocommerce_failed_order_settings' ) as $key ) {
		$s              = (array) get_option( $key, array() );
		$s['recipient'] = $email;
		update_option( $key, $s );
	}
	update_option( 'psl_contact_email_v1', 1 );
} );

/**
 * One-time: Polish URL bases (/produkt/, /kategoria-produktu/, /kategoria/).
 */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_pl_permalinks_v1' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$wc                     = (array) get_option( 'woocommerce_permalinks', array() );
	$wc['product_base']     = '/produkt';
	$wc['category_base']    = 'kategoria-produktu';
	$wc['tag_base']         = 'tag-produktu';
	$wc['attribute_base']   = '';
	$wc['use_verbose_page_rules'] = false;
	update_option( 'woocommerce_permalinks', $wc );
	update_option( 'category_base', 'kategoria' );
	update_option( 'tag_base', 'tag' );
	update_option( 'psl_pl_permalinks_v1', 1 );
	update_option( 'psl_flush_rewrite', 1 );
} );
add_action( 'init', function () {
	if ( get_option( 'psl_flush_rewrite' ) ) {
		delete_option( 'psl_flush_rewrite' );
		flush_rewrite_rules();
	}
}, 99 );

/**
 * One-time: e-book „Talerz bez zgadywania” (129 zł) on existing installs.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_talerz_v1' ) || ! current_user_can( 'manage_options' ) || ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	$t   = get_term_by( 'slug', 'ebooki-dietetyczne', 'product_cat' );
	$ids = array( 'ebooki-dietetyczne' => $t ? (int) $t->term_id : 0 );
	foreach ( psl_starter_products() as $p ) {
		if ( 'PSL-EBOOK-TALERZ' === $p['sku'] ) {
			psl_create_product( $p, $ids );
		}
	}
	update_option( 'psl_talerz_v1', 1 );
} );

/**
 * One-time: product images as book mockups instead of tablets (feedback 2026-12-12).
 */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_book_images_v3' ) || ! function_exists( 'wc_get_product_id_by_sku' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	foreach ( psl_starter_products() as $p ) {
		if ( 0 !== strpos( $p['img'], 'book-' ) && 'ola.webp' !== $p['img'] ) {
			continue;
		}
		$id = wc_get_product_id_by_sku( $p['sku'] );
		if ( ! $id ) {
			continue;
		}
		$img = psl_import_image( $p['img'], $p['name'] );
		if ( $img ) {
			$product = wc_get_product( $id );
			$product->set_image_id( $img );
			$product->save();
		}
	}
	update_option( 'psl_book_images_v3', 1 );
} );

/**
 * One-time: digital products and coaching packages can be bought once per order.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_sold_individually_v1' ) || ! function_exists( 'wc_get_product_id_by_sku' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	foreach ( psl_starter_products() as $p ) {
		$id = wc_get_product_id_by_sku( $p['sku'] );
		if ( $id ) {
			$product = wc_get_product( $id );
			$product->set_sold_individually( true );
			$product->save();
		}
	}
	update_option( 'psl_sold_individually_v1', 1 );
} );

/**
 * One-time: real numbers for the stats bar from Tomasz (2026-12-12) and switch it on.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_stats_v1' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	foreach ( psl_stats_defaults() as $i => $d ) {
		set_theme_mod( 'psl_stat' . $i . '_value', $d[0] );
		set_theme_mod( 'psl_stat' . $i . '_label', $d[1] );
	}
	set_theme_mod( 'psl_stats_on', true );
	update_option( 'psl_stats_v1', 1 );
} );

/**
 * One-time: single consultation package (149 zł) – Tomasz 2026-12-12.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_konsultacja_v1' ) || ! current_user_can( 'manage_options' ) || ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	$t   = get_term_by( 'slug', 'wspolpraca', 'product_cat' );
	$ids = array( 'wspolpraca' => $t ? (int) $t->term_id : 0 );
	foreach ( psl_starter_products() as $p ) {
		if ( 'PSL-KONSULTACJA' === $p['sku'] ) {
			psl_create_product( $p, $ids );
		}
	}
	update_option( 'psl_konsultacja_v1', 1 );
} );

/**
 * One-time: continuation package (129 zł) – Tomasz 2026-12-12.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_kontynuacja_v1' ) || ! current_user_can( 'manage_options' ) || ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	$t   = get_term_by( 'slug', 'wspolpraca', 'product_cat' );
	$ids = array( 'wspolpraca' => $t ? (int) $t->term_id : 0 );
	foreach ( psl_starter_products() as $p ) {
		if ( 'PSL-KONTYNUACJA' === $p['sku'] ) {
			psl_create_product( $p, $ids );
		}
	}
	update_option( 'psl_kontynuacja_v1', 1 );
} );

/**
 * One-time: „Kontynuacja” becomes the 129 zł option of the consultation tile (hidden from the catalogue).
 */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_kontynuacja_v2' ) || ! function_exists( 'wc_get_product_id_by_sku' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$id = wc_get_product_id_by_sku( 'PSL-KONTYNUACJA' );
	if ( $id ) {
		$p = wc_get_product( $id );
		$p->set_name( 'Konsultacja wyników badań i dobór suplementacji – kontynuacja' );
		$p->set_short_description( 'Kolejna konsultacja wyników badań i dobór ewentualnej suplementacji – dla osób po pierwszej konsultacji.' );
		$p->set_description( 'Kolejna konsultacja wyników badań i dobór ewentualnej suplementacji – dla osób po pierwszej konsultacji.' );
		$p->set_catalog_visibility( 'hidden' );
		$p->save();
	}
	update_option( 'psl_kontynuacja_v2', 1 );
} );

/**
 * One-time: customer registration on „Moje konto” and at checkout.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_registration_v1' ) || ! class_exists( 'WooCommerce' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
	update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'yes' );
	update_option( 'woocommerce_enable_checkout_login_reminder', 'yes' );
	update_option( 'woocommerce_registration_generate_username', 'yes' );
	update_option( 'woocommerce_registration_generate_password', 'no' );
	update_option( 'psl_registration_v1', 1 );
} );

/**
 * One-time: Polish privacy notes under the registration and checkout forms.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_privacy_texts_v2' ) || ! class_exists( 'WooCommerce' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	update_option( 'woocommerce_registration_privacy_policy_text', 'Twoje dane osobowe będą używane do obsługi Twojego konta i zamówień oraz w innych celach opisanych w dokumencie [privacy_policy].' );
	$checkout = (string) get_option( 'woocommerce_checkout_privacy_policy_text', '' );
	if ( '' === $checkout || false !== stripos( $checkout, 'Your personal data' ) || false !== strpos( $checkout, 'w naszej [privacy_policy]' ) ) {
		update_option( 'woocommerce_checkout_privacy_policy_text', 'Twoje dane osobowe będą używane do realizacji zamówienia, obsługi Twojej wizyty na stronie oraz w innych celach opisanych w dokumencie [privacy_policy].' );
	}
	update_option( 'psl_privacy_texts_v2', 1 );
} );

<?php
/**
 * Editable texts and photos of the pages (Wygląd → Dostosuj → „Teksty i zdjęcia na stronach”).
 *
 * @package psl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * All editable fields: key => [section, label, default, type].
 */
function psl_text_fields() {
	return array(
		'home_hero_title1' => array( 'home', 'Nagłówek – pierwsza linia', 'Poczuj się lekko', 'text' ),
		'home_hero_title2' => array( 'home', 'Nagłówek – druga linia', '– żyj w zgodzie ze sobą!', 'text' ),
		'home_hero_lead' => array( 'home', 'Tekst pod nagłówkiem', 'Pomagam w insulinooporności, Hashimoto i PCOS, wspieram w zmianie nawyków i pokazuję, że zdrowe odżywianie może być proste i przyjemne.', 'textarea' ),
		'home_hero_btn' => array( 'home', 'Przycisk (zielony)', 'Ebooki', 'text' ),
		'home_hero_link' => array( 'home', 'Link obok przycisku', 'Zobacz ofertę', 'text' ),
		'home_hero_img' => array( 'home', 'Zdjęcie w nagłówku', '', 'image' ),
		'home_benefit1' => array( 'home', 'Pasek korzyści – 1', 'Indywidualny
jadłospis', 'textarea' ),
		'home_benefit2' => array( 'home', 'Pasek korzyści – 2', 'Bez głodówek
i diet cud', 'textarea' ),
		'home_benefit3' => array( 'home', 'Pasek korzyści – 3', 'Stały kontakt
i wsparcie', 'textarea' ),
		'home_benefit4' => array( 'home', 'Pasek korzyści – 4', 'Analiza raportów
co 2 tygodnie', 'textarea' ),
		'home_about_title' => array( 'home', '„O mnie” – nagłówek', 'Aleksandra Łapanowska –
dlaczego warto mi zaufać?', 'textarea' ),
		'home_about_text' => array( 'home', '„O mnie” – tekst', 'O zdrowiu często myślimy dopiero wtedy, gdy zaczyna go brakować. A to, co jemy na co dzień, najbardziej wpływa na energię, samopoczucie i wyniki badań – i właśnie tu mogę Ci pomóc.', 'textarea' ),
		'home_about_img' => array( 'home', '„O mnie” – zdjęcie', '', 'image' ),
		'home_help_title' => array( 'home', '„Jak mogę Ci pomóc?” – nagłówek', 'Jak mogę Ci pomóc?', 'text' ),
		'home_help1_title' => array( 'home', 'Kafelek 1 – tytuł', 'Indywidualny jadłospis', 'text' ),
		'home_help1_text' => array( 'home', 'Kafelek 1 – tekst', '4-tygodniowy plan z listą zakupów i zamienników.', 'textarea' ),
		'home_help2_title' => array( 'home', 'Kafelek 2 – tytuł', 'Insulinooporność, Hashimoto, PCOS', 'text' ),
		'home_help2_text' => array( 'home', 'Kafelek 2 – tekst', 'Dieta dopasowana do wyników badań i samopoczucia.', 'textarea' ),
		'home_help3_title' => array( 'home', 'Kafelek 3 – tytuł', 'Pakiety współpracy', 'text' ),
		'home_help3_text' => array( 'home', 'Kafelek 3 – tekst', '1, 3 lub 6 miesięcy stałej opieki albo jednorazowa konsultacja wyników badań.', 'textarea' ),
		'home_duo1_title' => array( 'home', 'Blok „Współpraca” – nagłówek', 'Zadbajmy o Ciebie razem', 'text' ),
		'home_duo1_text' => array( 'home', 'Blok „Współpraca” – tekst', 'Indywidualny jadłospis, stały kontakt i analiza postępów – albo jednorazowa konsultacja wyników badań. Sprawdź, jak wygląda współpraca krok po kroku.', 'textarea' ),
		'home_duo1_img' => array( 'home', 'Blok „Współpraca” – grafika', '', 'image' ),
		'home_duo2_title' => array( 'home', 'Blok „Metamorfozy” – nagłówek', 'Prawdziwe historie, realne efekty', 'text' ),
		'home_duo2_text' => array( 'home', 'Blok „Metamorfozy” – tekst', 'Zobacz, jak zmiana nawyków wpłynęła na życie moich podopiecznych.', 'textarea' ),
		'home_ebook_img' => array( 'home', 'Baner e-booka – grafika (najlepiej PNG z przezroczystym tłem)', '', 'image' ),
		'home_blog_title' => array( 'home', 'Blog – nagłówek', 'Wiedza i proste przepisy', 'text' ),
		'coop_hero_title' => array( 'coop', 'Nagłówek', 'Świetnie trafiłaś!
W tym wszystkim Ci pomogę', 'textarea' ),
		'coop_hero_lead' => array( 'coop', 'Tekst pod nagłówkiem', 'Wprowadzimy dietę z deficytem kalorycznym, dzięki czemu raz na zawsze zredukujesz swoją masę ciała. W jadłospisie umieszczę szybkie i proste posiłki, które możesz przygotować nawet na kilka dni do przodu. Efektem będzie lepsze samopoczucie i poprawa wyników badań, np. stężenia insuliny.', 'textarea' ),
		'coop_hero_img' => array( 'coop', 'Zdjęcie w nagłówku', '', 'image' ),
		'coop_steps_title' => array( 'coop', '„Krok po kroku” – nagłówek', 'Jak będzie wyglądać nasza współpraca?', 'text' ),
		'coop_step1_title' => array( 'coop', 'Krok 1 – tytuł', 'Uzupełniasz ankietę', 'text' ),
		'coop_step1_text' => array( 'coop', 'Krok 1 – tekst', 'Po opłaceniu współpracy otrzymujesz dostęp do wywiadu żywieniowego online, dzięki któremu wiem dokładnie, na co chorujesz, jak wygląda Twój tryb życia oraz jakie produkty i posiłki lubisz.', 'textarea' ),
		'coop_step2_title' => array( 'coop', 'Krok 2 – tytuł', 'Kontaktujemy się online', 'text' ),
		'coop_step2_text' => array( 'coop', 'Krok 2 – tekst', 'Podczas rozmowy ustalamy wspólne cele i dokładnie dowiaduję się, co lubisz, a czego absolutnie nie chcesz mieć w jadłospisie. Na koniec ustalamy 1–2 małe nawyki, które wprowadzasz od kolejnego dnia.', 'textarea' ),
		'coop_step3_title' => array( 'coop', 'Krok 3 – tytuł', 'Otrzymujesz jadłospis', 'text' ),
		'coop_step3_text' => array( 'coop', 'Krok 3 – tekst', 'W ciągu 7 dni wysyłam Ci zalecenia żywieniowe oraz spersonalizowany 4-tygodniowy jadłospis z dokładnymi przepisami, listą zamienników oraz listą zakupów na cały tydzień.', 'textarea' ),
		'coop_step4_title' => array( 'coop', 'Krok 4 – tytuł', 'Uzupełniasz raporty', 'text' ),
		'coop_step4_text' => array( 'coop', 'Krok 4 – tekst', 'Po każdym tygodniu uzupełniasz raport, w którym opisujesz, jak zmieniła się Twoja masa ciała i wymiary. Dzięki temu dokładnie wiemy, czy wszystko idzie zgodnie z planem.', 'textarea' ),
		'coop_step5_title' => array( 'coop', 'Krok 5 – tytuł', 'Wymieniasz posiłki', 'text' ),
		'coop_step5_text' => array( 'coop', 'Krok 5 – tekst', 'Co 14 dni wymieniam posiłki, które Ci się znudziły albo które chcesz zmienić lub dodać.', 'textarea' ),
		'coop_step6_title' => array( 'coop', 'Krok 6 – tytuł', 'Stały kontakt', 'text' ),
		'coop_step6_text' => array( 'coop', 'Krok 6 – tekst', 'Przez cały czas mamy kontakt na dowolnym komunikatorze, dzięki czemu możesz pytać o wszystko i zawsze otrzymasz odpowiedź.', 'textarea' ),
		'coop_yes_title' => array( 'coop', '„Pomagam” – nagłówek', 'Pomagam osobom z', 'text' ),
		'coop_yes_list' => array( 'coop', '„Pomagam” – lista (każda pozycja w nowej linii)', 'nadwagą / otyłością lub zbędnymi kilogramami
insulinoopornością
niedoczynnością tarczycy / Hashimoto
zespołem policystycznych jajników (PCOS)', 'textarea' ),
		'coop_no_title' => array( 'coop', '„Nie podejmuję” – nagłówek', 'Nie podejmuję współpracy z', 'text' ),
		'coop_no_list' => array( 'coop', '„Nie podejmuję” – lista (każda pozycja w nowej linii)', 'osobami z ciężkimi zaburzeniami odżywiania
osobami z dną moczanową
pacjentami onkologicznymi', 'textarea' ),
		'coop_offer_title' => array( 'coop', 'Pakiety – nagłówek', 'Wybierz pakiet dla siebie', 'text' ),
		'coop_pack_base' => array( 'coop', 'Pakiety – co zawiera każdy pakiet (każda pozycja w nowej linii)', "Wywiad żywieniowy w formie ankiety online\nIndywidualny 4-tygodniowy jadłospis\nStały kontakt\nZalecenia żywieniowe\nLista zakupów\nLista zamienników\nWymiana posiłków, które Ci się znudziły (co 14 dni)\nAnaliza raportów co dwa tygodnie\nDostęp do aplikacji", 'textarea' ),
		'coop_pack_extra' => array( 'coop', 'Pakiety 3 i 6 mies. – dodatkowo (każda pozycja w nowej linii)', "Autorski e-book", 'textarea' ),
		'coop_consult_title' => array( 'coop', 'Konsultacja – nazwa', 'Konsultacja wyników badań i dobór suplementacji', 'text' ),
		'coop_consult_lead' => array( 'coop', 'Konsultacja – opis', 'Bez długiej współpracy – omówimy Twoje wyniki i dobierzemy to, czego naprawdę potrzebujesz.', 'textarea' ),
		'coop_consult_list' => array( 'coop', 'Konsultacja – co zawiera (każda pozycja w nowej linii)', "Konsultacja wyników badań\nDobór ewentualnej suplementacji", 'textarea' ),
		'about_title' => array( 'about', 'Nagłówek', 'Aleksandra Łapanowska', 'text' ),
		'about_text' => array( 'about', 'Tekst (pusta linia = nowy akapit)', 'O zdrowiu myślimy dopiero wtedy, gdy zaczyna go brakować. Jestem dietetyczką, która naprawdę żyje tym, co mówi – bez ściemy i bez cudownych diet. Pokazuję, jak krok po kroku odzyskać energię, dobre samopoczucie i równowagę. Zadbajmy o Ciebie, zanim zmusi Cię do tego życie.', 'textarea' ),
		'about_img' => array( 'about', 'Zdjęcie', '', 'image' ),
		'meta_title' => array( 'common', 'Metamorfozy – nagłówek', 'Efekty moich podopiecznych', 'text' ),
		'metapage_title' => array( 'metapage', 'Nagłówek', 'Prawdziwe historie, realne efekty', 'textarea' ),
		'metapage_lead' => array( 'metapage', 'Tekst pod nagłówkiem', 'Za każdą zmianą stoi konkretna osoba i jej droga. Poznaj historie moich podopiecznych.', 'textarea' ),
		'metapage_cta' => array( 'metapage', 'Zachęta na dole strony', 'Chcesz napisać swoją historię?', 'text' ),
		'opinions_title' => array( 'common', 'Opinie – nagłówek', 'Co mówią moje podopieczne?', 'text' ),
		'opinions_note' => array( 'common', 'Opinie – skąd pochodzą (informacja wymagana przepisami)', 'Publikuję opinie, które podopieczne przesłały mi po współpracy, za ich zgodą. Nie są one weryfikowane przez zewnętrzny serwis.', 'textarea' ),
		'faq_title' => array( 'common', 'FAQ – nagłówek', 'Najczęściej zadawane pytania', 'text' ),
		'kontakt_title' => array( 'other', 'Kontakt – nagłówek', 'Porozmawiajmy', 'text' ),
		'kontakt_lead' => array( 'other', 'Kontakt – tekst pod nagłówkiem', 'Masz pytanie o współpracę, jadłospis albo e-booka? Napisz do mnie – odpowiadam na każdą wiadomość, zwykle w ciągu 1–2 dni roboczych.', 'textarea' ),
		'kontakt_img' => array( 'other', 'Kontakt – zdjęcie obok nagłówka', '', 'image' ),
		'blog_title' => array( 'other', 'Blog – nagłówek', 'Wiedza, która wspiera na co dzień', 'text' ),
		'blog_lead' => array( 'other', 'Blog – tekst pod nagłówkiem', 'Praktyczne porady, proste przepisy i inspiracje do zdrowego życia.', 'textarea' ),
		'shop_title' => array( 'other', 'Sklep – nagłówek', 'E-booki i gotowe jadłospisy', 'text' ),
		'shop_lead' => array( 'other', 'Sklep – tekst pod nagłówkiem', 'Sprawdzone materiały, które pomogą Ci jeść zdrowo, smacznie i bez zgadywania. Pliki PDF dostaniesz w e-mailu i w Moim koncie po zaksięgowaniu wpłaty.', 'textarea' ),
		'shop_ebooks_title' => array( 'other', 'Sklep – nagłówek listy „Ebooki dietetyczne”', 'E-booki i pakiety jadłospisów', 'text' ),
		'shop_diets_title' => array( 'other', 'Sklep – nagłówek listy „Gotowe diety”', 'Gotowe diety na każdą okazję', 'text' ),
		'contact_title' => array( 'common', 'Formularz – nagłówek', 'Masz pytania? Skontaktuj się ze mną!', 'text' ),
		'contact_lead' => array( 'common', 'Formularz – tekst', 'Chętnie pomogę i odpowiem na wszystkie pytania.', 'text' ),
	);
}

/**
 * Sections of the panel: id => [title, page slug for the live preview].
 */
function psl_text_sections() {
	return array(
		'home'   => array( 'Strona główna', '' ),
		'coop'   => array( 'Współpraca', 'wspolpraca' ),
		'metapage' => array( 'Metamorfozy – podstrona', 'metamorfozy' ),
		'about'  => array( 'O mnie', 'o-mnie' ),
		'common' => array( 'Nagłówki wspólnych sekcji', 'wspolpraca' ),
		'other'  => array( 'Kontakt, blog i sklep – nagłówki', 'kontakt' ),
	);
}

/**
 * Pola, bez których strona wyglądałaby na zepsutą (albo wymagane prawem): puste = tekst domyślny.
 * Każde inne pole po wyczyszczeniu znika ze strony.
 */
function psl_text_required() {
	return array( 'home_hero_title1', 'home_hero_btn', 'home_hero_link', 'coop_hero_title', 'coop_consult_title', 'about_title', 'metapage_title', 'kontakt_title', 'blog_title', 'shop_title', 'opinions_note' );
}

/**
 * Raw text value (saved or default).
 */
function psl_t_raw( $key ) {
	$f = psl_text_fields();
	$d = isset( $f[ $key ] ) ? $f[ $key ][2] : '';
	$v = get_theme_mod( 'psl_txt_' . $key, $d );
	return '' === trim( (string) $v ) && in_array( $key, psl_text_required(), true ) ? $d : (string) $v;
}

/**
 * Escaped text, new lines become <br>.
 */
function psl_t( $key ) {
	$html = nl2br( esc_html( trim( psl_t_raw( $key ) ) ), false );
	// Enter w środku zdania (dalej mała litera) ma łamać wiersz tylko na dużym ekranie.
	return preg_replace( '/<br>(\s*)(?=\p{Ll})/u', '<br class="soft">$1', $html );
}

/**
 * Paragraphs from a textarea (blank line or new line = new paragraph).
 */
function psl_t_paras( $key ) {
	$out = '';
	foreach ( preg_split( '/(?:\r\n|\r|\n)+/', trim( psl_t_raw( $key ) ) ) as $p ) {
		if ( '' !== trim( $p ) ) {
			$out .= '<p>' . esc_html( trim( $p ) ) . '</p>';
		}
	}
	return $out;
}

/**
 * List items from a textarea (one per line).
 */
function psl_t_list( $key ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', psl_t_raw( $key ) ) ) ) );
}

/**
 * Image chosen in the panel (attachment URL) or the theme default file.
 */
function psl_t_img( $key, $fallback ) {
	$id = (int) get_theme_mod( 'psl_txt_' . $key, 0 );
	if ( $id ) {
		$url = wp_get_attachment_image_url( $id, 'large' );
		if ( $url ) {
			return esc_url( $url );
		}
	}
	return psl_img( $fallback );
}

/**
 * Opis zdjęcia (alt): dla własnego zdjęcia tekst alternatywny z biblioteki, dla domyślnego – z motywu.
 */
function psl_t_img_alt( $key, $default ) {
	$id = (int) get_theme_mod( 'psl_txt_' . $key, 0 );
	return esc_attr( $id && wp_get_attachment_image_url( $id, 'large' ) ? (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) : $default );
}

function psl_t_img_custom( $key ) {
	return (int) get_theme_mod( 'psl_txt_' . $key, 0 ) > 0;
}

/**
 * Customizer panel.
 */
add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_panel( 'psl_texts', array(
		'title'       => 'Teksty i zdjęcia na stronach',
		'description' => 'Zmień teksty i zdjęcia – podgląd po prawej odświeża się sam. Gdy wyczyścisz pole, ten tekst zniknie ze strony. Na koniec kliknij „Opublikuj” u góry.',
		'priority'    => 1,
	) );
	$i = 0;
	foreach ( psl_text_sections() as $id => $s ) {
		$wp_customize->add_section( 'psl_txt_' . $id, array(
			'title'    => $s[0],
			'panel'    => 'psl_texts',
			'priority' => ++$i,
		) );
	}
	foreach ( psl_text_fields() as $key => $f ) {
		$setting = 'psl_txt_' . $key;
		if ( 'image' === $f[3] ) {
			$wp_customize->add_setting( $setting, array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
			$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $setting, array(
				'label'       => $f[1],
				'description' => 'Bez wybranego zdjęcia zostaje obecne.',
				'section'     => 'psl_txt_' . $f[0],
				'mime_type'   => 'image',
			) ) );
			continue;
		}
		$wp_customize->add_setting( $setting, array(
			'default'           => $f[2],
			'sanitize_callback' => 'textarea' === $f[3] ? 'sanitize_textarea_field' : 'sanitize_text_field',
		) );
		$wp_customize->add_control( $setting, array(
			'label'       => $f[1],
			'description' => in_array( $key, psl_text_required(), true ) ? 'Puste pole = wróci tekst domyślny.' : '',
			'section'     => 'psl_txt_' . $f[0],
			'type'        => $f[3],
		) );
	}
	// Existing theme sections go into the same panel.
	foreach ( array( 'psl_stats' => 5, 'psl_story' => 6, 'psl_contact' => 7 ) as $sec => $prio ) {
		$section = $wp_customize->get_section( $sec );
		if ( $section ) {
			$section->panel    = 'psl_texts';
			$section->priority = $prio + 1;
		}
	}
}, 20 );

/**
 * When a section opens, show the matching page in the preview.
 */
add_action( 'customize_controls_print_footer_scripts', function () {
	$map = array();
	foreach ( psl_text_sections() as $id => $s ) {
		$map[ 'psl_txt_' . $id ] = $s[1] ? psl_page_url( $s[1] ) : home_url( '/' );
	}
	$map['psl_stats'] = home_url( '/' );
	$map['psl_story'] = psl_page_url( 'o-mnie' );
	?>
	<script>
	( function ( api ) {
		var map = <?php echo wp_json_encode( $map ); ?>;
		api.bind( 'ready', function () {
			Object.keys( map ).forEach( function ( id ) {
				api.section( id, function ( section ) {
					section.expanded.bind( function ( open ) {
						if ( open && api.previewer.previewUrl() !== map[ id ] ) {
							api.previewer.previewUrl.set( map[ id ] );
						}
					} );
				} );
			} );
		} );
	} )( wp.customize );
	</script>
	<?php
} );

<?php
/**
 * Uwagi Oli z 30.12.2026: certyfikaty z panelu, podstrona Metamorfozy,
 * kontynuacja konsultacji wielokrotnego zakupu, wiadomość po zakupie.
 *
 * @package psl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Wynik w jednym formacie: „-15kg”, „15” → „−15 kg”.
 */
function psl_result( $value, $unit ) {
	$v = trim( preg_replace( '/\s*' . $unit . '\.?\s*$/iu', '', trim( (string) $value ) ) );
	if ( preg_match( '/^[-–−]?\s*(\d+(?:[.,]\d+)?)$/u', $v, $n ) ) {
		return '−' . $n[1] . ' ' . $unit;
	}
	return trim( (string) $value );
}

/* ---------------------------------------------------------------
 * Certyfikaty (O mnie) – dodawane z panelu.
 * ------------------------------------------------------------- */
add_action( 'init', function () {
	register_post_type( 'psl_cert', array(
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => false,
		'exclude_from_search' => true,
		'capability_type'     => 'post',
		'map_meta_cap'        => true,
		'menu_icon'           => 'dashicons-awards',
		'menu_position'       => 29,
		'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
		'labels'              => array(
			'name'                  => 'Certyfikaty',
			'singular_name'         => 'Certyfikat',
			'menu_name'             => 'Certyfikaty',
			'add_new'               => 'Dodaj certyfikat',
			'add_new_item'          => 'Dodaj certyfikat',
			'edit_item'             => 'Edytuj certyfikat',
			'new_item'              => 'Nowy certyfikat',
			'search_items'          => 'Szukaj certyfikatów',
			'not_found'             => 'Brak certyfikatów',
			'not_found_in_trash'    => 'Brak certyfikatów w koszu',
			'all_items'             => 'Wszystkie certyfikaty',
			'featured_image'        => 'Zdjęcie certyfikatu',
			'set_featured_image'    => 'Wybierz zdjęcie certyfikatu',
			'remove_featured_image' => 'Usuń zdjęcie',
			'use_featured_image'    => 'Użyj tego zdjęcia',
		),
	) );
} );

function psl_default_certs() {
	return array(
		'Ministerstwo Zdrowia'   => 'cert-mz.webp',
		'Uniwersytet Warszawski' => 'cert-uw.webp',
		'Vizja University'       => 'cert-vizja.webp',
	);
}

/**
 * Certyfikaty: [title, url, full (link do dużego zdjęcia albo '')].
 */
function psl_certs() {
	$out = array();
	if ( ! get_option( 'psl_certs_seeded_v1' ) ) {
		foreach ( psl_default_certs() as $title => $file ) {
			$out[] = array( 'title' => $title, 'url' => psl_img( $file ), 'full' => '' );
		}
		return $out;
	}
	foreach ( psl_items( 'psl_cert' ) as $p ) {
		$id  = (int) get_post_thumbnail_id( $p );
		$src = $id ? wp_get_attachment_image_src( $id, 'medium_large' ) : false;
		if ( ! $src ) {
			continue;
		}
		// Znaki uczelni zostają małymi kafelkami; skany dyplomów są większe i można je powiększyć.
		$is_logo = '1' === get_post_meta( $p->ID, '_psl_logo', true );
		$out[]   = array( 'title' => get_the_title( $p ), 'url' => $src[0], 'full' => $is_logo ? '' : wp_get_attachment_image_url( $id, 'full' ) );
	}
	return $out;
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'psl_cert_box', 'Wygląd na stronie', function ( $post ) {
		wp_nonce_field( 'psl_cert_save', 'psl_cert_nonce' );
		echo '<label><input type="checkbox" name="psl_logo" value="1"' . checked( '1', get_post_meta( $post->ID, '_psl_logo', true ), false ) . '> To jest samo logo uczelni lub instytucji (mały kafelek, bez powiększania)</label>';
	}, 'psl_cert', 'normal', 'high' );
} );
add_action( 'save_post_psl_cert', function ( $post_id ) {
	if ( ! isset( $_POST['psl_cert_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['psl_cert_nonce'] ), 'psl_cert_save' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_psl_logo', empty( $_POST['psl_logo'] ) ? '0' : '1' );
} );
add_action( 'edit_form_after_title', function ( $post ) {
	if ( 'psl_cert' === $post->post_type ) {
		echo '<p class="psl-hint">W tytule wpisz nazwę certyfikatu lub kursu. Po prawej, w ramce „Zdjęcie certyfikatu”, wybierz skan albo zdjęcie i kliknij „Opublikuj”. Bez zdjęcia certyfikat się nie wyświetli. Kolejność ustawisz w polu „Kolejność”.</p>';
	}
} );
add_filter( 'manage_psl_cert_posts_columns', function ( $cols ) {
	return array( 'cb' => $cols['cb'], 'psl_img' => 'Zdjęcie', 'title' => 'Nazwa', 'menu_order' => 'Kolejność' );
} );
add_action( 'manage_psl_cert_posts_custom_column', function ( $col, $id ) {
	if ( 'psl_img' === $col ) {
		echo get_the_post_thumbnail( $id, array( 60, 60 ), array( 'style' => 'width:60px;height:60px;object-fit:contain' ) ); // phpcs:ignore
	} elseif ( 'menu_order' === $col ) {
		echo (int) get_post_field( 'menu_order', $id );
	}
}, 10, 2 );

add_action( 'admin_init', function () {
	if ( get_option( 'psl_certs_seeded_v1' ) || ! current_user_can( 'manage_options' ) || ! function_exists( 'psl_import_image' ) ) {
		return;
	}
	$i = 0;
	foreach ( psl_default_certs() as $title => $file ) {
		$id = wp_insert_post( array( 'post_type' => 'psl_cert', 'post_status' => 'publish', 'post_title' => $title, 'menu_order' => ++$i ) );
		if ( $id && ! is_wp_error( $id ) ) {
			set_post_thumbnail( $id, psl_import_image( $file, $title ) );
			update_post_meta( $id, '_psl_logo', '1' );
		}
	}
	update_option( 'psl_certs_seeded_v1', 1 );
} );

/* ---------------------------------------------------------------
 * Podstrona „Metamorfozy” + pozycja w menu (po „Współpraca”).
 * ------------------------------------------------------------- */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_meta_page_v1' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$page = psl_ensure_page( 'metamorfozy', 'Metamorfozy' );
	$loc  = get_nav_menu_locations();
	$menu = ! empty( $loc['primary'] ) ? (int) $loc['primary'] : 0;
	if ( $page && $menu ) {
		$items = (array) wp_get_nav_menu_items( $menu );
		$coop  = get_page_by_path( 'wspolpraca' );
		$pos   = 0;
		$has   = false;
		foreach ( $items as $it ) {
			$has = $has || (int) $it->object_id === (int) $page;
			if ( $coop && (int) $it->object_id === (int) $coop->ID ) {
				$pos = (int) $it->menu_order;
			}
		}
		if ( ! $has ) {
			if ( $pos ) {
				foreach ( $items as $it ) {
					if ( (int) $it->menu_order > $pos ) {
						wp_update_post( array( 'ID' => $it->ID, 'menu_order' => (int) $it->menu_order + 1 ) );
					}
				}
			}
			wp_update_nav_menu_item( $menu, 0, array(
				'menu-item-title'     => 'Metamorfozy',
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-position'  => $pos ? $pos + 1 : count( $items ) + 1,
			) );
		}
	}
	update_option( 'psl_meta_page_v1', 1 );
} );

/* ---------------------------------------------------------------
 * Konsultacja – kontynuacja: w trakcie współpracy, dowolną liczbę razy.
 * ------------------------------------------------------------- */
add_filter( 'woocommerce_is_sold_individually', function ( $single, $product ) {
	return $product && 'PSL-KONTYNUACJA' === $product->get_sku() ? false : $single;
}, 20, 2 );

add_action( 'admin_init', function () {
	if ( get_option( 'psl_kontynuacja_v3' ) || ! function_exists( 'wc_get_product_id_by_sku' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$id = wc_get_product_id_by_sku( 'PSL-KONTYNUACJA' );
	if ( $id ) {
		$p   = wc_get_product( $id );
		$old = 'Kolejna konsultacja wyników badań i dobór ewentualnej suplementacji – dla osób po pierwszej konsultacji.';
		$new = 'Kolejna konsultacja wyników badań i dobór ewentualnej suplementacji w trakcie współpracy. Możesz z niej korzystać wielokrotnie – cena dotyczy jednej konsultacji.';
		if ( $old === trim( wp_strip_all_tags( $p->get_short_description() ) ) ) {
			$p->set_short_description( $new );
		}
		if ( $old === trim( wp_strip_all_tags( $p->get_description() ) ) ) {
			$p->set_description( $new );
		}
		$p->save();
	}
	update_option( 'psl_kontynuacja_v3', 1 );
} );

/* ---------------------------------------------------------------
 * Automatyczne e-maile: własna wiadomość po zakupie przy każdym produkcie.
 * ------------------------------------------------------------- */
add_action( 'woocommerce_product_options_general_product_data', function () {
	woocommerce_wp_textarea_input( array(
		'id'          => '_psl_after_purchase',
		'label'       => 'Wiadomość po zakupie',
		'placeholder' => 'np. Dziękuję za zakup! Zacznij od strony 5…',
		'description' => 'Ten tekst klientka dostanie automatycznie w e-mailu po opłaceniu zamówienia. Puste pole = wiadomość domyślna.',
		'rows'        => 4,
		'style'       => 'height:96px',
	) );
} );
add_action( 'woocommerce_admin_process_product_object', function ( $product ) {
	if ( isset( $_POST['_psl_after_purchase'] ) ) { // phpcs:ignore
		$product->update_meta_data( '_psl_after_purchase', sanitize_textarea_field( wp_unslash( $_POST['_psl_after_purchase'] ) ) ); // phpcs:ignore
	}
} );

/**
 * Czy produkt ma plik do pobrania?
 */
function psl_has_file( $product ) {
	return $product->is_downloadable() && count( $product->get_downloads() ) > 0;
}

function psl_after_purchase_text( $product, $email_id = '' ) {
	$own = trim( (string) $product->get_meta( '_psl_after_purchase' ) );
	if ( '' !== $own ) {
		return $own;
	}
	if ( psl_is_ebook( $product ) ) {
		if ( ! psl_has_file( $product ) ) {
			return 'Plik PDF wyślę Ci w osobnym e-mailu.';
		}
		$where = 'customer_completed_order' === $email_id ? 'Plik PDF pobierzesz z linku w tym e-mailu.' : 'Wkrótce dostaniesz kolejny e-mail z linkiem do pliku PDF.';
		return $where . ' Jeśli masz konto, znajdziesz go też w zakładce „Moje e-booki (PDF)”. Życzę Ci smacznego i przyjemnej lektury!';
	}
	if ( has_term( 'wspolpraca', 'product_cat', $product->get_id() ) ) {
		return 'Cieszę się, że zaczynamy! W ciągu 2 dni roboczych napiszę do Ciebie, żeby ustalić kolejne kroki.';
	}
	return '';
}

add_action( 'woocommerce_email_before_order_table', function ( $order, $sent_to_admin, $plain_text, $email = null ) {
	$id = $email && isset( $email->id ) ? $email->id : '';
	if ( $sent_to_admin || ! in_array( $id, array( 'customer_on_hold_order', 'customer_processing_order', 'customer_completed_order' ), true ) ) {
		return;
	}
	$blocks = array();
	if ( 'customer_on_hold_order' === $id ) {
		$blocks[] = array( 'Co dalej?', 'Opłać zamówienie przelewem i wpisz w tytule numer ' . $order->get_order_number() . '. Gdy zobaczę wpłatę na koncie, dostaniesz kolejny e-mail: z plikami do pobrania albo z informacją o początku współpracy.' );
	} else {
		foreach ( $order->get_items() as $item ) {
			$p = $item->get_product();
			$t = $p ? psl_after_purchase_text( $p, $id ) : '';
			if ( '' !== $t ) {
				$blocks[] = array( $item->get_name(), $t );
			}
		}
	}
	foreach ( $blocks as $b ) {
		if ( $plain_text ) {
			echo esc_html( $b[0] ) . "\n" . esc_html( $b[1] ) . "\n\n";
		} else {
			echo '<div style="margin:0 0 20px;padding:14px 18px;background:#F3EADC;border-radius:10px"><strong>' . esc_html( $b[0] ) . '</strong><br>' . nl2br( esc_html( $b[1] ) ) . '</div>';
		}
	}
}, 5, 4 );

/**
 * Jednorazowo: polskie, osobiste tematy i nagłówki e-maili (tylko tam, gdzie nikt nic nie wpisał).
 */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_emails_v1' ) || ! class_exists( 'WooCommerce' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$bye   = 'Masz pytania? Po prostu odpisz na tego e-maila. Aleksandra, Poczuj się lekko';
	$mails = array(
		'customer_on_hold_order'    => array( 'Dziękuję za zamówienie nr {order_number} – dane do płatności', 'Dziękuję za zamówienie!' ),
		'customer_processing_order' => array( 'Mam Twoją wpłatę – zamówienie nr {order_number}', 'Płatność dotarła, dziękuję!' ),
		'customer_completed_order'  => array( 'Twoje zamówienie nr {order_number} jest gotowe', 'Wszystko gotowe!' ),
	);
	foreach ( $mails as $id => $m ) {
		$key = 'woocommerce_' . $id . '_settings';
		$s   = (array) get_option( $key, array() );
		foreach ( array( 'subject' => $m[0], 'heading' => $m[1], 'additional_content' => $bye ) as $k => $v ) {
			if ( empty( $s[ $k ] ) ) {
				$s[ $k ] = $v;
			}
		}
		update_option( $key, $s );
	}
	update_option( 'psl_emails_v1', 1 );
} );

/**
 * Metody płatności do stopki – same się zaktualizują po włączeniu płatności online.
 */
function psl_payment_methods_label() {
	$names = array();
	if ( function_exists( 'WC' ) && WC()->payment_gateways() ) {
		foreach ( WC()->payment_gateways()->payment_gateways() as $g ) {
			if ( 'yes' === $g->enabled ) {
				$names[] = wp_strip_all_tags( $g->get_title() );
			}
		}
	}
	return $names ? implode( ', ', array_unique( $names ) ) : 'Przelew tradycyjny';
}

/* ---------------------------------------------------------------
 * Menu „Metamorfozy”: skróty do tekstów podstrony i historii Oli.
 * ------------------------------------------------------------- */
add_action( 'admin_menu', function () {
	$parent = 'edit.php?post_type=psl_meta';
	add_submenu_page( $parent, 'Nagłówki podstrony', 'Nagłówki podstrony', 'edit_theme_options', 'customize.php?autofocus[section]=psl_txt_metapage' );
	add_submenu_page( $parent, 'Moja przemiana', 'Moja przemiana (O mnie)', 'edit_theme_options', 'customize.php?autofocus[section]=psl_story' );
}, 20 );

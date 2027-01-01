<?php
/**
 * Prosty panel administratora dla Oli: kafelki na pulpicie, uporządkowane menu,
 * ukryte zbędne elementy. Przełącznik „Pełny panel / Prosty panel” na górnym pasku.
 *
 * @package psl
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is the simple mode active for the current user?
 */
function psl_simple_admin() {
	if ( ! is_user_logged_in() || ! current_user_can( 'edit_posts' ) ) {
		return false;
	}
	return '1' !== get_user_meta( get_current_user_id(), 'psl_full_admin', true );
}

/**
 * Link to the Customizer section/panel.
 */
function psl_customize_link( $type, $id, $preview = '' ) {
	$args = array( 'autofocus[' . $type . ']' => $id );
	if ( $preview ) {
		$args['url'] = $preview;
	}
	return add_query_arg( $args, admin_url( 'customize.php' ) );
}

/**
 * Link to the orders list (HPOS or legacy).
 */
function psl_orders_url() {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\OrderUtil' ) && \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled() ) {
		return admin_url( 'admin.php?page=wc-orders' );
	}
	return admin_url( 'edit.php?post_type=shop_order' );
}

/* ---------------------------------------------------------------
 * Toggle simple/full mode.
 * ------------------------------------------------------------- */
add_action( 'admin_init', function () {
	if ( empty( $_GET['psl_admin_mode'] ) || ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	check_admin_referer( 'psl_admin_mode' );
	$full = 'full' === $_GET['psl_admin_mode'] ? '1' : '0';
	update_user_meta( get_current_user_id(), 'psl_full_admin', $full );
	wp_safe_redirect( admin_url() );
	exit;
} );

add_action( 'admin_bar_menu', function ( $bar ) {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	$simple = psl_simple_admin();
	$bar->add_node( array(
		'id'     => 'psl-admin-mode',
		'parent' => 'top-secondary',
		'title'  => $simple ? 'Pokaż pełny panel' : 'Wróć do prostego panelu',
		'href'   => wp_nonce_url( admin_url( '?psl_admin_mode=' . ( $simple ? 'full' : 'simple' ) ), 'psl_admin_mode' ),
		'meta'   => array( 'class' => 'psl-mode-toggle' ),
	) );
	if ( $simple ) {
		foreach ( array( 'wp-logo', 'comments', 'updates', 'customize', 'search', 'hostinger_admin_bar', 'hostinger-admin-bar', 'litespeed-menu', 'new-psl_meta', 'new-psl_opinion', 'new-psl_faq', 'new-psl_cert', 'new-user', 'new-media' ) as $id ) {
			$bar->remove_node( $id );
		}
		if ( ! is_admin() ) {
			$bar->add_node( array(
				'id'    => 'psl-panel',
				'title' => 'Panel strony',
				'href'  => admin_url(),
			) );
		}
	}
}, 999 );

/* ---------------------------------------------------------------
 * Menu: only what Ola needs, in a clear order.
 * ------------------------------------------------------------- */
add_action( 'admin_menu', function () {
	if ( ! psl_simple_admin() ) {
		return;
	}
	global $menu, $submenu;

	add_menu_page( 'Teksty i zdjęcia', 'Teksty i zdjęcia', 'edit_theme_options', 'customize.php?autofocus[panel]=psl_texts', '', 'dashicons-edit-page', 3 );

	$keep = array(
		'index.php',
		'edit.php',
		'edit.php?post_type=page',
		'edit.php?post_type=product',
		'woocommerce',
		'customize.php?autofocus[panel]=psl_texts',
		'edit.php?post_type=psl_opinion',
		'edit.php?post_type=psl_meta',
		'edit.php?post_type=psl_faq',
		'edit.php?post_type=psl_cert',
		'edit.php?post_type=psl_message',
		'upload.php',
	);
	foreach ( (array) $menu as $pos => $item ) {
		if ( empty( $item[2] ) || ! in_array( $item[2], $keep, true ) ) {
			unset( $menu[ $pos ] );
		}
	}

	// Rename and trim submenus.
	foreach ( $menu as $pos => $item ) {
		if ( 'woocommerce' === $item[2] ) {
			$menu[ $pos ][0] = 'Zamówienia';
			$menu[ $pos ][6] = 'dashicons-cart';
		}
		if ( 'edit.php' === $item[2] ) {
			$menu[ $pos ][0] = 'Blog';
		}
	}
	if ( isset( $submenu['woocommerce'] ) ) {
		$orders_slug = 'admin.php?page=wc-orders' === str_replace( admin_url(), '', psl_orders_url() ) ? 'wc-orders' : 'edit.php?post_type=shop_order';
		// Otwarta właśnie strona musi zostać w menu, inaczej WordPress zwraca 404 (np. ustawienia płatności, powrót ze Stripe).
		$current = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		foreach ( $submenu['woocommerce'] as $k => $sub ) {
			if ( ! in_array( $sub[2], array( 'wc-orders', 'edit.php?post_type=shop_order', $orders_slug, $current ), true ) ) {
				unset( $submenu['woocommerce'][ $k ] );
			}
		}
		$submenu['woocommerce'] = array_values( $submenu['woocommerce'] );
	}
	$trim = array(
		'edit.php'                   => array( 'edit.php', 'post-new.php', 'edit-tags.php?taxonomy=category' ),
		'edit.php?post_type=product' => array( 'edit.php?post_type=product', 'post-new.php?post_type=product', 'edit-tags.php?taxonomy=product_cat&amp;post_type=product', 'edit-tags.php?taxonomy=product_cat&post_type=product' ),
		'edit.php?post_type=page'    => array( 'edit.php?post_type=page' ),
		'upload.php'                 => array( 'upload.php', 'media-new.php' ),
	);
	foreach ( $trim as $parent => $allowed ) {
		if ( empty( $submenu[ $parent ] ) ) {
			continue;
		}
		foreach ( $submenu[ $parent ] as $k => $sub ) {
			if ( ! in_array( $sub[2], $allowed, true ) ) {
				unset( $submenu[ $parent ][ $k ] );
			}
		}
	}
}, 9999 );

add_filter( 'custom_menu_order', function ( $on ) {
	return psl_simple_admin() ? true : $on;
} );
add_filter( 'menu_order', function ( $order ) {
	if ( ! psl_simple_admin() ) {
		return $order;
	}
	$want = array(
		'index.php',
		'edit.php?post_type=product',
		'woocommerce',
		'edit.php',
		'customize.php?autofocus[panel]=psl_texts',
		'edit.php?post_type=psl_opinion',
		'edit.php?post_type=psl_meta',
		'edit.php?post_type=psl_faq',
		'edit.php?post_type=psl_cert',
		'edit.php?post_type=psl_message',
		'edit.php?post_type=page',
		'upload.php',
	);
	return array_merge( array_values( array_intersect( $want, $order ) ), array_values( array_diff( $order, $want ) ) );
}, 9999 );

/* ---------------------------------------------------------------
 * Dashboard with big tiles.
 * ------------------------------------------------------------- */
add_action( 'wp_dashboard_setup', function () {
	if ( ! psl_simple_admin() ) {
		return;
	}
	global $wp_meta_boxes;
	$wp_meta_boxes['dashboard'] = array();
	remove_action( 'welcome_panel', 'wp_welcome_panel' );
	wp_add_dashboard_widget( 'psl_tiles', 'Witaj w panelu strony „Poczuj się lekko”', 'psl_dashboard_tiles' );
}, 9999 );

add_filter( 'get_user_option_screen_layout_dashboard', function ( $v ) {
	return psl_simple_admin() ? 1 : $v;
} );

/**
 * Count helper.
 */
function psl_count_posts( $type, $status = 'publish' ) {
	$c = wp_count_posts( $type );
	return isset( $c->$status ) ? (int) $c->$status : 0;
}

/**
 * Rzeczy, bez których sklep lub strona nie działa do końca: [tekst, link, napis linku].
 */
function psl_dashboard_todo() {
	$out = array();
	if ( function_exists( 'wc_get_products' ) ) {
		$bacs = get_option( 'woocommerce_bacs_settings' );
		if ( isset( $bacs['enabled'] ) && 'yes' === $bacs['enabled'] && ! array_filter( (array) get_option( 'woocommerce_bacs_accounts' ) ) ) {
			$out[] = array( 'Brak numeru konta: klientka po zamówieniu nie wie, gdzie zrobić przelew.', admin_url( 'admin.php?page=wc-settings&tab=checkout&section=bacs' ), 'Wpisz numer konta' );
		}
		$stripe = (array) get_option( 'woocommerce_stripe_settings', array() );
		if ( class_exists( 'WC_Stripe' ) && empty( $stripe['secret_key'] ) ) {
			$out[] = array( 'BLIK i karty jeszcze nie działają: konto Stripe nie jest połączone ze sklepem.', admin_url( 'admin.php?page=wc-settings&tab=checkout&section=stripe' ), 'Połącz Stripe' );
		}
		foreach ( wc_get_products( array( 'limit' => 40, 'status' => 'publish', 'category' => array( 'ebooki-dietetyczne', 'gotowe-diety' ) ) ) as $p ) {
			if ( ! psl_has_file( $p ) ) {
				$out[] = array( '„' . $p->get_name() . '” nie ma pliku PDF, więc klientka nie dostanie go automatycznie.', get_edit_post_link( $p->get_id(), 'raw' ), 'Dodaj plik' );
			}
		}
	}
	foreach ( psl_text_fields() as $key => $f ) {
		if ( 'image' !== $f[3] && preg_match( '/^\s*x{2,}\s*$/iu', (string) get_theme_mod( 'psl_txt_' . $key, '' ) ) ) {
			$s     = psl_text_sections();
			$out[] = array( 'Na stronie widać „xxx”: ' . $s[ $f[0] ][0] . ', pole ' . $f[1] . '.', psl_customize_link( 'control', 'psl_txt_' . $key, $s[ $f[0] ][1] ? psl_page_url( $s[ $f[0] ][1] ) : home_url( '/' ) ), 'Popraw tekst' );
		}
	}
	return $out;
}

/**
 * Strony, których treść powstaje z pól „Teksty i zdjęcia”: „Edytuj” prowadzi tam, gdzie zmiana naprawdę działa.
 */
add_filter( 'get_edit_post_link', function ( $link, $post_id ) {
	if ( ! $link || 'page' !== get_post_type( $post_id ) || ! psl_simple_admin() ) {
		return $link;
	}
	$map  = array( 'wspolpraca' => 'coop', 'metamorfozy' => 'metapage', 'o-mnie' => 'about', 'kontakt' => 'other', 'blog' => 'other', 'sklep' => 'other' );
	$slug = get_post_field( 'post_name', $post_id );
	$sec  = (int) get_option( 'page_on_front' ) === (int) $post_id ? 'home' : ( isset( $map[ $slug ] ) ? $map[ $slug ] : '' );
	return $sec ? psl_customize_link( 'section', 'psl_txt_' . $sec, get_permalink( $post_id ) ) : $link;
}, 10, 2 );

/**
 * Dashboard tiles.
 */
function psl_dashboard_tiles() {
	$home  = home_url( '/' );
	$coop  = function_exists( 'psl_page_url' ) ? psl_page_url( 'wspolpraca' ) : $home;
	$about = function_exists( 'psl_page_url' ) ? psl_page_url( 'o-mnie' ) : $home;

	$new_orders = 0;
	if ( function_exists( 'wc_get_orders' ) ) {
		$new_orders = count( wc_get_orders( array( 'status' => array( 'wc-processing', 'wc-on-hold' ), 'limit' => 50, 'return' => 'ids' ) ) );
	}
	$unread = 0;
	if ( post_type_exists( 'psl_message' ) ) {
		$unread = psl_count_posts( 'psl_message', 'private' ) + psl_count_posts( 'psl_message', 'publish' );
	}

	$groups = array(
		'Sklep' => array(
			array( 'plus', 'Dodaj produkt', 'Nowy e-book, pakiet lub konsultacja', admin_url( 'post-new.php?post_type=product' ), true ),
			array( 'products', 'Produkty', 'Zmień cenę, opis, zdjęcie albo usuń', admin_url( 'edit.php?post_type=product' ), false, psl_count_posts( 'product' ) ),
			array( 'cart', 'Zamówienia', $new_orders ? 'Do obsłużenia: ' . $new_orders : 'Lista zamówień od klientów', psl_orders_url(), false, $new_orders ?: null ),
		),
		'Blog' => array(
			array( 'edit', 'Napisz wpis na blogu', 'Nowy artykuł lub przepis', admin_url( 'post-new.php' ), true ),
			array( 'admin-post', 'Wpisy na blogu', 'Edytuj lub usuń istniejące', admin_url( 'edit.php' ), false, psl_count_posts( 'post' ) ),
		),
		'Teksty i zdjęcia na stronach' => array(
			array( 'admin-home', 'Strona główna', 'Nagłówki, teksty, zdjęcia', psl_customize_link( 'section', 'psl_txt_home', $home ) ),
			array( 'groups', 'Współpraca', 'Kroki, pakiety, listy', psl_customize_link( 'section', 'psl_txt_coop', $coop ) ),
			array( 'admin-users', 'O mnie', 'Opis i zdjęcie', psl_customize_link( 'section', 'psl_txt_about', $about ) ),
			array( 'star-filled', 'Moja przemiana', 'Twoja historia i zdjęcia przed/po', psl_customize_link( 'section', 'psl_story', $about ) ),
			array( 'chart-bar', 'Pasek z opiniami', 'Ocena, liczba opinii, liczby', psl_customize_link( 'section', 'psl_stats', $home ) ),
			array( 'welcome-write-blog', 'Kontakt, blog, sklep', 'Nagłówki tych podstron', psl_customize_link( 'section', 'psl_txt_other', function_exists( 'psl_page_url' ) ? psl_page_url( 'kontakt' ) : $home ) ),
			array( 'phone', 'Dane kontaktowe', 'E-mail, telefon, social media', psl_customize_link( 'section', 'psl_contact', $home ) ),
		),
		'Sekcje z listami' => array(
			array( 'format-quote', 'Opinie', 'Dodaj opinię podopiecznej', admin_url( 'edit.php?post_type=psl_opinion' ), false, psl_count_posts( 'psl_opinion' ) ),
			array( 'plus', 'Dodaj metamorfozę', 'Formularz od razu na stronie', psl_meta_front_url( 'new' ), true ),
			array( 'image-flip-horizontal', 'Metamorfozy', 'Zdjęcia, wyniki i historie', admin_url( 'edit.php?post_type=psl_meta' ), false, psl_count_posts( 'psl_meta' ) ),
			array( 'awards', 'Certyfikaty', 'Dyplomy i kursy na stronie O mnie', admin_url( 'edit.php?post_type=psl_cert' ), false, psl_count_posts( 'psl_cert' ) ),
			array( 'editor-help', 'Pytania (FAQ)', 'Najczęstsze pytania', admin_url( 'edit.php?post_type=psl_faq' ), false, psl_count_posts( 'psl_faq' ) ),
			array( 'email-alt', 'Wiadomości', 'Z formularza kontaktowego', admin_url( 'edit.php?post_type=psl_message' ), false, $unread ?: null ),
		),
	);
	?>
	<div class="psl-dash">
		<p class="psl-dash__intro">Kliknij kafelek, żeby przejść do edycji. Zmiany w tekstach widzisz od razu w podglądzie – zapisujesz je przyciskiem <b>„Opublikuj”</b>. <a href="<?php echo esc_url( $home ); ?>" target="_blank" rel="noopener">Zobacz stronę ↗</a></p>
		<?php $todo = psl_dashboard_todo(); ?>
		<?php if ( $todo ) : ?>
			<div class="psl-todo"><b>Do uzupełnienia</b><ul>
				<?php foreach ( $todo as $t ) : ?><li><?php echo esc_html( $t[0] ); ?> <a href="<?php echo esc_url( $t[1] ); ?>"><?php echo esc_html( $t[2] ); ?></a></li><?php endforeach; ?>
			</ul></div>
		<?php endif; ?>
		<?php foreach ( $groups as $title => $tiles ) : ?>
			<h3 class="psl-dash__h"><?php echo esc_html( $title ); ?></h3>
			<div class="psl-dash__grid">
				<?php foreach ( $tiles as $t ) : ?>
					<a class="psl-tile<?php echo ! empty( $t[4] ) ? ' psl-tile--main' : ''; ?>" href="<?php echo esc_url( $t[3] ); ?>">
						<span class="dashicons dashicons-<?php echo esc_attr( $t[0] ); ?>"></span>
						<span class="psl-tile__t"><?php echo esc_html( $t[1] ); ?><?php if ( isset( $t[5] ) && null !== $t[5] ) : ?> <em><?php echo (int) $t[5]; ?></em><?php endif; ?></span>
						<span class="psl-tile__d"><?php echo esc_html( $t[2] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>
		<details class="psl-dash__help">
			<summary>Jak dodać e-book z plikiem PDF?</summary>
			<ol>
				<li>Kliknij <b>Dodaj produkt</b> i wpisz nazwę oraz opis.</li>
				<li>W ramce <b>Dane produktu</b> zaznacz <b>Do pobrania</b> (wszystkie produkty są automatycznie cyfrowe – bez wysyłki).</li>
				<li>Wpisz <b>Cenę regularną</b> (opcjonalnie <b>Cenę promocyjną</b>).</li>
				<li>W polu <b>Pliki do pobrania</b> kliknij „Dodaj plik” → „Wybierz plik” i wgraj PDF.</li>
				<li>Po prawej wybierz <b>Kategorię produktu</b>: „Ebooki dietetyczne” albo „Gotowe diety” (produkt bez kategorii pojawi się w sklepie w sekcji „Pozostałe produkty”) i ustaw <b>Zdjęcie produktu</b>.</li>
				<li>Kliknij niebieski przycisk <b>Opublikuj</b>. Gdy klientka zapłaci, zmień status zamówienia na <b>Zrealizowane</b> – wtedy dostanie e-mail z linkiem do pliku, a plik pojawi się też w jej koncie.</li>
			</ol>
		</details>
		<details class="psl-dash__help">
			<summary>Jak usunąć produkt lub wpis?</summary>
			<p>Wejdź w <b>Produkty</b> (lub <b>Wpisy na blogu</b>), najedź myszką na nazwę i kliknij czerwone <b>„Przenieś do kosza”</b>. Przez 30 dni możesz go przywrócić z zakładki „Kosz”.</p>
		</details>
	</div>
	<?php
}

/* ---------------------------------------------------------------
 * Cleanup: notices, metaboxes, editor welcome guide.
 * ------------------------------------------------------------- */
add_action( 'in_admin_header', function () {
	if ( ! psl_simple_admin() ) {
		return;
	}
	$screen = get_current_screen();
	// Keep core/Woo messages on edit screens; hide promo/nag notices elsewhere.
	if ( $screen && in_array( $screen->base, array( 'dashboard', 'edit', 'upload', 'woocommerce_page_wc-orders' ), true ) ) {
		remove_all_actions( 'admin_notices' );
		remove_all_actions( 'all_admin_notices' );
	}
}, 1000 );

add_action( 'add_meta_boxes', function () {
	if ( ! psl_simple_admin() ) {
		return;
	}
	remove_meta_box( 'tagsdiv-product_tag', 'product', 'side' );
	remove_meta_box( 'postcustom', 'product', 'normal' );
	remove_meta_box( 'slugdiv', 'product', 'normal' );
	remove_meta_box( 'commentsdiv', 'product', 'normal' );
	remove_meta_box( 'commentstatusdiv', 'product', 'normal' );
	remove_meta_box( 'authordiv', 'product', 'normal' );
}, 999 );

/**
 * Help box on the product editor.
 */
add_action( 'edit_form_after_title', function ( $post ) {
	if ( 'product' !== $post->post_type || ! psl_simple_admin() ) {
		return;
	}
	echo '<div class="psl-help"><b>Jak wypełnić produkt:</b> 1) nazwa i opis powyżej, 2) w „Dane produktu” cena – dla e-booka zaznacz „Do pobrania” i dodaj plik PDF, 3) po prawej kategoria i zdjęcie produktu, 4) przycisk „Opublikuj”.</div>';
} );

add_action( 'admin_enqueue_scripts', function () {
	if ( ! psl_simple_admin() ) {
		return;
	}
	wp_add_inline_style( 'common', psl_admin_css() );
	if ( wp_script_is( 'wp-edit-post', 'registered' ) ) {
		wp_add_inline_script( 'wp-edit-post', "window.addEventListener('load',function(){try{var p=wp.data.dispatch('core/preferences');p&&p.set('core/edit-post','welcomeGuide',false);}catch(e){}});" );
	}
} );

/**
 * Admin CSS for simple mode.
 */
function psl_admin_css() {
	return '
	#dashboard-widgets .postbox-container{width:100%!important}
	#dashboard-widgets #postbox-container-2,#dashboard-widgets #postbox-container-3,#dashboard-widgets #postbox-container-4,.index-php .empty-container{display:none!important}
	.index-php #screen-options-link-wrap,.index-php #contextual-help-link-wrap{display:none}
	#psl_tiles{border-radius:14px;border-color:#E2D6C4;background:#FFFDF9}
	#psl_tiles .postbox-header{border-bottom-color:#EFE4D4}
	#psl_tiles .postbox-header h2{font-size:1.3em;padding:14px 18px;color:#24331F}
	#psl_tiles .handle-actions{display:none}
	.psl-dash{padding:4px 8px 12px}
	.psl-dash__intro{font-size:14px;color:#5E5B50;margin:6px 0 8px}
	.psl-todo{margin:14px 0;padding:12px 16px;background:#FFF1DC;border:1px solid #F0B36A;border-radius:12px;font-size:14px}
	.psl-todo ul{margin:6px 0 0 18px;list-style:disc}
	.psl-dash__h{margin:22px 0 10px;font-size:13px;text-transform:uppercase;letter-spacing:.08em;color:#857F72}
	.psl-dash__grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:12px}
	.psl-tile{display:flex;flex-direction:column;gap:4px;padding:18px;border:1px solid #E2D6C4;border-radius:14px;background:#fff;text-decoration:none;color:#2B2A24;transition:transform .15s,box-shadow .15s,border-color .15s}
	.psl-tile:hover,.psl-tile:focus{border-color:#2E4A2C;box-shadow:0 8px 24px rgba(60,40,10,.10);transform:translateY(-2px);color:#2B2A24}
	.psl-tile .dashicons{font-size:28px;width:28px;height:28px;color:#2E4A2C;margin-bottom:6px}
	.psl-tile__t{font-size:16px;font-weight:600}
	.psl-tile__t em{font-style:normal;font-size:12px;background:#E4EAD9;color:#24331F;border-radius:99px;padding:1px 8px;margin-left:4px;vertical-align:2px}
	.psl-tile__d{font-size:13px;color:#5E5B50}
	.psl-tile--main{background:#2E4A2C;border-color:#2E4A2C;color:#fff}
	.psl-tile--main .dashicons,.psl-tile--main .psl-tile__d{color:#E4EAD9}
	.psl-tile--main:hover,.psl-tile--main:focus{background:#24331F;color:#fff}
	.psl-dash__help{margin-top:16px;background:#FBF6EE;border:1px solid #EFE4D4;border-radius:12px;padding:12px 16px}
	.psl-dash__help summary{cursor:pointer;font-weight:600;font-size:14px}
	.psl-dash__help ol,.psl-dash__help p{font-size:13px;line-height:1.6}
	.psl-help{margin:14px 0 4px;padding:12px 16px;background:#E4EAD9;border-left:4px solid #2E4A2C;border-radius:6px;font-size:13px;line-height:1.6}
	#wpadminbar .psl-mode-toggle > .ab-item{background:#2E4A2C!important}
	#adminmenu .toplevel_page_customize-autofocus-panel-psl_texts .wp-menu-image:before{content:"\f464"}
	';
}

/* ---------------------------------------------------------------
 * Admin footer text.
 * ------------------------------------------------------------- */
add_filter( 'admin_footer_text', function ( $text ) {
	return psl_simple_admin() ? 'Panel strony „Poczuj się lekko”. Potrzebujesz wszystkich opcji? Kliknij „Pokaż pełny panel” u góry.' : $text;
} );

/* ---------------------------------------------------------------
 * Ceny: kropka zamienia się w przecinek. WooCommerce po cichu odrzuca „39.99”, gdy separatorem jest przecinek.
 * ------------------------------------------------------------- */
add_action( 'admin_footer', function () {
	$screen = get_current_screen();
	if ( ! $screen || 'product' !== $screen->post_type || ! function_exists( 'wc_get_price_decimal_separator' ) || ',' !== wc_get_price_decimal_separator() ) {
		return;
	}
	echo "<script>['input','change','keyup'].forEach(function(t){document.addEventListener(t,function(e){var i=e.target;if(i.matches&&i.matches('.wc_input_price,input[name=_regular_price],input[name=_sale_price]')&&i.value.indexOf('.')>-1){var p=i.selectionStart;i.value=i.value.replace('.',',');try{i.setSelectionRange(p,p);}catch(x){}}},true);});</script>";
} );

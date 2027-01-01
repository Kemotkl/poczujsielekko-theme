<?php
/**
 * WooCommerce integration.
 *
 * @package psl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Product by SKU.
 *
 * @return WC_Product|null
 */
function psl_product( $sku ) {
	if ( ! function_exists( 'wc_get_product_id_by_sku' ) ) {
		return null;
	}
	$id = wc_get_product_id_by_sku( $sku );
	$p  = $id ? wc_get_product( $id ) : null;
	// Produkt ukryty przez Olę (prywatny, szkic, kosz) nie może prowadzić do strony 404.
	return $p && 'publish' === $p->get_status() ? $p : null;
}

/**
 * Okładka produktu: zdjęcie ustawione w panelu (Produkty → Zdjęcie produktu),
 * a gdy go brak – plik z motywu. Zwraca [url, szerokość, wysokość].
 */
function psl_product_cover( $p, $fallback, $w = 584, $h = 838 ) {
	if ( $p && $p->get_image_id() ) {
		$src = wp_get_attachment_image_src( $p->get_image_id(), 'large' );
		if ( $src ) {
			return array( $src[0], (int) $src[1], (int) $src[2] );
		}
	}
	return array( PSL_URI . '/assets/img/' . $fallback, $w, $h );
}

/**
 * Wysokie zdjęcie (np. 1080×1920) to makieta tabletu na białym tle: pokazujemy ją bez ramki książki.
 */
function psl_cover_is_mockup( $w, $h ) {
	return $w > 0 && $h / $w > 1.6;
}

/**
 * Krótki opis produktu z panelu (bez HTML), a gdy pusty – tekst zapasowy.
 */
function psl_product_blurb( $p, $fallback ) {
	$t = $p ? trim( wp_strip_all_tags( $p->get_short_description() ) ) : '';
	return '' !== $t ? $t : $fallback;
}

/**
 * Add-to-cart URL for a SKU; $checkout = go straight to checkout.
 */
function psl_buy_url( $sku, $checkout = false ) {
	$p = psl_product( $sku );
	if ( ! $p ) {
		return psl_page_url( 'kontakt' );
	}
	$url = add_query_arg( 'add-to-cart', $p->get_id(), $checkout ? wc_get_checkout_url() : wc_get_cart_url() );
	return $url;
}

/**
 * Format number like the design ("89.99zł").
 */
function psl_money( $amount ) {
	return '' === (string) $amount ? '' : psl_num( $amount ) . ' zł';
}

/**
 * Nazwa produktu bez końcówki „– e-book”.
 */
function psl_product_short_name( $p ) {
	return preg_replace( '/\s+[–-]\s+e-book$/iu', '', $p->get_name() );
}

/**
 * Sama liczba: bez groszy, gdy są zerowe.
 */
function psl_num( $amount ) {
	$amount = (float) $amount;
	$dec    = floor( $amount ) == $amount ? 0 : 2; // phpcs:ignore
	return number_format( $amount, $dec, ',', ' ' );
}

/**
 * Is this a digital e-book / ready diet (not a coaching package)?
 */
function psl_is_ebook( $product ) {
	if ( ! $product ) {
		return false;
	}
	return has_term( array( 'ebooki-dietetyczne', 'gotowe-diety' ), 'product_cat', $product->get_id() );
}

/**
 * Single product: say clearly it is a PDF e-book.
 */
add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	if ( psl_is_ebook( $product ) ) {
		$what = has_term( 'gotowe-diety', 'product_cat', $product->get_id() ) ? 'Jadłospis w formie e-booka' : 'E-book';
		echo '<p class="ebook-format"><span class="ebook-badge ebook-badge--inline">E-book · PDF</span> ' . esc_html( $what ) . ' (plik PDF do pobrania) – dostaniesz go po zaksięgowaniu wpłaty. To nie jest książka papierowa.</p>';
	}
}, 15 );

/**
 * Product tile (shop, home teaser).
 */
function psl_product_tile( $product ) {
	if ( ! $product ) {
		return;
	}
	$is_ebook = psl_is_ebook( $product );
	$img      = $product->get_image_id() ? wp_get_attachment_image( $product->get_image_id(), 'woocommerce_single', false, array( 'loading' => 'lazy', 'alt' => '', 'sizes' => '(max-width: 640px) 45vw, 300px' ) ) : wc_placeholder_img( 'woocommerce_single' );
	?>
	<article class="product-tile reveal">
		<a class="thumb" href="<?php echo esc_url( $product->get_permalink() ); ?>" tabindex="-1" aria-hidden="true"><?php echo $img; // phpcs:ignore ?><?php if ( $is_ebook ) : ?><span class="ebook-badge">E-book · PDF</span><?php endif; ?></a>
		<h3><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
		<?php if ( $is_ebook ) : ?><p class="tile-format"><?php echo has_term( 'gotowe-diety', 'product_cat', $product->get_id() ) ? 'Jadłospis w formie e-booka do pobrania' : 'E-book PDF do pobrania'; ?></p><?php endif; ?>
		<div class="tile-foot">
			<div class="p">
				<?php echo esc_html( psl_money( $product->get_price() ) ); ?>
				<?php if ( $product->is_on_sale() ) : ?>
					<del><?php echo esc_html( psl_money( $product->get_regular_price() ) ); ?></del>
				<?php endif; ?>
			</div>
			<?php
			printf(
				'<a href="%s" data-quantity="1" class="add-plus add_to_cart_button ajax_add_to_cart" data-product_id="%d" data-product_sku="%s" aria-label="%s" rel="nofollow">%s</a>',
				esc_url( $product->add_to_cart_url() ),
				(int) $product->get_id(),
				esc_attr( $product->get_sku() ),
				esc_attr( sprintf( 'Dodaj „%s” do koszyka', $product->get_name() ) ),
				psl_line_icon( 'cart-add', 20, 1.8 ) // phpcs:ignore
			);
			?>
		</div>
	</article>
	<?php
}

/**
 * Position the "+" button inside the thumb wrapper via CSS: tile is relative.
 */

/**
 * Header cart count fragment.
 */
function psl_cart_count() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return 0;
	}
	return (int) WC()->cart->get_cart_contents_count();
}
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$c = psl_cart_count();
	$fragments['span.cart-count'] = '<span class="cart-count" data-count="' . $c . '">' . $c . '</span>';
	return $fragments;
} );

/**
 * "Kup teraz" → straight to checkout.
 */
add_filter( 'woocommerce_add_to_cart_redirect', function ( $url ) {
	if ( ! empty( $_REQUEST['psl_buy_now'] ) ) { // phpcs:ignore
		return wc_get_checkout_url();
	}
	return $url;
} );

/**
 * Remove default wrappers & sidebar; use our own.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
add_action( 'woocommerce_before_main_content', function () {
	echo '<section class="section woo-wrap"><div class="container"><div class="entry entry--woo">';
}, 10 );
add_action( 'woocommerce_after_main_content', function () {
	echo '</div></div></section>';
}, 10 );

/**
 * Related products: 4 in a row.
 */
add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
} );

/**
 * Virtual-only shop: no shipping address needed, keep checkout short.
 */
add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
	if ( isset( $fields['billing']['billing_company'] ) ) {
		$fields['billing']['billing_company']['required'] = false;
	}
	return $fields;
} );

/**
 * Polish price suffix on cooperation packages (per month info is shown in the offer cards).
 */

/**
 * „129 zł” zamiast „129,00 zł” (ceny z groszami bez zmian).
 */
add_filter( 'woocommerce_price_trim_zeros', '__return_true' );

/**
 * Moje konto – friendlier Polish labels for the menu.
 */
add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	$labels = array(
		'dashboard'       => 'Start',
		'orders'          => 'Moje zamówienia',
		'downloads'       => 'Moje e-booki (PDF)',
		'edit-address'    => 'Dane do faktury',
		'edit-account'    => 'Dane konta i hasło',
		'customer-logout' => 'Wyloguj się',
	);
	foreach ( $labels as $k => $v ) {
		if ( isset( $items[ $k ] ) ) {
			$items[ $k ] = $v;
		}
	}
	unset( $items['payment-methods'] );
	return $items;
}, 20 );

/**
 * Moje konto – heading above the login/registration forms.
 */
add_action( 'woocommerce_before_customer_login_form', function () {
	echo '<p class="account-lead">Masz już konto? Zaloguj się, żeby zobaczyć swoje zamówienia i kupione e-booki. Jesteś tu pierwszy raz? Załóż konto w minutę.</p>';
} );

/**
 * The shop sells only e-books and online services: every product is virtual
 * (no shipping step) and can be bought once per order – also products added later.
 */
add_filter( 'woocommerce_is_virtual', '__return_true' );
add_filter( 'woocommerce_is_sold_individually', '__return_true' );

<?php
/**
 * Shop page (custom layout) + default product archives for categories.
 *
 * @package psl
 */
defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

if ( ! is_shop() || is_search() ) :
	do_action( 'woocommerce_before_main_content' );
	echo '<h1 class="shop-title">' . esc_html( woocommerce_page_title( false ) ) . '</h1>';
	do_action( 'woocommerce_archive_description' );
	if ( woocommerce_product_loop() ) {
		echo '<div class="products-row">';
		while ( have_posts() ) {
			the_post();
			psl_product_tile( wc_get_product( get_the_ID() ) );
		}
		echo '</div>';
		do_action( 'woocommerce_after_shop_loop' );
	} else {
		do_action( 'woocommerce_no_products_found' );
	}
	do_action( 'woocommerce_after_main_content' );
	get_footer( 'shop' );
	return;
endif;

$featured = array_filter( array(
	array( psl_product( 'PSL-EBOOK-TALERZ' ), 'ebook-talerz.webp', 'Nowość', 'Prosty poradnik komponowania zbilansowanych posiłków – zwłaszcza dla osób z insulinoopornością. Wiesz, co wybrać. Wiesz, ile nałożyć.' ),
	array( psl_product( 'PSL-EBOOK-IO' ), 'ebook-cover.webp', 'Bestseller', 'Praktyczny przewodnik dla osób z insulinoopornością, które chcą jeść smacznie, zdrowo i bez stresu. Prosto, konkretnie i bez zbędnych wyrzeczeń.' ),
), function ( $f ) {
	return (bool) $f[0];
} );
$exclude = array_map( function ( $f ) {
	return $f[0]->get_id();
}, $featured );

$diets  = wc_get_products( array( 'category' => array( 'gotowe-diety' ), 'limit' => 20, 'status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC' ) );
$known  = array( 'gotowe-diety', 'ebooki-dietetyczne', 'wspolpraca' );
$others = array_filter( wc_get_products( array( 'limit' => 40, 'status' => 'publish', 'visibility' => 'catalog', 'orderby' => 'date', 'order' => 'DESC' ) ), function ( $p ) use ( $known ) {
	$slugs = wp_get_post_terms( $p->get_id(), 'product_cat', array( 'fields' => 'slugs' ) );
	return ! array_intersect( $known, (array) $slugs );
} );
$ebooks = wc_get_products( array( 'category' => array( 'ebooki-dietetyczne' ), 'limit' => 20, 'status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC', 'exclude' => $exclude ) );

get_template_part( 'template-parts/page-hero', null, array(
	'eyebrow' => 'Sklep',
	'title'   => 'E-booki i gotowe jadłospisy',
	'lead'    => 'Sprawdzone materiały, które pomogą Ci jeść zdrowo, smacznie i bez zgadywania. Pliki PDF dostaniesz w e-mailu i w Moim koncie po zaksięgowaniu wpłaty.',
) );
?>
<div class="container"><?php woocommerce_output_all_notices(); ?></div>

<?php if ( $featured ) : ?>
<section class="section section--tight-top">
	<div class="container featured-ebooks">
		<?php foreach ( $featured as $f ) : list( $p, $img, $badge, $desc ) = $f; ?>
			<article class="feat-ebook reveal">
				<?php list( $cover, $cw, $ch ) = psl_product_cover( $p, $img ); ?>
				<a class="feat-ebook__cover" href="<?php echo esc_url( $p->get_permalink() ); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo esc_url( $cover ); ?>" alt="" loading="lazy" width="<?php echo (int) $cw; ?>" height="<?php echo (int) $ch; ?>"></a>
				<div class="feat-ebook__body">
					<span class="badge"><?php echo esc_html( $badge ); ?></span>
					<h2><a href="<?php echo esc_url( $p->get_permalink() ); ?>"><?php echo esc_html( preg_replace( '/\s+–\s+e-book$/u', '', $p->get_name() ) ); ?></a></h2>
					<p><?php echo esc_html( psl_product_blurb( $p, $desc ) ); ?></p>
					<div class="big-price"><?php echo esc_html( psl_money( $p->get_price() ) ); ?><?php if ( $p->is_on_sale() ) : ?> <del><?php echo esc_html( psl_money( $p->get_regular_price() ) ); ?></del><?php endif; ?></div>
					<div class="feat-ebook__actions">
						<a class="btn add_to_cart_button ajax_add_to_cart" href="<?php echo esc_url( $p->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo (int) $p->get_id(); ?>" data-product_sku="<?php echo esc_attr( $p->get_sku() ); ?>" rel="nofollow">Dodaj do koszyka</a>
						<a class="btn btn--outline" href="<?php echo esc_url( add_query_arg( 'add-to-cart', $p->get_id(), wc_get_checkout_url() ) ); ?>" rel="nofollow">Kup teraz</a>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<?php if ( $ebooks ) : ?>
<section class="section section--tight-top" id="ebooki">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow eyebrow--rule">Ebooki dietetyczne</span>
			<h2>Jadłospisy w pakietach</h2>
			<p class="section-lead">E-booki w formie PDF do pobrania po opłaceniu zamówienia.</p>
		</div>
		<div class="products-row"><?php foreach ( $ebooks as $p ) { psl_product_tile( $p ); } ?></div>
	</div>
</section>
<?php endif; ?>

<?php if ( $diets ) : ?>
<section class="section section--tight-top" id="gotowe-diety">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow eyebrow--rule">Gotowe diety · e-booki PDF</span>
			<h2>Gotowe diety na każdą okazję</h2>
			<p class="section-lead">Wszystkie jadłospisy są w formie e-booka (plik PDF) – po opłaceniu zamówienia pobierasz je i masz zawsze pod ręką w telefonie lub komputerze.</p>
		</div>
		<div class="products-row"><?php foreach ( $diets as $p ) { psl_product_tile( $p ); } ?></div>
	</div>
</section>
<?php endif; ?>

<?php if ( $others ) : ?>
<section class="section section--tight-top" id="inne">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow eyebrow--rule">Więcej w sklepie</span>
			<h2>Pozostałe produkty</h2>
		</div>
		<div class="products-row"><?php foreach ( $others as $p ) { psl_product_tile( $p ); } ?></div>
	</div>
</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/metamorphoses' ); ?>
<?php
get_footer( 'shop' );

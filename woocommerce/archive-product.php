<?php
/**
 * Shop page (custom layout from the design) + default product archives for categories.
 *
 * @package psl
 */
defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

if ( ! is_shop() || is_search() ) :
	do_action( 'woocommerce_before_main_content' );
	echo '<h1 class="title-orange">' . esc_html( woocommerce_page_title( false ) ) . '</h1>';
	do_action( 'woocommerce_archive_description' );
	if ( woocommerce_product_loop() ) {
		echo '<div class="products-row">';
		while ( have_posts() ) {
			the_post();
			psl_product_tile( wc_get_product( get_the_ID() ), true );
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

$ebook = psl_product( 'PSL-EBOOK-IO' );

$diets = wc_get_products( array( 'category' => array( 'gotowe-diety' ), 'limit' => 20, 'status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC' ) );
$ebooks = wc_get_products( array( 'category' => array( 'ebooki-dietetyczne' ), 'limit' => 20, 'status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC', 'exclude' => $ebook ? array( $ebook->get_id() ) : array() ) );
$cat_d = get_term_by( 'slug', 'gotowe-diety', 'product_cat' );
$cat_e = get_term_by( 'slug', 'ebooki-dietetyczne', 'product_cat' );
function psl_count_label( $n ) {
	$n = (int) $n;
	if ( 1 === $n ) {
		return '1 produkt';
	}
	$m10 = $n % 10;
	$m100 = $n % 100;
	return $n . ( ( $m10 >= 2 && $m10 <= 4 && ( $m100 < 12 || $m100 > 14 ) ) ? ' produkty' : ' produktów' );
}
?>
<div class="bg-hero">
	<?php get_template_part( 'template-parts/logo' ); ?>
	<div class="container" style="padding-bottom:20px"><?php woocommerce_output_all_notices(); ?></div>

	<?php if ( $ebook ) : ?>
	<section class="container ebook-hero" style="padding-bottom:70px">
		<div class="ebook-img"><a href="<?php echo esc_url( $ebook->get_permalink() ); ?>"><img src="<?php echo psl_img( 'ebook-cover.webp' ); ?>" alt="E-book „Insulinooporność to nie wyrok!”" width="584" height="838" fetchpriority="high" style="width:min(100%,380px);margin-inline:auto;filter:drop-shadow(0 30px 25px rgba(0,0,0,.2))"></a></div>
		<div>
			<h1>Insulinooporność<br>to nie wyrok!</h1>
			<p class="subtitle">Zrozum ją, aby odzyskać lepsze samopoczucie</p>
			<p style="color:#444;max-width:560px">Ten e-book to praktyczny przewodnik dla osób z insulinoopornością, które chcą jeść smacznie, zdrowo i bez stresu. Prosto, konkretnie i bez zbędnych wyrzeczeń – bo zdrowie zaczyna się na talerzu.</p>
			<h4>Co znajdziesz w e-booku?</h4>
			<ul class="checklist">
				<li>Czym jest insulinooporność i skąd się bierze</li>
				<li>Jak czytać wyniki badań (glukoza, insulina, HOMA-IR)</li>
				<li>Zasady komponowania posiłków o niskim ładunku glikemicznym</li>
				<li>Przykładowy jadłospis z przepisami</li>
				<li>Listę produktów polecanych i tych, które warto ograniczyć</li>
				<li>Jak radzić sobie z ochotą na słodycze</li>
				<li>Wskazówki dotyczące aktywności fizycznej i snu</li>
			</ul>
			<form class="cart" method="post" action="<?php echo esc_url( wc_get_cart_url() ); ?>">
				<div class="buy-row">
					<div class="qty" data-qty>
						<button type="button" data-step="-1" aria-label="Zmniejsz ilość">−</button>
						<input type="number" name="quantity" value="1" min="1" max="10" inputmode="numeric" aria-label="Ilość">
						<button type="button" data-step="1" aria-label="Zwiększ ilość">+</button>
					</div>
					<div class="big-price">
						<?php echo esc_html( psl_money( $ebook->get_price() ) ); ?>
						<?php if ( $ebook->is_on_sale() ) : ?><del><?php echo esc_html( psl_money( $ebook->get_regular_price() ) ); ?></del><?php endif; ?>
					</div>
				</div>
				<div class="quick-buy">Szybkie zakupy</div>
				<div class="buy-row">
					<button type="submit" name="add-to-cart" value="<?php echo (int) $ebook->get_id(); ?>" class="btn">Dodaj do koszyka</button>
					<button type="submit" name="psl_buy_now" value="1" class="btn btn--white" style="border:2px solid #333;color:#333" formaction="<?php echo esc_url( add_query_arg( 'add-to-cart', $ebook->get_id(), wc_get_checkout_url() ) ); ?>">Kup teraz</button>
				</div>
			</form>
		</div>
	</section>
	<?php endif; ?>

	<section class="section" style="padding-top:20px">
		<div class="container">
			<h2 class="center title-orange">Co dla ciebie mam?</h2>
			<div class="cats">
				<a class="cat" href="#gotowe-diety"><?php echo psl_illustration_diets(); // phpcs:ignore ?><h3>Gotowe diety</h3><span><?php echo esc_html( psl_count_label( $cat_d ? $cat_d->count : count( $diets ) ) ); ?></span></a>
				<a class="cat cat--b" href="#ebooki"><?php echo psl_illustration_ebooks(); // phpcs:ignore ?><h3>Ebooki dietetyczne</h3><span><?php echo esc_html( psl_count_label( $cat_e ? $cat_e->count : count( $ebooks ) ) ); ?></span></a>
			</div>
		</div>
	</section>
</div>

<div class="bg-cream">
	<?php if ( $diets ) : ?>
	<section class="section" id="gotowe-diety" style="padding-top:20px">
		<div class="container">
			<h2 class="center" style="color:#8a9a7e">Gotowe diety</h2>
			<div class="products-row">
				<?php foreach ( $diets as $p ) { psl_product_tile( $p, true ); } ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $ebooks ) : ?>
	<section class="section" id="ebooki" style="padding-top:0">
		<div class="container">
			<h2 class="center" style="color:#8a9a7e">Ebooki dietetyczne</h2>
			<div class="carousel" data-carousel>
				<div class="carousel-track">
					<?php foreach ( $ebooks as $p ) { psl_product_tile( $p ); } ?>
				</div>
				<div class="carousel-dots" aria-hidden="true"></div>
			</div>
		</div>
	</section>
	<?php endif; ?>
</div>

<div class="bg-cream-to-green" id="podopieczni" style="padding-bottom:120px">
	<section class="section" style="padding-top:20px">
		<div class="container">
			<h2 class="center title-orange">Moi podopieczni</h2>
			<p class="center" style="font-family:var(--serif);font-weight:600;font-size:1.15rem;color:#444">To zaledwie kilka zdjęć z wielu udanych metamorfoz. Razem osiągniemy Twój cel.</p>
			<div class="clients-grid">
				<?php foreach ( psl_metamorphoses() as $m ) : ?>
					<div class="client-card">
						<div class="client-photos">
							<img src="<?php echo psl_img( $m['before'] ); ?>" alt="<?php echo esc_attr( $m['name'] ); ?> – przed" loading="lazy">
							<img src="<?php echo psl_img( $m['after'] ); ?>" alt="<?php echo esc_attr( $m['name'] ); ?> – po" loading="lazy">
							<span class="kg-badge"><?php echo esc_html( $m['kg'] ); ?></span>
						</div>
						<div class="client-info">
							<h3><?php echo esc_html( $m['name'] ); ?></h3>
							<dl>
								<dt>Długość metamorfozy:</dt><dd><?php echo esc_html( $m['time'] ); ?></dd>
								<dt>Efekt metamorfozy:</dt><dd><?php echo esc_html( $m['effect'] ); ?></dd>
							</dl>
						</div>
						<a class="btn btn--sm" href="<?php echo esc_url( psl_page_url( 'wspolpraca' ) ); ?>">Dowiedz się więcej</a>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</div>
<?php
get_footer( 'shop' );

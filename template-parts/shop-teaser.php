<?php
/**
 * Sklep – 4 wybrane produkty.
 *
 * @package psl
 */
if ( ! function_exists( 'psl_product' ) ) {
	return;
}
$items = array_filter( array_map( 'psl_product', array( 'PSL-EBOOK-TALERZ', 'PSL-EBOOK-IO', 'PSL-PAKIET-5', 'PSL-DIETA-LETNIA' ) ) );
if ( ! $items ) {
	return;
}
?>
<section class="section section--tight-top" id="sklep">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow eyebrow--rule">Sklep</span>
			<h2>E-booki i gotowe jadłospisy</h2>
		</div>
		<div class="products-row products-row--4">
			<?php foreach ( $items as $p ) { psl_product_tile( $p ); } ?>
		</div>
		<p class="center" style="margin-top:36px"><a class="btn btn--outline" href="<?php echo esc_url( psl_shop_url() ); ?>">Przejdź do sklepu <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a></p>
	</div>
</section>

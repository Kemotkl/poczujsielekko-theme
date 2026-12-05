<?php
/**
 * Oferta – 3 pakiety współpracy (produkty WooCommerce).
 *
 * @package psl
 */
$base = array(
	'Wywiad żywieniowy w formie ankiety online',
	'Indywidualny 4-tygodniowy jadłospis',
	'Stały kontakt',
	'Zalecenia żywieniowe i ewentualna suplementacja',
	'Lista zakupów',
	'Lista zamienników',
	'Regularna wymiana posiłków, które Ci się znudziły (co 14 dni)',
	'Co dwutygodniowa analiza raportów',
	'Dostęp do aplikacji',
);
$extra = array( 'Autorski ebook', 'Możliwość płatności ratalnej' );
$packs = array(
	array( 'sku' => 'PSL-COOP-1', 'title' => 'Współpraca 1 - miesięczna', 'month' => 299, 'old' => 340, 'months' => 1, 'featured' => false, 'items' => $base ),
	array( 'sku' => 'PSL-COOP-3', 'title' => 'Współpraca 3 - miesięczna', 'month' => 229, 'old' => 270, 'months' => 3, 'featured' => true, 'items' => array_merge( $base, $extra ) ),
	array( 'sku' => 'PSL-COOP-6', 'title' => 'Współpraca 6 - miesięczna', 'month' => 209, 'old' => 259, 'months' => 6, 'featured' => false, 'items' => array_merge( $base, $extra ) ),
);
?>
<section class="section" id="oferta">
	<div class="container">
		<h2 class="center title-orange">Oferta</h2>
		<div class="offer-grid">
			<?php foreach ( $packs as $p ) :
				$product = function_exists( 'psl_product' ) ? psl_product( $p['sku'] ) : null;
				$total   = $product ? (float) $product->get_price() : $p['month'] * $p['months'];
				$month   = $p['months'] > 1 ? round( $total / $p['months'] ) : $total;
				$save    = ( 299 - $month ) * $p['months'];
				?>
				<div class="offer-card<?php echo $p['featured'] ? ' offer-card--featured' : ''; ?>">
					<?php if ( $p['featured'] ) : ?><div class="offer-badge">Najczęściej wybierana</div><?php endif; ?>
					<h3><?php echo esc_html( $p['title'] ); ?></h3>
					<div class="price">
						<span class="amount"><?php echo esc_html( number_format( $month, 0, ',', ' ' ) ); ?></span>
						<span class="unit"><del><?php echo esc_html( $p['old'] ); ?></del>zł/mies</span>
					</div>
					<?php if ( $p['months'] > 1 ) : ?>
						<p class="price-total"><?php echo esc_html( number_format( $total, 0, ',', ' ' ) ); ?>zł za <?php echo (int) $p['months']; ?> mies</p>
					<?php endif; ?>
					<hr>
					<h4>Współpraca obejmuje:</h4>
					<ul>
						<?php foreach ( $p['items'] as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a class="btn btn--sm" href="<?php echo esc_url( function_exists( 'psl_buy_url' ) ? psl_buy_url( $p['sku'] ) : psl_page_url( 'kontakt' ) ); ?>" rel="nofollow">Wybieram</a>
					<?php if ( $save > 0 ) : ?>
						<span class="save">Oszczędzasz <?php echo esc_html( $save ); ?> zł</span>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

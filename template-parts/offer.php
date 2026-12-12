<?php
/**
 * Oferta – 3 pakiety współpracy (produkty WooCommerce).
 *
 * @package psl
 */
$base  = array(
	'Wywiad żywieniowy w formie ankiety online',
	'Indywidualny 4-tygodniowy jadłospis',
	'Stały kontakt',
	'Zalecenia żywieniowe',
	'Lista zakupów',
	'Lista zamienników',
	'Wymiana posiłków, które Ci się znudziły (co 14 dni)',
	'Analiza raportów co dwa tygodnie',
	'Dostęp do aplikacji',
);
$extra = array( 'Autorski e-book', 'Możliwość płatności ratalnej' );
$packs = array(
	array( 'sku' => 'PSL-COOP-1', 'title' => '1 miesiąc', 'month' => 299, 'old' => 340, 'months' => 1, 'featured' => false, 'items' => $base ),
	array( 'sku' => 'PSL-COOP-3', 'title' => '3 miesiące', 'month' => 229, 'old' => 270, 'months' => 3, 'featured' => true, 'items' => array_merge( $base, $extra ) ),
	array( 'sku' => 'PSL-COOP-6', 'title' => '6 miesięcy', 'month' => 209, 'old' => 259, 'months' => 6, 'featured' => false, 'items' => array_merge( $base, $extra ) ),
);
$show_head = ! isset( $args['head'] ) || $args['head'];
?>
<section class="section<?php echo isset( $args['tight'] ) && ! $args['tight'] ? '' : ' section--tight-top'; ?>" id="oferta">
	<div class="container">
		<?php if ( $show_head ) : ?>
			<div class="section-head">
				<span class="eyebrow eyebrow--rule">Pakiety współpracy</span>
				<h2>Wybierz pakiet dla siebie</h2>
			</div>
		<?php endif; ?>
		<div class="offer-grid">
			<?php
			foreach ( $packs as $p ) :
				$product = function_exists( 'psl_product' ) ? psl_product( $p['sku'] ) : null;
				$total   = $product ? (float) $product->get_price() : $p['month'] * $p['months'];
				$month   = $p['months'] > 1 ? round( $total / $p['months'] ) : $total;
				$save    = ( 299 - $month ) * $p['months'];
				?>
				<div class="offer-card<?php echo $p['featured'] ? ' offer-card--featured' : ''; ?> reveal">
					<?php if ( $p['featured'] ) : ?><span class="offer-badge">Najczęściej wybierana</span><?php endif; ?>
					<h3>Współpraca · <?php echo esc_html( $p['title'] ); ?></h3>
					<div class="price"><span class="amount"><?php echo esc_html( number_format( $month, 0, ',', ' ' ) ); ?></span><span class="unit">zł / mies.</span></div>
					<p class="price-note"><del><?php echo esc_html( $p['old'] ); ?> zł</del><?php if ( $p['months'] > 1 ) : ?> · <?php echo esc_html( number_format( $total, 0, ',', ' ' ) ); ?> zł za <?php echo (int) $p['months']; ?> mies.<?php endif; ?></p>
					<ul class="check-list">
						<?php foreach ( $p['items'] as $item ) : ?>
							<li><?php echo psl_line_icon( 'check', 16, 2.2 ); // phpcs:ignore ?><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a class="btn" href="<?php echo esc_url( function_exists( 'psl_buy_url' ) ? psl_buy_url( $p['sku'] ) : psl_page_url( 'kontakt' ) ); ?>" rel="nofollow">Wybieram</a>
					<span class="save<?php echo $save > 0 ? '' : ' save--none'; ?>"><?php echo $save > 0 ? esc_html( 'Oszczędzasz ' . $save . ' zł' ) : '&nbsp;'; ?></span>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
		$single  = function_exists( 'psl_product' ) ? psl_product( 'PSL-KONSULTACJA' ) : null;
		$s_price = $single ? (float) $single->get_price() : 149;
		?>
		<div class="offer-single reveal">
			<div class="offer-single__head">
				<span class="offer-badge offer-badge--static">Pakiet jednorazowy</span>
				<h3>Konsultacja wyników badań i dobór suplementacji</h3>
				<p>Bez długiej współpracy – omówimy Twoje wyniki i dobierzemy to, czego naprawdę potrzebujesz.</p>
			</div>
			<ul class="check-list">
				<li><?php echo psl_line_icon( 'check', 16, 2.2 ); // phpcs:ignore ?>Konsultacja wyników badań</li>
				<li><?php echo psl_line_icon( 'check', 16, 2.2 ); // phpcs:ignore ?>Dobór ewentualnej suplementacji</li>
			</ul>
			<div class="offer-single__buy">
				<div class="price"><span class="amount"><?php echo esc_html( number_format( $s_price, 0, ',', ' ' ) ); ?></span><span class="unit">zł jednorazowo</span></div>
				<a class="btn" href="<?php echo esc_url( function_exists( 'psl_buy_url' ) ? psl_buy_url( 'PSL-KONSULTACJA' ) : psl_page_url( 'kontakt' ) ); ?>" rel="nofollow">Wybieram</a>
			</div>
		</div>
	</div>
</section>

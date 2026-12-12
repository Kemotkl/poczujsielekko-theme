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
		$singles = array(
			array(
				'sku'   => 'PSL-KONSULTACJA',
				'price' => 149,
				'unit'  => 'zł jednorazowo',
				'badge' => 'Pakiet jednorazowy',
				'title' => 'Konsultacja wyników badań i dobór suplementacji',
				'lead'  => 'Bez długiej współpracy – omówimy Twoje wyniki i dobierzemy to, czego naprawdę potrzebujesz.',
				'items' => array( 'Konsultacja wyników badań', 'Dobór ewentualnej suplementacji' ),
			),
			array(
				'sku'   => 'PSL-KONTYNUACJA',
				'price' => 129,
				'unit'  => 'zł / miesiąc',
				'badge' => 'Dla moich podopiecznych',
				'title' => 'Kontynuacja współpracy',
				'lead'  => 'Skończyłaś pakiet i chcesz działać dalej? Przedłuż współpracę o kolejny miesiąc w niższej cenie.',
				'items' => array( 'Nowy jadłospis na kolejny miesiąc', 'Wymiana posiłków, które Ci się znudziły', 'Analiza raportów co dwa tygodnie', 'Stały kontakt' ),
			),
		);
		foreach ( $singles as $o ) :
			$sp      = function_exists( 'psl_product' ) ? psl_product( $o['sku'] ) : null;
			$s_price = $sp ? (float) $sp->get_price() : $o['price'];
			?>
			<div class="offer-single reveal">
				<div class="offer-single__head">
					<span class="offer-badge offer-badge--static"><?php echo esc_html( $o['badge'] ); ?></span>
					<h3><?php echo esc_html( $o['title'] ); ?></h3>
					<p><?php echo esc_html( $o['lead'] ); ?></p>
				</div>
				<ul class="check-list">
					<?php foreach ( $o['items'] as $item ) : ?>
						<li><?php echo psl_line_icon( 'check', 16, 2.2 ); // phpcs:ignore ?><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
				<div class="offer-single__buy">
					<div class="price"><span class="amount"><?php echo esc_html( number_format( $s_price, 0, ',', ' ' ) ); ?></span><span class="unit"><?php echo esc_html( $o['unit'] ); ?></span></div>
					<a class="btn" href="<?php echo esc_url( function_exists( 'psl_buy_url' ) ? psl_buy_url( $o['sku'] ) : psl_page_url( 'kontakt' ) ); ?>" rel="nofollow">Wybieram</a>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>

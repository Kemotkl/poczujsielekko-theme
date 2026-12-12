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
		$opts = array();
		foreach ( array(
			array( 'PSL-KONSULTACJA', 149, 'Pierwsza konsultacja' ),
			array( 'PSL-KONTYNUACJA', 129, 'Kontynuacja (kolejna konsultacja)' ),
		) as $o ) {
			$sp     = function_exists( 'psl_product' ) ? psl_product( $o[0] ) : null;
			$opts[] = array(
				'label' => $o[2],
				'price' => $sp ? (float) $sp->get_price() : $o[1],
				'url'   => function_exists( 'psl_buy_url' ) ? psl_buy_url( $o[0] ) : psl_page_url( 'kontakt' ),
			);
		}
		?>
		<div class="offer-single reveal" data-offer-options>
			<div class="offer-single__head">
				<span class="offer-badge offer-badge--static">Pakiet jednorazowy</span>
				<h3>Konsultacja wyników badań i dobór suplementacji</h3>
				<p>Bez długiej współpracy – omówimy Twoje wyniki i dobierzemy to, czego naprawdę potrzebujesz.</p>
				<ul class="check-list">
					<li><?php echo psl_line_icon( 'check', 16, 2.2 ); // phpcs:ignore ?>Konsultacja wyników badań</li>
					<li><?php echo psl_line_icon( 'check', 16, 2.2 ); // phpcs:ignore ?>Dobór ewentualnej suplementacji</li>
				</ul>
			</div>
			<fieldset class="offer-options">
				<legend>Wybierz opcję</legend>
				<?php foreach ( $opts as $i => $o ) : ?>
					<label class="offer-option">
						<input type="radio" name="psl_consult_option" value="<?php echo (int) $i; ?>" data-price="<?php echo esc_attr( number_format( $o['price'], 0, ',', ' ' ) ); ?>" data-url="<?php echo esc_url( $o['url'] ); ?>"<?php checked( 0, $i ); ?>>
						<span><?php echo esc_html( $o['label'] ); ?></span>
						<b><?php echo esc_html( number_format( $o['price'], 0, ',', ' ' ) ); ?> zł</b>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<div class="offer-single__buy">
				<div class="price"><span class="amount" data-offer-price aria-live="polite"><?php echo esc_html( number_format( $opts[0]['price'], 0, ',', ' ' ) ); ?></span><span class="unit">zł</span></div>
				<a class="btn" data-offer-buy href="<?php echo esc_url( $opts[0]['url'] ); ?>" rel="nofollow">Wybieram</a>
			</div>
		</div>
	</div>
</section>

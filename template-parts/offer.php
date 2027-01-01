<?php
/**
 * Oferta – 3 pakiety współpracy (produkty WooCommerce).
 *
 * @package psl
 */
$base  = psl_t_list( 'coop_pack_base' );
$extra = psl_t_list( 'coop_pack_extra' );
$packs = array(
	array( 'sku' => 'PSL-COOP-1', 'title' => '1 miesiąc', 'month' => 299, 'old' => 0, 'months' => 1, 'featured' => false, 'items' => $base ),
	array( 'sku' => 'PSL-COOP-3', 'title' => '3 miesiące', 'month' => 229, 'old' => 0, 'months' => 3, 'featured' => true, 'items' => array_merge( $base, $extra ) ),
	array( 'sku' => 'PSL-COOP-6', 'title' => '6 miesięcy', 'month' => 209, 'old' => 0, 'months' => 6, 'featured' => false, 'badge' => 'Polecana', 'items' => array_merge( $base, $extra ) ),
);
$show_head = ! isset( $args['head'] ) || $args['head'];
?>
<section class="section<?php echo isset( $args['tight'] ) && ! $args['tight'] ? '' : ' section--tight-top'; ?>" id="oferta">
	<div class="container">
		<?php if ( $show_head ) : ?>
			<div class="section-head">
				<span class="eyebrow eyebrow--rule">Pakiety współpracy</span>
				<h2><?php echo psl_t( 'coop_offer_title' ); ?></h2>
			</div>
		<?php endif; ?>
		<div class="offer-grid">
			<?php
			$first      = function_exists( 'psl_product' ) ? psl_product( 'PSL-COOP-1' ) : null;
			$base_month = $first ? (float) $first->get_price() : 299;
			foreach ( $packs as $p ) :
				$product = function_exists( 'psl_product' ) ? psl_product( $p['sku'] ) : null;
				if ( ! $product || '' === (string) $product->get_price() ) {
					continue; // Pakiet ukryty w panelu znika ze strony.
				}
				$total = (float) $product->get_price();
				$month = $p['months'] > 1 ? round( $total / $p['months'] ) : $total;
				$save    = ( $base_month - $month ) * $p['months'];
				if ( $product ) {
					$p['old'] = $product->is_on_sale() ? ( $p['months'] > 1 ? round( (float) $product->get_regular_price() / $p['months'] ) : (float) $product->get_regular_price() ) : 0;
				}
				?>
				<div class="offer-card<?php echo $p['featured'] ? ' offer-card--featured' : ''; ?> reveal">
					<?php if ( $p['featured'] ) : ?><span class="offer-badge">Najczęściej wybierana</span><?php elseif ( ! empty( $p['badge'] ) ) : ?><span class="offer-badge offer-badge--green"><?php echo esc_html( $p['badge'] ); ?></span><?php endif; ?>
					<h3>Współpraca · <?php echo esc_html( $p['title'] ); ?></h3>
					<div class="price"><span class="amount"><?php echo esc_html( psl_num( $month ) ); ?></span><span class="unit">zł / mies.</span></div>
					<p class="price-note"><?php if ( $p['old'] ) : ?><del><?php echo esc_html( psl_num( $p['old'] ) ); ?> zł</del><?php endif; ?><?php if ( $p['months'] > 1 ) : ?><?php echo $p['old'] ? ' · ' : ''; ?><?php echo esc_html( psl_num( $total ) ); ?> zł za <?php echo (int) $p['months']; ?> mies.<?php endif; ?><?php if ( ! $p['old'] && 1 === $p['months'] ) : ?>&nbsp;<?php endif; ?></p>
					<ul class="check-list">
						<?php foreach ( $p['items'] as $item ) : ?>
							<li><?php echo psl_line_icon( 'check', 16, 2.2 ); // phpcs:ignore ?><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a class="btn" href="<?php echo esc_url( function_exists( 'psl_buy_url' ) ? psl_buy_url( $p['sku'] ) : psl_page_url( 'kontakt' ) ); ?>" rel="nofollow">Wybieram</a>
					<span class="save<?php echo $save > 0 ? '' : ' save--none'; ?>"><?php echo $save > 0 ? esc_html( 'Oszczędzasz ' . psl_num( $save ) . ' zł' ) : '&nbsp;'; ?></span>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
		$opts = array();
		foreach ( array(
			array( 'PSL-KONSULTACJA', 149, 'Pierwsza konsultacja', 'jednorazowa' ),
			array( 'PSL-KONTYNUACJA', 129, 'Kontynuacja', 'w trakcie współpracy, tyle razy, ile potrzebujesz' ),
		) as $o ) {
			$sp     = function_exists( 'psl_product' ) ? psl_product( $o[0] ) : null;
			if ( ! $sp || '' === (string) $sp->get_price() ) {
				continue;
			}
			$opts[] = array(
				'label' => $o[2],
				'note'  => $o[3],
				'price' => (float) $sp->get_price(),
				'old'   => $sp->is_on_sale() ? (float) $sp->get_regular_price() : 0,
				'url'   => function_exists( 'psl_buy_url' ) ? psl_buy_url( $o[0] ) : psl_page_url( 'kontakt' ),
			);
		}
		?>
		<?php if ( $opts ) : ?>
		<div class="offer-single reveal" data-offer-options>
			<div class="offer-single__head">
				<span class="offer-badge offer-badge--static">Konsultacje</span>
				<h3><?php echo psl_t( 'coop_consult_title' ); ?></h3>
				<p><?php echo psl_t( 'coop_consult_lead' ); ?></p>
				<ul class="check-list">
					<?php foreach ( psl_t_list( 'coop_consult_list' ) as $item ) : ?>
						<li><?php echo psl_line_icon( 'check', 16, 2.2 ); // phpcs:ignore ?><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<fieldset class="offer-options">
				<legend>Wybierz opcję</legend>
				<?php foreach ( $opts as $i => $o ) : ?>
					<label class="offer-option">
						<input type="radio" name="psl_consult_option" value="<?php echo (int) $i; ?>" data-price="<?php echo esc_attr( psl_num( $o['price'] ) ); ?>" data-url="<?php echo esc_url( $o['url'] ); ?>"<?php checked( 0, $i ); ?>>
						<span><?php echo esc_html( $o['label'] ); ?><small><?php echo esc_html( $o['note'] ); ?></small></span>
						<b><?php if ( $o['old'] ) : ?><del><?php echo esc_html( psl_num( $o['old'] ) ); ?> zł</del> <?php endif; ?><?php echo esc_html( psl_num( $o['price'] ) ); ?> zł</b>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<div class="offer-single__buy">
				<div class="price"><span class="amount" data-offer-price aria-live="polite"><?php echo esc_html( psl_num( $opts[0]['price'] ) ); ?></span><span class="unit">zł</span></div>
				<a class="btn" data-offer-buy href="<?php echo esc_url( $opts[0]['url'] ); ?>" rel="nofollow">Wybieram</a>
			</div>
		</div>
		<?php endif; ?>
	</div>
</section>

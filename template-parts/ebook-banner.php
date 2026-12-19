<?php
/**
 * Zielony baner e-booka „Talerz bez zgadywania”.
 *
 * @package psl
 */
$talerz = function_exists( 'psl_product' ) ? psl_product( 'PSL-EBOOK-TALERZ' ) : null;
$io     = function_exists( 'psl_product' ) ? psl_product( 'PSL-EBOOK-IO' ) : null;
$url    = $talerz ? $talerz->get_permalink() : psl_shop_url();
?>
<div class="ebook-banner reveal">
	<a class="ebook-cover" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true"><?php list( $cover, $cw, $ch ) = function_exists( 'psl_product_cover' ) ? psl_product_cover( $talerz, 'ebook-talerz.webp', 640, 897 ) : array( PSL_URI . '/assets/img/ebook-talerz.webp', 640, 897 ); ?><img src="<?php echo esc_url( $cover ); ?>" alt="Okładka e-booka „Talerz bez zgadywania”" width="<?php echo (int) $cw; ?>" height="<?php echo (int) $ch; ?>" loading="lazy"></a>
	<div class="ebook-text">
		<span class="eyebrow">Nowy e-book</span>
		<h2>Talerz bez zgadywania</h2>
		<p><?php echo esc_html( function_exists( 'psl_product_blurb' ) ? psl_product_blurb( $talerz, 'Prosty poradnik komponowania zbilansowanych posiłków – zwłaszcza dla osób z insulinoopornością. Wiesz, co wybrać. Wiesz, ile nałożyć.' ) : 'Prosty poradnik komponowania zbilansowanych posiłków – zwłaszcza dla osób z insulinoopornością. Wiesz, co wybrać. Wiesz, ile nałożyć.' ); ?></p>
		<div class="ebook-buy">
			<a class="btn" href="<?php echo esc_url( $url ); ?>">Sprawdź <?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></a>
			<?php if ( $talerz ) : ?>
				<span class="ebook-price"><?php echo esc_html( psl_money( $talerz->get_price() ) ); ?><?php if ( $talerz->is_on_sale() ) : ?> <del><?php echo esc_html( psl_money( $talerz->get_regular_price() ) ); ?></del><?php endif; ?></span>
			<?php endif; ?>
		</div>
		<?php if ( $io ) : ?>
			<a class="ebook-also" href="<?php echo esc_url( $io->get_permalink() ); ?>">Zobacz też: „Insulinooporność to nie wyrok!” <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a>
		<?php endif; ?>
	</div>
	<p class="ebook-script" aria-hidden="true">Twój talerz,<br>bez stresu!</p>
</div>

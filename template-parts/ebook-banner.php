<?php
/**
 * Zielony baner e-booka „Talerz bez zgadywania”. Grafika: Dostosuj → Strona główna → „Baner e-booka – grafika”.
 *
 * @package psl
 */
$talerz = function_exists( 'psl_product' ) ? psl_product( 'PSL-EBOOK-TALERZ' ) : null;
$io     = function_exists( 'psl_product' ) ? psl_product( 'PSL-EBOOK-IO' ) : null;
if ( ! $talerz ) {
	return;
}
$name = psl_product_short_name( $talerz );
$url  = $talerz->get_permalink();
?>
<div class="ebook-banner reveal">
	<a class="ebook-cover" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo psl_t_img( 'home_ebook_img', 'ebook-talerz-tablet.webp' ); ?>" alt="<?php echo esc_attr( 'E-book „' . $name . '”' ); ?>" width="590" height="758" loading="lazy"></a>
	<div class="ebook-text">
		<span class="eyebrow">Nowy e-book</span>
		<h2><?php echo esc_html( $name ); ?></h2>
		<p><?php echo esc_html( function_exists( 'psl_product_blurb' ) ? psl_product_blurb( $talerz, 'Prosty poradnik komponowania zbilansowanych posiłków – zwłaszcza dla osób z insulinoopornością. Wiesz, co wybrać. Wiesz, ile nałożyć.' ) : 'Prosty poradnik komponowania zbilansowanych posiłków – zwłaszcza dla osób z insulinoopornością. Wiesz, co wybrać. Wiesz, ile nałożyć.' ); ?></p>
		<div class="ebook-buy">
			<a class="btn" href="<?php echo esc_url( $url ); ?>">Sprawdź <?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></a>
			<?php if ( $talerz ) : ?>
				<span class="ebook-price"><?php echo esc_html( psl_money( $talerz->get_price() ) ); ?><?php if ( $talerz->is_on_sale() ) : ?> <del><?php echo esc_html( psl_money( $talerz->get_regular_price() ) ); ?></del><?php endif; ?></span>
			<?php endif; ?>
		</div>
		<?php if ( $io ) : ?>
			<a class="ebook-also" href="<?php echo esc_url( $io->get_permalink() ); ?>">Zobacz też: „<?php echo esc_html( psl_product_short_name( $io ) ); ?>” <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a>
		<?php endif; ?>
	</div>
	<p class="ebook-script" aria-hidden="true">Twój talerz,<br>bez stresu!</p>
</div>

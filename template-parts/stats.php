<?php
/**
 * Pasek z liczbami (strona główna). Domyślnie ukryty – włącza się w
 * Wygląd → Dostosuj → „Strona główna – pasek z liczbami”.
 *
 * @package psl
 */
if ( ! get_theme_mod( 'psl_stats_on', false ) ) {
	return;
}
$items = array();
foreach ( psl_stats_defaults() as $i => $d ) {
	$value = trim( (string) get_theme_mod( 'psl_stat' . $i . '_value', $d[0] ) );
	$label = trim( (string) get_theme_mod( 'psl_stat' . $i . '_label', $d[1] ) );
	if ( '' !== $value ) {
		$items[] = array( 'value' => $value, 'label' => $label, 'stars' => $d[2], 'social' => ! empty( $d[3] ) );
	}
}
if ( ! $items ) {
	return;
}
?>
<section class="stats-bar" aria-label="Opinie i liczby">
	<div class="container">
		<ul class="stats">
			<?php
			foreach ( $items as $it ) :
				$rating = $it['stars'] ? (float) str_replace( ',', '.', preg_replace( '/[^0-9,.].*$/', '', $it['value'] ) ) : 0;
				?>
				<li class="stat reveal">
					<?php if ( $rating > 0 ) : ?>
						<span class="stat-stars" role="img" aria-label="<?php echo esc_attr( 'Ocena ' . $it['value'] ); ?>"><span class="stat-stars__fill" style="width:<?php echo esc_attr( min( 100, max( 0, round( $rating / 5 * 100 ) ) ) ); ?>%"><?php echo str_repeat( psl_line_icon( 'star', 18 ), 5 ); // phpcs:ignore ?></span><?php echo str_repeat( psl_line_icon( 'star', 18 ), 5 ); // phpcs:ignore ?></span>
					<?php else : ?>
						<svg class="stat-burst" viewBox="0 0 60 22" aria-hidden="true" focusable="false"><g stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M8 18 4 14M16 12l-2-6M30 9V2M44 12l2-6M52 18l4-4"/></g><g stroke="#C4560C" stroke-width="2" stroke-linecap="round"><path d="M23 10l-1-4M37 10l1-4"/></g></svg>
					<?php endif; ?>
					<span class="stat-value"><?php echo esc_html( $it['value'] ); ?></span>
					<span class="stat-label"><?php echo esc_html( $it['label'] ); ?><?php if ( $it['social'] ) : ?><span class="stat-social" aria-hidden="true"><?php echo psl_icon( 'google' ) . psl_icon( 'instagram' ) . psl_icon( 'facebook' ); // phpcs:ignore ?></span><?php endif; ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

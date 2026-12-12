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
		$items[] = array( $value, $label, $d[2] );
	}
}
if ( ! $items ) {
	return;
}
?>
<section class="stats-bar" aria-label="Liczby">
	<div class="container">
		<ul class="stats">
			<?php foreach ( $items as $it ) : ?>
				<li class="stat reveal">
					<span class="stat-value"><?php echo esc_html( $it[0] ); ?><?php if ( $it[2] ) : ?><span class="stat-stars" aria-hidden="true"><?php echo str_repeat( psl_line_icon( 'star', 15 ), 5 ); // phpcs:ignore ?></span><?php endif; ?></span>
					<span class="stat-label"><?php echo esc_html( $it[1] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

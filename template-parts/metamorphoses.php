<?php
/**
 * Metamorfozy (siatka kart). $args: items, limit, title, lead, more (link do podstrony), plain (bez tła).
 *
 * @package psl
 */
$psl_meta_list = isset( $args['items'] ) ? $args['items'] : psl_metamorphoses();
if ( ! empty( $args['limit'] ) ) {
	$psl_meta_list = array_slice( $psl_meta_list, 0, (int) $args['limit'] );
}
if ( ! $psl_meta_list ) {
	return;
}
?>
<section class="section<?php echo empty( $args['plain'] ) ? ' section--sand' : ''; ?>" id="metamorfozy">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow eyebrow--rule">Metamorfozy</span>
			<h2><?php echo isset( $args['title'] ) ? $args['title'] : psl_t( 'meta_title' ); // phpcs:ignore ?></h2>
			<?php if ( ! empty( $args['lead'] ) ) : ?><p class="section-lead"><?php echo $args['lead']; // phpcs:ignore ?></p><?php endif; ?>
		</div>
		<div class="meta-grid meta-grid--<?php echo (int) min( 3, count( $psl_meta_list ) ); ?>">
			<?php
			foreach ( $psl_meta_list as $m ) {
				get_template_part( 'template-parts/meta-card', null, array( 'm' => $m ) );
			}
			?>
		</div>
		<?php if ( ! isset( $args['more'] ) || $args['more'] ) : ?>
			<p class="center blog-more"><a class="btn btn--outline" href="<?php echo esc_url( psl_page_url( 'metamorfozy' ) ); ?>">Zobacz wszystkie metamorfozy <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a></p>
		<?php endif; ?>
	</div>
</section>

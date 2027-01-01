<?php
/**
 * Karta metamorfozy. $args['m'] – pozycja z psl_metamorphoses().
 *
 * @package psl
 */
$m = $args['m'];
?>
<article class="meta-card reveal">
	<div class="ba-pair">
		<img src="<?php echo esc_url( $m['before_url'] ); ?>" alt="<?php echo esc_attr( $m['name'] ); ?> – przed" width="640" height="853" loading="lazy">
		<img src="<?php echo esc_url( $m['after_url'] ); ?>" alt="<?php echo esc_attr( $m['name'] . ( $m['ongoing'] ? ' – w trakcie współpracy' : ' – po' ) ); ?>" width="640" height="853" loading="lazy">
		<span class="ba-label ba-label--before">Przed</span>
		<?php if ( $m['ongoing'] ) : ?>
			<span class="ba-label ba-label--after ba-label--ongoing">W trakcie współpracy</span>
		<?php else : ?>
			<span class="ba-label ba-label--after">Po</span>
		<?php endif; ?>
		<?php if ( '' !== $m['cm'] ) : ?>
			<span class="ba-cm"><?php echo esc_html( psl_result( $m['cm'], 'cm' ) ); ?></span>
		<?php else : ?>
			<span class="ba-arrow" aria-hidden="true"><?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></span>
		<?php endif; ?>
	</div>
	<div class="meta-body">
		<div class="meta-head">
			<div>
				<h3><?php echo esc_html( $m['name'] ); ?></h3>
				<?php if ( $m['time_on'] && '' !== $m['time'] ) : ?>
					<p class="meta-time">Czas metamorfozy: <b><?php echo esc_html( $m['time'] ); ?></b></p>
				<?php endif; ?>
			</div>
			<?php if ( '' !== $m['kg'] ) : ?><span class="meta-kg"><?php echo esc_html( psl_result( $m['kg'], 'kg' ) ); ?></span><?php endif; ?>
		</div>
		<?php if ( '' !== $m['effect'] ) : ?><p class="meta-desc"><?php echo nl2br( esc_html( $m['effect'] ), false ); ?></p><?php endif; ?>
		<?php if ( $m['story1'] || $m['story2'] ) : ?>
			<a class="text-link meta-more" href="<?php echo esc_url( psl_page_url( 'metamorfozy' ) . '#' . $m['anchor'] ); ?>" aria-label="<?php echo esc_attr( $m['name'] . ' – poznaj moją historię' ); ?>">Poznaj moją historię <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a>
		<?php endif; ?>
		<?php psl_meta_edit_link( $m['id'] ); ?>
	</div>
</article>

<?php
/**
 * Metamorfozy (siatka 3 kart).
 *
 * @package psl
 */
?>
<section class="section section--sand" id="metamorfozy">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow eyebrow--rule">Metamorfozy</span>
			<h2>Efekty moich podopiecznych</h2>
		</div>
		<div class="meta-grid">
			<?php foreach ( psl_metamorphoses() as $m ) : ?>
				<div class="meta-card reveal">
					<div class="ba-pair">
						<img src="<?php echo psl_img( $m['before'] ); ?>" alt="<?php echo esc_attr( $m['name'] ); ?> – przed" width="640" height="640" loading="lazy">
						<img src="<?php echo psl_img( $m['after'] ); ?>" alt="<?php echo esc_attr( $m['name'] ); ?> – po" width="640" height="640" loading="lazy">
						<span class="ba-label ba-label--before">Przed</span><span class="ba-label ba-label--after">Po</span>
						<span class="ba-arrow" aria-hidden="true"><?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></span>
					</div>
					<div class="meta-info">
						<div><b><?php echo esc_html( $m['name'] ); ?></b><span><?php echo esc_html( $m['effect'] ); ?> · <?php echo esc_html( $m['time'] ); ?></span></div>
						<span class="kg"><?php echo esc_html( str_replace( array( '-', 'kg' ), array( '−', ' kg' ), $m['kg'] ) ); ?></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

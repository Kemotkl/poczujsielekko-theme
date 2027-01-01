<?php
/**
 * Opinie.
 *
 * @package psl
 */
$psl_opinions = psl_testimonials();
if ( ! $psl_opinions ) {
	return;
}
?>
<section class="section" id="opinie">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow eyebrow--rule">Opinie</span>
			<h2><?php echo psl_t( 'opinions_title' ); ?></h2>
			<?php if ( '' !== trim( psl_t_raw( 'opinions_note' ) ) ) : ?>
				<p class="section-note"><?php echo psl_t( 'opinions_note' ); ?></p>
			<?php endif; ?>
		</div>
		<div class="testimonials">
			<?php
			foreach ( $psl_opinions as $t ) :
				$parts = array_map( 'trim', explode( ',', $t[1], 2 ) );
				?>
				<blockquote class="testimonial reveal">
					<div class="stars" role="img" aria-label="Ocena 5 na 5"><?php echo str_repeat( psl_line_icon( 'star', 16 ), 5 ); // phpcs:ignore ?></div>
					<p>„<?php echo nl2br( esc_html( $t[0] ), false ); // phpcs:ignore ?>”</p>
					<footer><span class="avatar" aria-hidden="true"><?php echo esc_html( mb_substr( $parts[0], 0, 1 ) ); ?></span><span><b><?php echo esc_html( $parts[0] ); ?></b><?php echo isset( $parts[1] ) ? esc_html( $parts[1] ) : ''; ?></span></footer>
				</blockquote>
			<?php endforeach; ?>
		</div>
	</div>
</section>

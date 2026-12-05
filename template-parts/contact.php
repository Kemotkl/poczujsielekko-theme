<?php
/**
 * Contact section. $args['variant'] = 'dark' | 'light'.
 *
 * @package psl
 */
$variant = isset( $args['variant'] ) ? $args['variant'] : 'dark';
?>
<section class="section contact contact--<?php echo esc_attr( $variant ); ?>" id="kontakt" style="padding-top:30px">
	<div class="narrow">
		<h2 class="<?php echo 'dark' === $variant ? 'title-white' : ''; ?>">Masz pytania? Skontaktuj się ze mną</h2>
		<?php echo psl_contact_form( $variant ); // phpcs:ignore ?>
	</div>
</section>

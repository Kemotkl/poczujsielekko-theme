<?php
/**
 * Kontakt – zielony pas z formularzem.
 *
 * @package psl
 */
$email = psl_opt( 'email' );
$phone = psl_opt( 'phone' );
?>
<section class="contact-band" id="kontakt">
	<?php echo psl_leaf_deco( 'leaf-deco--band' ); // phpcs:ignore ?>
	<div class="container">
		<div class="contact-head">
			<h2>Masz pytania? Skontaktuj się ze mną!</h2>
			<p>Chętnie pomogę i odpowiem na wszystkie pytania.
				<?php if ( $email ) : ?><br><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a><?php endif; ?>
				<?php if ( $phone ) : ?> · <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a><?php endif; ?>
			</p>
		</div>
		<?php echo psl_contact_form( 'dark' ); // phpcs:ignore ?>
	</div>
</section>

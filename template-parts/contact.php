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
	<div class="container">
		<div class="contact-head">
			<h2><?php echo psl_t( 'contact_title' ); ?></h2>
			<p><?php echo psl_t( 'contact_lead' ); ?>
				<?php if ( $email ) : ?><br><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a><?php endif; ?>
				<?php if ( $phone ) : ?><?php echo $email ? ' · ' : '<br>'; ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a><?php endif; ?>
			</p>
			<?php $psl_social = psl_social_links( array( 'instagram', 'tiktok', 'facebook', 'youtube' ) ); ?>
			<?php if ( $psl_social ) : ?>
				<div class="contact-social"><span>Obserwuj mnie:</span><?php echo $psl_social; // phpcs:ignore ?></div>
			<?php endif; ?>
		</div>
		<?php echo psl_contact_form( 'dark' ); // phpcs:ignore ?>
	</div>
</section>

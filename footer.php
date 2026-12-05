<?php
/**
 * Footer.
 *
 * @package psl
 */

$email = psl_opt( 'email' );
$phone = psl_opt( 'phone' );
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="footer-top">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Poczuj się lekko – strona główna">
				<img src="<?php echo psl_img( 'logo.webp' ); ?>" alt="" width="56" height="45" loading="lazy">
				<span class="brand-text"><b>Poczuj się lekko</b><small>Dietetyka · Aleksandra Łapanowska</small></span>
			</a>
			<nav class="footer-nav" aria-label="Menu w stopce">
				<?php
				if ( has_nav_menu( 'footer_menu' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer_menu', 'container' => false, 'depth' => 1 ) );
				} else {
					psl_primary_fallback();
				}
				?>
			</nav>
			<?php $social = psl_social_links( array( 'instagram', 'facebook', 'tiktok', 'youtube' ) ); ?>
			<?php if ( $social ) : ?>
				<div class="footer-social"><?php echo $social; // phpcs:ignore ?></div>
			<?php endif; ?>
			<a class="icon-btn to-top" href="#main" aria-label="Wróć na górę strony"><?php echo psl_line_icon( 'up', 20, 1.8 ); // phpcs:ignore ?></a>
		</div>

		<div class="footer-mid">
			<div class="footer-contact">
				<?php if ( $email ) : ?>
					<a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo psl_line_icon( 'mail', 18 ); // phpcs:ignore ?><?php echo esc_html( antispambot( $email ) ); ?></a>
				<?php endif; ?>
				<?php if ( $phone ) : ?>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo psl_line_icon( 'phone', 18 ); // phpcs:ignore ?><?php echo esc_html( $phone ); ?></a>
				<?php endif; ?>
			</div>
			<ul class="footer-links">
				<li><a href="<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : psl_page_url( 'polityka-prywatnosci' ) ); ?>">Polityka prywatności i cookies</a></li>
				<li><a href="<?php echo esc_url( psl_page_url( 'regulamin' ) ); ?>">Regulamin sklepu</a></li>
				<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
					<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">Moje konto</a></li>
				<?php endif; ?>
			</ul>
		</div>

		<div class="footer-bottom">
			<span>Poczuj się lekko © <?php echo esc_html( gmdate( 'Y' ) ); ?> · Wszelkie prawa zastrzeżone</span>
			<div class="pay-logos" aria-label="Akceptowane metody płatności">
				<span class="p24">Przelewy<b>24</b></span>
				<span><img src="<?php echo psl_img( 'pay-applepay.webp' ); ?>" alt="Apple Pay" loading="lazy" width="37" height="24"></span>
				<span><img src="<?php echo psl_img( 'pay-gpay.webp' ); ?>" alt="Google Pay" loading="lazy" width="45" height="24"></span>
				<span><img src="<?php echo psl_img( 'pay-blik.webp' ); ?>" alt="BLIK" loading="lazy" width="51" height="24"></span>
				<span><img src="<?php echo psl_img( 'pay-visa.webp' ); ?>" alt="Visa" loading="lazy" width="61" height="20"></span>
				<span><img src="<?php echo psl_img( 'pay-mastercard.webp' ); ?>" alt="Mastercard" loading="lazy" width="38" height="24"></span>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

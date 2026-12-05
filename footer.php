<?php
/**
 * Footer.
 *
 * @package psl
 */

$email = psl_opt( 'email' );
$phone = psl_opt( 'phone' );

function psl_footer_menu( $location, $fallback ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu( array( 'theme_location' => $location, 'container' => false, 'depth' => 1 ) );
		return;
	}
	echo '<ul>';
	foreach ( $fallback as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}
?>
</main>

<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo psl_img( 'logo-white.webp' ); ?>" alt="Poczuj się lekko" width="130" height="106" loading="lazy"></a>
			<strong>Newsletter</strong>
			<p>Zostań z nami na dłużej<br>obserwuj nas w social mediach!</p>
			<?php $social = psl_social_links( array( 'facebook', 'instagram', 'youtube', 'tiktok' ) ); ?>
			<?php if ( $social ) : ?>
				<div class="footer-social"><?php echo $social; // phpcs:ignore ?></div>
			<?php endif; ?>
		</div>

		<div class="footer-contact-col">
			<h4>Kontakt</h4>
			<ul class="footer-contact">
				<li><?php echo psl_icon( 'pin' ); // phpcs:ignore ?>Poczuj się lekko, Aleksandra Łapanowska</li>
				<?php if ( $email ) : ?>
					<li><?php echo psl_icon( 'mail' ); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( $phone ) : ?>
					<li><?php echo psl_icon( 'phone' ); // phpcs:ignore ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
				<?php endif; ?>
				<li style="margin-top:8px"><?php echo psl_icon( 'card' ); // phpcs:ignore ?>Metody Płatności</li>
			</ul>
			<div class="pay-logos" aria-label="Akceptowane metody płatności">
				<span class="p24">Przelewy<b>24</b></span>
				<span><img src="<?php echo psl_img( 'pay-applepay.webp' ); ?>" alt="Apple Pay" loading="lazy" width="48" height="24"></span>
				<span class="pl-pill"><img src="<?php echo psl_img( 'pay-gpay.webp' ); ?>" alt="Google Pay" loading="lazy" width="44" height="22"></span>
				<span><img src="<?php echo psl_img( 'pay-blik.webp' ); ?>" alt="BLIK" loading="lazy" width="48" height="26"></span>
				<span><img src="<?php echo psl_img( 'pay-visa.webp' ); ?>" alt="Visa" loading="lazy" width="56" height="18"></span>
				<span><img src="<?php echo psl_img( 'pay-mastercard.webp' ); ?>" alt="Mastercard" loading="lazy" width="40" height="25"></span>
			</div>
		</div>

		<div>
			<h4>Menu</h4>
			<?php
			psl_footer_menu( 'footer_menu', array(
				'Strona Główna' => home_url( '/' ),
				'O mnie'        => psl_page_url( 'o-mnie' ),
				'Oferta'        => psl_page_url( 'wspolpraca' ) . '#oferta',
				'Kontakt'       => psl_page_url( 'kontakt' ),
			) );
			?>
		</div>

		<div>
			<h4>Informacje</h4>
			<?php
			$fallback = array(
				'Polityka prywatności i Cookies' => get_privacy_policy_url() ? get_privacy_policy_url() : psl_page_url( 'polityka-prywatnosci' ),
				'Regulamin sklepu'               => psl_page_url( 'regulamin' ),
			);
			if ( function_exists( 'wc_get_page_permalink' ) ) {
				$fallback['Moje konto'] = wc_get_page_permalink( 'myaccount' );
				$fallback['Koszyk']     = wc_get_cart_url();
				$fallback['Zamówienie'] = wc_get_checkout_url();
			}
			$fallback['Kontakt'] = psl_page_url( 'kontakt' );
			$fallback['Opinie']  = home_url( '/#opinie' );
			psl_footer_menu( 'footer_info', $fallback );
			?>
		</div>

		<div>
			<h4>Blog</h4>
			<?php
			psl_footer_menu( 'footer_blog', array(
				'Wiedza' => psl_page_url( 'blog' ),
				'Porady' => psl_page_url( 'blog' ),
			) );
			?>
		</div>
	</div>
</footer>
<div class="footer-bottom">
	<div class="container">
		<strong>Poczuj się lekko ©<?php echo esc_html( gmdate( 'Y' ) ); ?></strong>
		<span class="sep" aria-hidden="true"></span>
		<span>Wszelkie prawa zastrzeżone</span>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>

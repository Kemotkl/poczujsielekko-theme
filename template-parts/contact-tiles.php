<?php
/**
 * Kontakt – kafelki ze sposobami kontaktu (dane z panelu → Dane kontaktowe).
 *
 * @package psl
 */
$tiles = array();
$email = psl_opt( 'email' );
$phone = psl_opt( 'phone' );
if ( $email ) {
	$tiles[] = array( psl_line_icon( 'mail', 24, 1.6 ), 'Napisz e-mail', antispambot( $email ), 'mailto:' . antispambot( $email ) );
}
if ( $phone ) {
	$tiles[] = array( psl_line_icon( 'phone', 24, 1.6 ), 'Zadzwoń', $phone, 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) );
}
foreach ( array( 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'facebook' => 'Facebook' ) as $k => $label ) {
	$url = psl_opt( $k );
	if ( ! $url ) {
		continue;
	}
	$path    = trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
	$tiles[] = array( psl_icon( $k ), $label, 'facebook' === $k || '' === $path ? 'Zobacz profil' : '@' . ltrim( $path, '@' ), $url );
}
$tiles[] = array( psl_line_icon( 'heart', 24, 1.6 ), 'Umów konsultację', 'Zobacz ofertę współpracy', psl_page_url( 'wspolpraca' ) . '#oferta' );
$tiles   = array_slice( $tiles, 0, 4 );
?>
<div class="container contact-tiles">
	<?php foreach ( $tiles as $t ) : ?>
		<a class="contact-tile" href="<?php echo esc_attr( $t[3] ); ?>"<?php echo 0 === strpos( $t[3], 'http' ) && 0 !== strpos( $t[3], home_url() ) ? ' target="_blank" rel="noopener"' : ''; ?>>
			<span class="contact-tile__ico"><?php echo $t[0]; // phpcs:ignore ?></span>
			<span><b><?php echo esc_html( $t[1] ); ?></b><small><?php echo esc_html( $t[2] ); ?></small></span>
		</a>
	<?php endforeach; ?>
</div>

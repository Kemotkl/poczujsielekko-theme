<?php
/**
 * Header.
 *
 * @package psl
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#2E4A2C">
	<link rel="icon" href="<?php echo psl_img( 'favicon.png' ); ?>" type="image/png">
	<script>document.documentElement.className+=' js';</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main">Przejdź do treści</a>

<header class="site-header">
	<div class="header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Poczuj się lekko – strona główna">
			<img src="<?php echo psl_img( 'logo.webp' ); ?>" alt="" width="64" height="51">
			<span class="brand-text"><b>Poczuj się lekko</b><small>Dietetyka · Aleksandra Łapanowska</small></span>
		</a>

		<nav id="site-nav" class="main-nav" aria-label="Menu główne">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'fallback_cb'    => 'psl_primary_fallback',
				'depth'          => 1,
			) );
			?>
			<a class="btn btn--sm nav-cta-mobile" href="<?php echo esc_url( psl_page_url( 'wspolpraca' ) ); ?>#oferta">Umów się na konsultację <?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></a>
		</nav>

		<div class="header-actions">
			<a class="btn btn--sm header-cta" href="<?php echo esc_url( psl_page_url( 'wspolpraca' ) ); ?>#oferta">Umów się na konsultację <?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></a>
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<a class="icon-btn account-link" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="<?php echo is_user_logged_in() ? 'Moje konto' : 'Zaloguj się lub załóż konto'; ?>" title="<?php echo is_user_logged_in() ? 'Moje konto' : 'Zaloguj się / Załóż konto'; ?>">
					<?php echo psl_line_icon( 'user', 22, 1.8 ); // phpcs:ignore ?>
				</a>
			<?php endif; ?>
			<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
				<?php $count = psl_cart_count(); ?>
				<a class="icon-btn cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="Koszyk">
					<?php echo psl_line_icon( 'cart', 22, 1.8 ); // phpcs:ignore ?>
					<span class="cart-count" data-count="<?php echo (int) $count; ?>"><?php echo (int) $count; ?></span>
				</a>
			<?php endif; ?>
			<button class="icon-btn nav-toggle" aria-controls="site-nav" aria-expanded="false" aria-label="Otwórz menu">
				<span class="ico-open"><?php echo psl_line_icon( 'menu', 22, 1.8 ); // phpcs:ignore ?></span>
				<span class="ico-close"><?php echo psl_line_icon( 'close', 22, 1.8 ); // phpcs:ignore ?></span>
			</button>
		</div>
	</div>
</header>

<main id="main" class="site-main">

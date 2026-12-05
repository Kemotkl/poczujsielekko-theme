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
	<meta name="theme-color" content="#ff7a0f">
	<link rel="icon" href="<?php echo psl_img( 'favicon.png' ); ?>" type="image/png">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main">Przejdź do treści</a>

<header class="site-header">
	<div class="header-inner">
		<?php $email = psl_opt( 'email' ); ?>
		<?php if ( $email ) : ?>
			<a class="header-mail" href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo psl_icon( 'mail' ); // phpcs:ignore ?><span><?php echo esc_html( antispambot( $email ) ); ?></span></a>
		<?php else : ?>
			<a class="header-mail" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Poczuj się lekko – strona główna"><img src="<?php echo psl_img( 'logo.webp' ); ?>" alt="" width="40" height="33" style="width:40px"></a>
		<?php endif; ?>

		<div class="header-right">
			<?php $social = psl_social_links(); ?>
			<?php if ( $social ) : ?>
				<div class="header-social"><?php echo $social; // phpcs:ignore ?></div>
			<?php endif; ?>
			<button class="nav-toggle" aria-controls="site-nav" aria-expanded="false" aria-label="Otwórz menu">
				<span class="ico-open"><?php echo psl_icon( 'menu' ); // phpcs:ignore ?></span>
			</button>
			<nav id="site-nav" class="main-nav" aria-label="Menu główne">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'psl_primary_fallback',
					'depth'          => 1,
				) );
				?>
				<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
					<?php $count = psl_cart_count(); ?>
					<a class="cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="Koszyk">
						<?php echo psl_icon( 'bag' ); // phpcs:ignore ?>
						<span class="cart-count" data-count="<?php echo (int) $count; ?>"><?php echo (int) $count; ?></span>
					</a>
				<?php endif; ?>
			</nav>
		</div>
	</div>
</header>

<main id="main" class="site-main">

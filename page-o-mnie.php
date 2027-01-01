<?php
/**
 * Template for the "O mnie" page (slug: o-mnie).
 * Main text comes from the page content (editable in WordPress); a default is shown when empty.
 *
 * @package psl
 */
get_header();
the_post();
?>
<section class="page-hero page-hero--about">
	<?php echo psl_leaf_deco( 'leaf-deco--hero' ); // phpcs:ignore ?>
	<div class="container split">
		<div class="split-media split-media--portrait reveal">
			<img src="<?php echo psl_t_img( 'about_img', 'ola-2.webp' ); ?>" alt="Aleksandra Łapanowska – dietetyczka" width="1080" height="987" fetchpriority="high">
		</div>
		<div class="split-text">
			<span class="eyebrow">O mnie</span>
			<h1><?php echo psl_t( 'about_title' ); ?></h1>
			<svg class="swash" viewBox="0 0 320 18" aria-hidden="true" focusable="false"><path d="M3 14C80 4 200 2 317 8" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round"/></svg>
			<?php if ( '' === trim( (string) get_theme_mod( 'psl_txt_about_text', '' ) ) && '' !== trim( get_the_content() ) ) : ?>
				<div class="about-content"><?php the_content(); ?></div>
			<?php else : ?>
				<div class="about-content"><?php echo psl_t_paras( 'about_text' ); // phpcs:ignore ?></div>
			<?php endif; ?>
			<a class="btn" href="<?php echo esc_url( psl_page_url( 'wspolpraca' ) ); ?>#oferta">Zobacz ofertę współpracy <?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></a>
		</div>
	</div>
</section>

<?php $certs = psl_certs(); ?>
<?php if ( $certs ) : ?>
<section class="section section--tight-top">
	<div class="container center">
		<span class="eyebrow eyebrow--rule">Certyfikaty</span>
		<div class="certs">
			<?php foreach ( $certs as $c ) : ?>
				<?php if ( $c['full'] ) : ?>
					<a class="cert cert--doc reveal" href="<?php echo esc_url( $c['full'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( 'Powiększ: ' . $c['title'] ); ?>"><span class="cert-img"><img src="<?php echo esc_url( $c['url'] ); ?>" alt="" loading="lazy"></span><span class="cert-name"><?php echo esc_html( $c['title'] ); ?></span></a>
				<?php else : ?>
					<div class="cert reveal"><img src="<?php echo esc_url( $c['url'] ); ?>" alt="<?php echo esc_attr( $c['title'] ); ?>" loading="lazy"></div>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/my-story' ); ?>
<?php get_template_part( 'template-parts/testimonials' ); ?>
<?php get_template_part( 'template-parts/contact' ); ?>
<?php
get_footer();

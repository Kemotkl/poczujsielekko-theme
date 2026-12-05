<?php
/**
 * Template for the "O mnie" page (slug: o-mnie).
 * Main text comes from the page content (editable in WordPress); a default is shown when empty.
 *
 * @package psl
 */
get_header();
the_post();
$content = trim( get_the_content() );
?>
<section class="page-hero page-hero--about">
	<?php echo psl_leaf_deco( 'leaf-deco--hero' ); // phpcs:ignore ?>
	<div class="container split">
		<div class="split-media split-media--portrait reveal">
			<img src="<?php echo psl_img( 'ola.webp' ); ?>" alt="Aleksandra Łapanowska – dietetyczka" width="900" height="900" fetchpriority="high">
		</div>
		<div class="split-text">
			<span class="eyebrow">O mnie</span>
			<h1>Aleksandra Łapanowska</h1>
			<svg class="swash" viewBox="0 0 320 18" aria-hidden="true" focusable="false"><path d="M3 14C80 4 200 2 317 8" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round"/></svg>
			<?php if ( $content ) : ?>
				<div class="about-content"><?php the_content(); ?></div>
			<?php else : ?>
				<p>O zdrowiu myślimy dopiero wtedy, gdy zaczyna go brakować. Nasz ekspert to ktoś, kto naprawdę żyje tym, co mówi – bez ściemy, bez cudownych diet. Pokazuje, jak krok po kroku odzyskać energię, dobre samopoczucie i równowagę. Zaufaj komuś, kto naprawdę rozumie, co znaczy zadbać o siebie – zanim zmusi Cię do tego życie.</p>
			<?php endif; ?>
			<a class="btn" href="<?php echo esc_url( psl_page_url( 'wspolpraca' ) ); ?>#oferta">Zobacz ofertę współpracy <?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></a>
		</div>
	</div>
</section>

<section class="section section--tight-top">
	<div class="container center">
		<span class="eyebrow eyebrow--rule">Certyfikaty</span>
		<div class="certs">
			<div class="cert reveal"><img src="<?php echo psl_img( 'cert-mz.webp' ); ?>" alt="Ministerstwo Zdrowia" loading="lazy"></div>
			<div class="cert reveal"><img src="<?php echo psl_img( 'cert-uw.webp' ); ?>" alt="Uniwersytet Warszawski" loading="lazy"></div>
			<div class="cert reveal"><img src="<?php echo psl_img( 'cert-vizja.webp' ); ?>" alt="Vizja University" loading="lazy"></div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/metamorphoses' ); ?>
<?php get_template_part( 'template-parts/testimonials' ); ?>
<?php get_template_part( 'template-parts/contact' ); ?>
<?php
get_footer();

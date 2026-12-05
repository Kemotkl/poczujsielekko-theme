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
<div class="bg-cream">
	<section class="section" style="padding-top:0;padding-bottom:40px">
		<?php get_template_part( 'template-parts/logo' ); ?>
		<div class="container about-page-grid">
			<div class="rounded-img">
				<img src="<?php echo psl_img( 'ola.webp' ); ?>" alt="Aleksandra Łapanowska – dietetyczka" width="900" height="900" fetchpriority="high">
			</div>
			<div>
				<h1>Aleksandra<br>Łapanowska</h1>
				<?php if ( $content ) : ?>
					<div class="about-content"><?php the_content(); ?></div>
				<?php else : ?>
					<p>O zdrowiu myślimy dopiero wtedy, gdy zaczyna go brakować. Nasz ekspert to ktoś, kto naprawdę żyje tym, co mówi – bez ściemy, bez cudownych diet. Pokazuje, jak krok po kroku odzyskać energię, dobre samopoczucie i równowagę. Zaufaj komuś, kto naprawdę rozumie, co znaczy zadbać o siebie – zanim zmusi Cię do tego życie.</p>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<section class="center" style="padding-bottom:80px">
		<span class="eyebrow" style="color:var(--olive);font-size:.9rem">Certyfikaty</span>
		<div class="certs">
			<div class="cert"><img src="<?php echo psl_img( 'cert-mz.webp' ); ?>" alt="Ministerstwo Zdrowia" loading="lazy"></div>
			<div class="cert"><img src="<?php echo psl_img( 'cert-uw.webp' ); ?>" alt="Uniwersytet Warszawski" loading="lazy"></div>
			<div class="cert"><img src="<?php echo psl_img( 'cert-vizja.webp' ); ?>" alt="Vizja University" loading="lazy"></div>
		</div>
	</section>
</div>
<div class="bg-orange" style="background:linear-gradient(180deg,#fdf5ec 0%,#ffc58c 18%,#ff8a1f 40%,#ff7a0f 100%);padding:100px 0 110px" id="podopieczni">
	<?php get_template_part( 'template-parts/metamorfoza-single', null, array( 'dark' => true ) ); ?>
</div>
<?php
get_footer();

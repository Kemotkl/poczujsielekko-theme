<?php
/**
 * Strona główna.
 *
 * @package psl
 */
get_header();
$coop_url = psl_page_url( 'wspolpraca' );
?>
<section class="hero">
	<div class="hero-photo">
		<?php if ( psl_t_img_custom( 'home_hero_img' ) ) : ?>
			<img src="<?php echo psl_t_img( 'home_hero_img', 'ola.webp' ); ?>" alt="Aleksandra Łapanowska – dietetyczka" width="900" height="900" fetchpriority="high">
		<?php else : ?>
		<picture>
			<source media="(min-width: 961px)" srcset="<?php echo psl_img( 'ola-hero.webp' ); ?>">
			<img src="<?php echo psl_img( 'ola.webp' ); ?>" alt="Aleksandra Łapanowska – dietetyczka" width="900" height="900" fetchpriority="high">
		</picture>
		<?php endif; ?>
	</div>
	<div class="container">
		<div class="hero-copy">
			<h1 class="reveal"><?php echo psl_t( 'home_hero_title1' ); ?> <span class="hero-heart"><?php echo psl_line_icon( 'heart', 44, 1.4 ); // phpcs:ignore ?></span><br><?php echo psl_t( 'home_hero_title2' ); ?></h1>
			<svg class="swash reveal" viewBox="0 0 320 18" aria-hidden="true" focusable="false"><path d="M3 14C80 4 200 2 317 8" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round"/></svg>
			<p class="lead reveal"><?php echo psl_t( 'home_hero_lead' ); ?></p>
			<div class="hero-ctas reveal">
				<a class="btn btn--green" href="<?php echo esc_url( psl_shop_url() ); ?>"><?php echo psl_t( 'home_hero_btn' ); ?> <?php echo psl_line_icon( 'arrow', 18, 2 ); // phpcs:ignore ?></a>
				<a class="text-link" href="<?php echo esc_url( $coop_url ); ?>#oferta"><?php echo psl_t( 'home_hero_link' ); ?> <?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></a>
			</div>
		</div>
	</div>
</section>

<div class="container">
	<ul class="benefits reveal">
		<li><?php echo psl_art_icon( 'clipboard', 34, 2 ); // phpcs:ignore ?><span><?php echo psl_t( 'home_benefit1' ); ?></span></li>
		<li><?php echo psl_line_icon( 'apple', 30, 1.4 ); // phpcs:ignore ?><span><?php echo psl_t( 'home_benefit2' ); ?></span></li>
		<li><?php echo psl_line_icon( 'heart', 30, 1.4 ); // phpcs:ignore ?><span><?php echo psl_t( 'home_benefit3' ); ?></span></li>
		<li><?php echo psl_art_icon( 'tape', 44, 1.5 ); // phpcs:ignore ?><span><?php echo psl_t( 'home_benefit4' ); ?></span></li>
	</ul>
</div>

<section class="section about-home">
	<?php echo psl_leaf_deco( 'leaf-deco--right' ); // phpcs:ignore ?>
	<div class="container split">
		<div class="split-media reveal">
			<img src="<?php echo psl_t_img( 'home_about_img', 'blog-salad.webp' ); ?>" alt="Miska kolorowej sałatki z pomidorami" width="800" height="796" loading="lazy">
		</div>
		<div class="split-text reveal">
			<span class="eyebrow">O mnie</span>
			<h2><?php echo psl_t( 'home_about_title' ); ?></h2>
			<?php echo psl_t_paras( 'home_about_text' ); // phpcs:ignore ?>
			<a class="btn" href="<?php echo esc_url( psl_page_url( 'o-mnie' ) ); ?>">Poznaj mnie bliżej <?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></a>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/stats' ); ?>

<section class="section section--tight-top" id="pomoc">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow eyebrow--rule">Współpraca</span>
			<h2><?php echo psl_t( 'home_help_title' ); ?></h2>
		</div>
		<div class="help-grid">
			<div class="help-card reveal">
				<?php echo psl_art_icon( 'clipboard', 48, 1.8 ); // phpcs:ignore ?>
				<h3><?php echo psl_t( 'home_help1_title' ); ?></h3>
				<p><?php echo psl_t( 'home_help1_text' ); ?></p>
				<a class="text-link" href="<?php echo esc_url( $coop_url ); ?>">Dowiedz się więcej <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a>
			</div>
			<div class="help-card reveal">
				<?php echo psl_art_icon( 'medical', 48, 1.8 ); // phpcs:ignore ?>
				<h3><?php echo psl_t( 'home_help2_title' ); ?></h3>
				<p><?php echo psl_t( 'home_help2_text' ); ?></p>
				<a class="text-link" href="<?php echo esc_url( $coop_url ); ?>">Dowiedz się więcej <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a>
			</div>
			<div class="help-card reveal">
				<?php echo psl_art_icon( 'tape', 64, 1.4 ); // phpcs:ignore ?>
				<h3><?php echo psl_t( 'home_help3_title' ); ?></h3>
				<p><?php echo psl_t( 'home_help3_text' ); ?></p>
				<a class="text-link" href="<?php echo esc_url( $coop_url ); ?>#oferta">Zobacz ceny <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a>
			</div>
		</div>
	</div>
</section>

<section class="section section--tight-top">
	<div class="container duo">
		<div class="duo-item reveal">
			<div>
				<span class="eyebrow">Współpraca</span>
				<h2><?php echo psl_t( 'home_duo1_title' ); ?></h2>
				<p><?php echo psl_t( 'home_duo1_text' ); ?></p>
				<a class="btn btn--outline" href="<?php echo esc_url( $coop_url ); ?>">Zobacz współpracę <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a>
			</div>
			<div class="duo-img"><img src="<?php echo psl_img( 'plate.webp' ); ?>" srcset="<?php echo psl_img( 'plate-640.webp' ); ?> 640w, <?php echo psl_img( 'plate.webp' ); ?> 900w" sizes="(max-width: 960px) 92vw, 460px" alt="Talerz pełen zdrowych przekąsek" width="900" height="786" loading="lazy"></div>
		</div>
		<div class="duo-item reveal">
			<div>
				<span class="eyebrow">Metamorfozy</span>
				<h2><?php echo psl_t( 'home_duo2_title' ); ?></h2>
				<p><?php echo psl_t( 'home_duo2_text' ); ?></p>
				<a class="btn btn--outline" href="<?php echo esc_url( $coop_url ); ?>#metamorfozy">Zobacz metamorfozy <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a>
			</div>
			<?php
			$psl_m  = psl_metamorphoses();
			$psl_m  = $psl_m ? $psl_m[ min( 1, count( $psl_m ) - 1 ) ] : array( 'name' => 'Adrianna', 'before' => 'meta-2-before.webp', 'after' => 'meta-2-after.webp' );
			$psl_mb = isset( $psl_m['before_url'] ) ? $psl_m['before_url'] : psl_img( $psl_m['before'] );
			$psl_ma = isset( $psl_m['after_url'] ) ? $psl_m['after_url'] : psl_img( $psl_m['after'] );
			?>
			<div class="ba-pair">
				<img src="<?php echo esc_url( $psl_mb ); ?>" alt="<?php echo esc_attr( $psl_m['name'] ); ?> – przed" width="640" height="562" loading="lazy">
				<img src="<?php echo esc_url( $psl_ma ); ?>" alt="<?php echo esc_attr( $psl_m['name'] ); ?> – po" width="640" height="562" loading="lazy">
				<span class="ba-arrow" aria-hidden="true"><?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></span>
			</div>
		</div>
	</div>
</section>

<section class="section section--tight-top">
	<div class="container">
		<?php get_template_part( 'template-parts/ebook-banner' ); ?>
	</div>
</section>

<section class="section section--tight-top" id="blog">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow eyebrow--rule">Blog</span>
			<h2><?php echo psl_t( 'home_blog_title' ); ?></h2>
		</div>
		<?php get_template_part( 'template-parts/blog-cards' ); ?>
		<p class="center blog-more"><a class="btn btn--outline" href="<?php echo esc_url( psl_page_url( 'blog' ) ); ?>">Przejdź do bloga <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a></p>
	</div>
</section>

<?php get_template_part( 'template-parts/contact' ); ?>
<?php
get_footer();

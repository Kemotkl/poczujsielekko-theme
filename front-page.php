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
		<picture>
			<source media="(min-width: 961px)" srcset="<?php echo psl_img( 'ola-hero.webp' ); ?>">
			<img src="<?php echo psl_img( 'ola.webp' ); ?>" alt="Aleksandra Łapanowska – dietetyczka" width="900" height="900" fetchpriority="high">
		</picture>
	</div>
	<div class="container">
		<div class="hero-copy">
			<h1 class="reveal">Poczuj się lekko <span class="hero-heart"><?php echo psl_line_icon( 'heart', 44, 1.4 ); // phpcs:ignore ?></span><br>– żyj w zgodzie ze sobą!</h1>
			<svg class="swash reveal" viewBox="0 0 320 18" aria-hidden="true" focusable="false"><path d="M3 14C80 4 200 2 317 8" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round"/></svg>
			<p class="lead reveal">Pomagam w insulinooporności, Hashimoto i PCOS, wspieram w zmianie nawyków i pokazuję, że zdrowe odżywianie może być proste i przyjemne.</p>
			<div class="hero-ctas reveal">
				<a class="btn btn--green" href="<?php echo esc_url( psl_shop_url() ); ?>">Ebooki <?php echo psl_line_icon( 'arrow', 18, 2 ); // phpcs:ignore ?></a>
				<a class="text-link" href="<?php echo esc_url( $coop_url ); ?>#oferta">Zobacz ofertę <?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></a>
			</div>
		</div>
	</div>
</section>

<div class="container">
	<ul class="benefits reveal">
		<li><?php echo psl_art_icon( 'clipboard', 34, 2 ); // phpcs:ignore ?><span>Indywidualny<br>jadłospis</span></li>
		<li><?php echo psl_line_icon( 'apple', 30, 1.4 ); // phpcs:ignore ?><span>Bez głodówek<br>i diet cud</span></li>
		<li><?php echo psl_line_icon( 'heart', 30, 1.4 ); // phpcs:ignore ?><span>Stały kontakt<br>i wsparcie</span></li>
		<li><?php echo psl_art_icon( 'tape', 44, 1.5 ); // phpcs:ignore ?><span>Analiza raportów<br>co 2 tygodnie</span></li>
	</ul>
</div>

<section class="section about-home">
	<?php echo psl_leaf_deco( 'leaf-deco--right' ); // phpcs:ignore ?>
	<div class="container split">
		<div class="split-media reveal">
			<img src="<?php echo psl_img( 'blog-salad.webp' ); ?>" alt="Miska kolorowej sałatki z pomidorami" width="800" height="796" loading="lazy">
		</div>
		<div class="split-text reveal">
			<span class="eyebrow">O mnie</span>
			<h2>Aleksandra Łapanowska&nbsp;–<br>dlaczego warto mi zaufać?</h2>
			<p>Nikt nie przejmuje się swoim zdrowiem, chyba że musi… Dopiero pandemia uświadomiła nam, że zdrowe odżywianie i zdrowy tryb życia to najlepsze narzędzia do radzenia sobie z naszym szalonym życiem.</p>
			<a class="btn" href="<?php echo esc_url( psl_page_url( 'o-mnie' ) ); ?>">Poznaj mnie bliżej <?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></a>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/stats' ); ?>

<section class="section section--tight-top" id="pomoc">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow eyebrow--rule">Współpraca</span>
			<h2>Jak mogę Ci pomóc?</h2>
		</div>
		<div class="help-grid">
			<div class="help-card reveal">
				<?php echo psl_art_icon( 'clipboard', 48, 1.8 ); // phpcs:ignore ?>
				<h3>Indywidualny jadłospis</h3>
				<p>4-tygodniowy plan z listą zakupów i zamienników.</p>
				<a class="text-link" href="<?php echo esc_url( $coop_url ); ?>">Dowiedz się więcej <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a>
			</div>
			<div class="help-card reveal">
				<?php echo psl_art_icon( 'medical', 48, 1.8 ); // phpcs:ignore ?>
				<h3>Insulinooporność, Hashimoto, PCOS</h3>
				<p>Dieta dopasowana do wyników badań i samopoczucia.</p>
				<a class="text-link" href="<?php echo esc_url( $coop_url ); ?>">Dowiedz się więcej <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a>
			</div>
			<div class="help-card reveal">
				<?php echo psl_art_icon( 'tape', 64, 1.4 ); // phpcs:ignore ?>
				<h3>Pakiety współpracy</h3>
				<p>1, 3 lub 6 miesięcy stałej opieki albo jednorazowa konsultacja wyników badań.</p>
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
				<h2>Zadbajmy o Ciebie razem</h2>
				<p>Indywidualny jadłospis, stały kontakt i analiza postępów – albo jednorazowa konsultacja wyników badań. Sprawdź, jak wygląda współpraca krok po kroku.</p>
				<a class="btn btn--outline" href="<?php echo esc_url( $coop_url ); ?>">Zobacz współpracę <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a>
			</div>
			<div class="duo-img"><img src="<?php echo psl_img( 'plate.webp' ); ?>" alt="Talerz pełen zdrowych przekąsek" width="900" height="786" loading="lazy"></div>
		</div>
		<div class="duo-item reveal">
			<div>
				<span class="eyebrow">Metamorfozy</span>
				<h2>Prawdziwe historie, realne efekty</h2>
				<p>Zobacz, jak zmiana nawyków wpłynęła na życie moich podopiecznych.</p>
				<a class="btn btn--outline" href="<?php echo esc_url( $coop_url ); ?>#metamorfozy">Zobacz metamorfozy <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a>
			</div>
			<div class="ba-pair">
				<img src="<?php echo psl_img( 'meta-2-before.webp' ); ?>" alt="Adrianna – przed" width="640" height="562" loading="lazy">
				<img src="<?php echo psl_img( 'meta-2-after.webp' ); ?>" alt="Adrianna – po" width="640" height="562" loading="lazy">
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
			<h2>Wiedza i proste przepisy</h2>
		</div>
		<?php get_template_part( 'template-parts/blog-cards' ); ?>
		<p class="center blog-more"><a class="btn btn--outline" href="<?php echo esc_url( psl_page_url( 'blog' ) ); ?>">Przejdź do bloga <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?></a></p>
	</div>
</section>

<?php get_template_part( 'template-parts/contact' ); ?>
<?php
get_footer();

<?php
/**
 * Strona główna.
 *
 * @package psl
 */
get_header();
$ebook_url = function_exists( 'psl_product' ) && psl_product( 'PSL-EBOOK-IO' ) ? psl_product( 'PSL-EBOOK-IO' )->get_permalink() : psl_shop_url();
?>
<section class="bg-hero hero">
	<?php get_template_part( 'template-parts/logo' ); ?>
	<div class="container hero-grid">
		<div>
			<h1>Poczuj się lekko,<br> żyj w zgodzie ze sobą</h1>
			<p class="lead">Odkryj ścieżkę do zdrowszego życia dzięki spersonalizowanym planom posiłków i poradom dietetyka</p>
			<a class="btn" href="<?php echo esc_url( psl_shop_url() ); ?>">Pobierz za darmo</a>
		</div>
		<div class="hero-img">
			<img src="<?php echo psl_img( 'hero-bowl.webp' ); ?>" alt="Miska z warzywami: pomidory, marchew, brokuły i ciecierzyca" width="900" height="900" fetchpriority="high">
		</div>
	</div>
</section>

<div class="bg-orange">
	<section class="about-home">
		<div class="container about-grid">
			<div class="about-photo">
				<img src="<?php echo psl_img( 'ola.webp' ); ?>" alt="Aleksandra Łapanowska – dietetyczka" width="900" height="900" loading="lazy">
			</div>
			<div class="about-text">
				<span class="eyebrow">Dlaczego warto mi zaufać?</span>
				<h2>Aleksandra Łapanowska</h2>
				<p>Nikt nie przejmuje się swoim zdrowiem, chyba że musi… Dopiero pandemia uświadomiła nam, że zdrowe odżywianie i zdrowy tryb życia to najlepsze narzędzia do radzenia sobie z naszym szalonym życiem.</p>
				<a class="btn btn--white" href="<?php echo esc_url( psl_page_url( 'o-mnie' ) ); ?>">Poznaj mnie</a>
			</div>
		</div>
	</section>

	<section class="ebook-teaser">
		<div class="container ebook-grid">
			<div>
				<span class="eyebrow">Dlaczego warto mi zaufać?<br>Kim jestem? Nazywam się</span>
				<h2>Dieta z Głową<br>Zacznij Jeść Mądrzej</h2>
				<p>Mój e-book „Insulinooporność to nie wyrok!” to praktyczny przewodnik, który krok po kroku pokaże Ci, jak jeść smacznie i zdrowo, odzyskać energię i lepsze samopoczucie.</p>
				<a class="btn btn--white" href="<?php echo esc_url( $ebook_url ); ?>">Czytaj więcej</a>
			</div>
			<div class="ebook-img">
				<img src="<?php echo psl_img( 'ebook-cover.webp' ); ?>" alt="E-book „Insulinooporność to nie wyrok!”" width="584" height="838" loading="lazy">
			</div>
		</div>
	</section>
</div>

<div class="bg-cream">
	<section class="section" id="blog" style="padding-top:30px">
		<div class="container" style="max-width:700px">
			<h2 class="center title-orange">Blog</h2>
		</div>
		<div class="container" style="max-width:700px">
			<?php get_template_part( 'template-parts/blog-cards' ); ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/metamorphoses' ); ?>
	<?php get_template_part( 'template-parts/testimonials' ); ?>
</div>

<div class="bg-green-fade" style="padding-top:120px">
	<?php get_template_part( 'template-parts/faq' ); ?>
	<?php get_template_part( 'template-parts/contact', null, array( 'variant' => 'dark' ) ); ?>
</div>
<?php
get_footer();

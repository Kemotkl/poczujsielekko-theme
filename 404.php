<?php
/**
 * 404.
 *
 * @package psl
 */
get_header();
?>
<div class="bg-hero">
	<section class="section center" style="padding-top:0">
		<?php get_template_part( 'template-parts/logo' ); ?>
		<div class="narrow" style="padding-top:40px">
			<h1 class="title-orange">Ups! Nie ma takiej strony</h1>
			<p>Strona, której szukasz, nie istnieje lub została przeniesiona.</p>
			<p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Wróć na stronę główną</a></p>
		</div>
	</section>
</div>
<?php
get_footer();

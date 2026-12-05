<?php
/**
 * 404.
 *
 * @package psl
 */
get_header();
?>
<section class="page-hero page-hero--simple">
	<div class="container center narrow">
		<span class="eyebrow">Błąd 404</span>
		<h1>Ups! Nie ma takiej strony</h1>
		<svg class="swash swash--center" viewBox="0 0 320 18" aria-hidden="true" focusable="false"><path d="M3 14C80 4 200 2 317 8" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round"/></svg>
		<p class="lead">Strona, której szukasz, nie istnieje lub została przeniesiona.</p>
		<p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Wróć na stronę główną</a></p>
	</div>
</section>
<?php
get_footer();

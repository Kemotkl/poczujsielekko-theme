<?php
/**
 * Generic page (also cart, checkout, my account, legal pages).
 *
 * @package psl
 */
get_header();
if ( have_posts() ) {
	the_post();
}
?>
<section class="page-hero page-hero--simple">
	<div class="container center">
		<h1><?php the_title(); ?></h1>
		<svg class="swash swash--center" viewBox="0 0 320 18" aria-hidden="true" focusable="false"><path d="M3 14C80 4 200 2 317 8" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round"/></svg>
	</div>
</section>
<section class="section section--tight-top">
	<div class="container">
		<div class="entry"><?php the_content(); ?></div>
	</div>
</section>
<?php
get_footer();

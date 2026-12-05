<?php
/**
 * Generic page (also cart, checkout, my account, legal pages).
 *
 * @package psl
 */
get_header();
if ( have_posts() ) { the_post(); }
?>
<div class="bg-cream">
	<section class="section" style="padding-top:0">
		<?php get_template_part( 'template-parts/logo' ); ?>
		<div class="container" style="padding-top:20px">
			<header class="page-head"><h1><?php the_title(); ?></h1></header>
			<div class="entry"><?php the_content(); ?></div>
		</div>
	</section>
</div>
<?php
get_footer();

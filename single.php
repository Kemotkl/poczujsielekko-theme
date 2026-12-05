<?php
/**
 * Single post.
 *
 * @package psl
 */
get_header();
the_post();
$cats = get_the_category();
?>
<article>
	<header class="page-hero page-hero--post">
		<?php echo psl_leaf_deco( 'leaf-deco--hero' ); // phpcs:ignore ?>
		<div class="container narrow center">
			<span class="eyebrow"><?php echo esc_html( $cats ? $cats[0]->name : 'Blog' ); ?> · <?php echo esc_html( get_the_date( 'j F Y' ) ); ?></span>
			<h1><?php the_title(); ?></h1>
			<svg class="swash swash--center" viewBox="0 0 320 18" aria-hidden="true" focusable="false"><path d="M3 14C80 4 200 2 317 8" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round"/></svg>
		</div>
	</header>
	<div class="container narrow">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="single-hero"><?php the_post_thumbnail( 'large' ); ?></div>
		<?php endif; ?>
		<div class="entry entry--post"><?php the_content(); ?></div>
		<p class="center" style="margin:36px 0 0"><a class="btn btn--outline" href="<?php echo esc_url( psl_page_url( 'blog' ) ); ?>">Wróć do bloga</a></p>
	</div>
</article>
<section class="section">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow eyebrow--rule">Blog</span>
			<h2>Przeczytaj także</h2>
		</div>
		<?php
		get_template_part( 'template-parts/blog-cards', null, array(
			'query' => new WP_Query( array( 'posts_per_page' => 3, 'post__not_in' => array( get_the_ID() ), 'ignore_sticky_posts' => true ) ),
		) );
		?>
	</div>
</section>
<?php
get_template_part( 'template-parts/contact' );
get_footer();

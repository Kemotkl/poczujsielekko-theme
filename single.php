<?php
/**
 * Single post.
 *
 * @package psl
 */
get_header();
the_post();
?>
<div class="bg-cream">
	<article class="section" style="padding-top:0">
		<?php get_template_part( 'template-parts/logo' ); ?>
		<div class="narrow" style="padding-top:30px">
			<header class="center" style="margin-bottom:26px">
				<div class="post-meta" style="align-items:center"><?php psl_post_meta(); ?></div>
				<h1 class="title-orange" style="font-size:clamp(2.2rem,4vw,3.2rem)"><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="single-hero"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="entry"><?php the_content(); ?></div>
			<p class="center" style="margin-top:30px"><a class="btn" href="<?php echo esc_url( psl_page_url( 'blog' ) ); ?>">Wróć do bloga</a></p>
		</div>
	</article>
	<section class="section" style="padding-top:0">
		<div class="container" style="max-width:940px">
			<h2 class="center title-orange">Przeczytaj także</h2>
			<?php
			get_template_part( 'template-parts/blog-cards', null, array(
				'cards' => true,
				'query' => new WP_Query( array( 'posts_per_page' => 3, 'post__not_in' => array( get_the_ID() ), 'ignore_sticky_posts' => true ) ),
			) );
			?>
		</div>
	</section>
</div>
<div class="bg-green-fade" style="padding-top:120px">
	<?php get_template_part( 'template-parts/contact', null, array( 'variant' => 'dark' ) ); ?>
</div>
<?php
get_footer();

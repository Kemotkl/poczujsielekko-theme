<?php
/**
 * Latest posts grid. $args['cards'] = true for white cards with meta.
 *
 * @package psl
 */
$cards = ! empty( $args['cards'] );
$q     = isset( $args['query'] ) ? $args['query'] : new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true ) );
if ( ! $q->have_posts() ) {
	return;
}
?>
<div class="blog-grid<?php echo $cards ? ' blog-grid--cards' : ''; ?>">
	<?php
	while ( $q->have_posts() ) :
		$q->the_post();
		?>
		<article class="post-card">
			<a class="post-card__img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'psl-card', array( 'loading' => 'lazy' ) );
				}
				?>
			</a>
			<div class="post-card__body">
				<?php if ( $cards ) { psl_post_meta(); } ?>
				<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
				<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 10, '…' ) ); ?></p>
				<a class="more-link" href="<?php the_permalink(); ?>">Dowiedz się więcej<?php echo $cards ? psl_icon( 'arrow' ) : ''; // phpcs:ignore ?></a>
			</div>
		</article>
		<?php
	endwhile;
	wp_reset_postdata();
	?>
</div>

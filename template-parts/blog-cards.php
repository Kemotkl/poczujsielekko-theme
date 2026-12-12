<?php
/**
 * Siatka wpisów. $args['query'] = WP_Query (domyślnie 3 najnowsze).
 *
 * @package psl
 */
$q = isset( $args['query'] ) ? $args['query'] : new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true ) );
if ( ! $q->have_posts() ) {
	return;
}
?>
<div class="post-grid">
	<?php
	while ( $q->have_posts() ) :
		$q->the_post();
		$cats = get_the_category();
		?>
		<article class="post-card reveal">
			<a class="post-card__img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'psl-card', array( 'loading' => 'lazy', 'alt' => '' ) );
				} else {
					$fallback = array( 'blog-salad.webp', 'blog-juice.webp', 'blog-toast.webp' );
					echo '<img src="' . psl_img( $fallback[ get_the_ID() % 3 ] ) . '" alt="" loading="lazy" width="800" height="600">'; // phpcs:ignore
				}
				?>
			</a>
			<div class="post-card__body">
				<span class="post-card__meta"><?php echo esc_html( $cats ? $cats[0]->name : 'Blog' ); ?> · <?php echo esc_html( get_the_date( 'j F Y' ) ); ?></span>
				<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
				<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 16, '…' ) ); ?></p>
				<a class="text-link" href="<?php the_permalink(); ?>">Czytaj dalej <?php echo psl_line_icon( 'arrow', 14, 2 ); // phpcs:ignore ?><span class="screen-reader-text">: <?php the_title(); ?></span></a>
			</div>
		</article>
		<?php
	endwhile;
	wp_reset_postdata();
	?>
</div>

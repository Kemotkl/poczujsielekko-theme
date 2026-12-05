<?php
/**
 * Lista wpisów (blog, archiwa, wyszukiwanie).
 *
 * @package psl
 */
global $wp_query;
?>
<section class="section section--tight-top">
	<div class="container">
		<?php
		if ( have_posts() ) {
			get_template_part( 'template-parts/blog-cards', null, array( 'query' => $wp_query ) );
		} else {
			echo '<p class="center">Wkrótce pojawią się tu pierwsze wpisy.</p>';
		}
		?>
		<div class="pagination"><?php echo paginate_links( array( 'prev_text' => '‹', 'next_text' => '›' ) ); // phpcs:ignore ?></div>
	</div>
</section>

<?php
/**
 * Blog (posts page).
 *
 * @package psl
 */
get_header();
?>
<div class="bg-cream">
	<section class="section" style="padding-top:0">
		<?php get_template_part( 'template-parts/logo' ); ?>
		<div class="container" style="max-width:940px;padding-top:30px">
			<h1 class="center title-orange" style="font-size:clamp(2.4rem,4.4vw,3.4rem)">Blog</h1>
			<?php
			global $wp_query;
			get_template_part( 'template-parts/blog-cards', null, array( 'cards' => true, 'query' => $wp_query ) );
			if ( ! have_posts() ) {
				echo '<p class="center">Wkrótce pojawią się tu pierwsze wpisy.</p>';
			}
			?>
			<div class="pagination"><?php echo paginate_links( array( 'prev_text' => '‹', 'next_text' => '›' ) ); // phpcs:ignore ?></div>
		</div>
	</section>
	<section style="padding:40px 0 90px">
		<?php get_template_part( 'template-parts/metamorfoza-single' ); ?>
	</section>
	<?php get_template_part( 'template-parts/testimonials' ); ?>
</div>
<div class="bg-green-fade" style="padding-top:120px">
	<?php get_template_part( 'template-parts/contact', null, array( 'variant' => 'dark' ) ); ?>
</div>
<?php
get_footer();

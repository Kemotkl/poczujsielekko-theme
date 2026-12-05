<?php
/**
 * Archives (categories, tags, dates).
 *
 * @package psl
 */
get_header();
?>
<div class="bg-cream">
	<section class="section" style="padding-top:0">
		<?php get_template_part( 'template-parts/logo' ); ?>
		<div class="container" style="max-width:940px;padding-top:30px">
			<h1 class="center title-orange" style="font-size:clamp(2.2rem,4vw,3.2rem)"><?php echo esc_html( wp_strip_all_tags( 'Wyniki wyszukiwania: ' . get_search_query() ) ); ?></h1>
			<?php
			global $wp_query;
			get_template_part( 'template-parts/blog-cards', null, array( 'cards' => true, 'query' => $wp_query ) );
			?>
			<div class="pagination"><?php echo paginate_links(); // phpcs:ignore ?></div>
		</div>
	</section>
</div>
<?php
get_footer();

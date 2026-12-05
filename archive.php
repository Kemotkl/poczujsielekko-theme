<?php
/**
 * Archives (categories, tags, dates).
 *
 * @package psl
 */
get_header();
get_template_part( 'template-parts/page-hero', null, array(
	'eyebrow' => 'Blog',
	'title'   => esc_html( wp_strip_all_tags( get_the_archive_title() ) ),
) );
get_template_part( 'template-parts/archive-loop' );
get_footer();

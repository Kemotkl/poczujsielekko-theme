<?php
/**
 * Search results.
 *
 * @package psl
 */
get_header();
get_template_part( 'template-parts/page-hero', null, array(
	'eyebrow' => 'Wyszukiwanie',
	'title'   => esc_html( 'Wyniki dla: ' . get_search_query() ),
) );
get_template_part( 'template-parts/archive-loop' );
get_footer();
